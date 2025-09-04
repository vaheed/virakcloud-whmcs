<?php
namespace VirakCloudReseller;

use Exception;

/**
 * Lightweight API client for interacting with the Virak Cloud public API.
 *
 * This client wraps basic HTTP functionality using PHP's cURL extension. It
 * supports configurable timeouts, simple retry logic with exponential
 * backoff and automatic decoding of JSON responses. All requests are
 * authenticated via a bearer token supplied at construction time. Errors
 * encountered during request execution or returned by the API are surfaced
 * as Exceptions with human friendly messages.
 */
class ApiClient
{
    /** @var string */
    private $baseUrl;
    /** @var string */
    private $token;
    /** @var int */
    private $timeout;
    /** @var int */
    private $retries;
    /** @var string */
    private $pathPrefix;
    /** @var array */
    private $cache = [];
    /** @var int */
    private $cacheTimeout = 300; // 5 minutes

    /**
     * Construct a new API client.
     *
     * @param string $baseUrl The base URL for the API (e.g. https://public-api.virakcloud.com)
     * @param string $token   The bearer token used for authentication
     * @param int    $timeout Connection timeout in seconds
     * @param int    $retries Number of retries on HTTP failures
     */
    public function __construct($baseUrl, $token, $timeout = 20, $retries = 2, $pathPrefix = '')
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->token   = (string)$token;
        $this->timeout = (int)$timeout;
        $this->retries = (int)$retries;
        $this->pathPrefix = '';
        if (!empty($pathPrefix)) {
            // ensure prefix starts with a single slash and has no trailing slash
            $p = '/' . ltrim($pathPrefix, '/');
            $this->pathPrefix = rtrim($p, '/');
            // If the base URL already contains the same prefix, do not apply it again
            if (strpos($this->baseUrl, $this->pathPrefix) !== false) {
                $this->pathPrefix = '';
            }
        }
    }

    /**
     * Get cached data if available and not expired
     *
     * @param string $key Cache key
     * @return mixed|null Cached data or null if not found/expired
     */
    private function getCache($key)
    {
        if (!isset($this->cache[$key])) {
            return null;
        }
        
        $cached = $this->cache[$key];
        if (time() - $cached['timestamp'] > $this->cacheTimeout) {
            unset($this->cache[$key]);
            return null;
        }
        
        return $cached['data'];
    }
    
    /**
     * Store data in cache
     *
     * @param string $key Cache key
     * @param mixed $data Data to cache
     */
    private function setCache($key, $data)
    {
        $this->cache[$key] = [
            'data' => $data,
            'timestamp' => time()
        ];
    }
    
    /**
     * Clear all cached data
     */
    public function clearCache()
    {
        $this->cache = [];
    }
    
    /**
     * Issue a GET request to /user/token-abilities to verify connectivity and
     * credentials. Returns the decoded JSON body on success.
     *
     * @return array
     * @throws Exception if the request fails
     */
    public function testConnection()
    {
        return $this->request('GET', '/user/token-abilities');
    }

    /**
     * Create a new instance in a specific zone.  The Virak Cloud API
     * requires the zone identifier to be provided as part of the URL.
     * The payload must include at minimum a name, a service offering ID,
     * a VM image ID and one or more network IDs.  Additional fields are
     * passed through as-is and will be ignored by the API if unsupported.
     *
     * @param string $zoneId  The zone identifier (UUID)
     * @param array  $payload Request body parameters
     * @return array The decoded JSON response
     */
    public function createInstance($zoneId, array $payload)
    {
        $zoneId = urlencode($zoneId);
        return $this->request('POST', "/zone/{$zoneId}/instance", $payload);
    }

    /**
     * Fetch details of a single instance.
     *
     * @param string $id
     * @return array
     */
    /**
     * Fetch all instances in a zone.
     *
     * @param string $zoneId
     * @return array
     */
    public function getInstances($zoneId)
    {
        return $this->request('GET', "/zone/" . urlencode($zoneId) . "/instance");
    }

    /**
     * Fetch details of a single instance. If $zoneId is provided the zone-scoped
     * route (/zone/{zoneId}/instance/{id}) will be used to match API server layouts
     * that nest instances under zones.
     *
     * @param string $id
     * @param string|null $zoneId
     * @return array
     */
    public function getInstance($id, $zoneId = null)
    {
        // Prefer zone-scoped routes when a zone is provided. If no zone is
        // supplied, attempt to locate the instance by trying each available
        // zone (some API deployments nest instances under zones). If none of
        // the zone-scoped attempts succeed, fall back to the legacy
        // /instances/{id} route.
        if ($zoneId) {
            $resp = $this->request('GET', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($id));
            if (is_array($resp) && isset($resp['data'])) {
                return $resp['data'];
            }
            return $resp;
        }

        // Try zone-scoped lookup across known zones first
        try {
            $zonesResp = $this->getZones();
            if (isset($zonesResp['data']) && is_array($zonesResp['data'])) {
                foreach ($zonesResp['data'] as $z) {
                    $zid = isset($z['id']) ? (string)$z['id'] : null;
                    if (!$zid) {
                        continue;
                    }
                    try {
                        $resp = $this->request('GET', "/zone/" . urlencode($zid) . "/instance/" . urlencode($id));
                        if (is_array($resp) && isset($resp['data'])) {
                            return $resp['data'];
                        }
                        return $resp;
                    } catch (\Exception $e) {
                        // ignore and try next zone
                    }
                }
            }
        } catch (\Exception $e) {
            // If zone listing failed, we'll fall back to the global route below
        }

        return $this->request('GET', '/instances/' . urlencode($id));
    }

    /**
     * Delete an instance.
     *
     * @param string $id
     * @param string|null $zoneId
     * @param string|null $instanceName Optional instance name for APIs that require it
     * @return array
     */
    public function deleteInstance($id, $zoneId = null, $instanceName = null)
    {
        $payload = null;
        if ($instanceName) {
            $payload = ['name' => $instanceName];
        }
        
        if ($zoneId) {
            return $this->request('DELETE', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($id), $payload);
        }
        return $this->request('DELETE', '/instances/' . urlencode($id), $payload);
    }

    /**
     * Start an instance.
     *
     * @param string $id
     * @return array
     */
    public function startInstance($id, $zoneId = null)
    {
        if ($zoneId) {
            return $this->request('POST', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($id) . '/start');
        }
        return $this->request('POST', '/instances/' . urlencode($id) . '/start');
    }

    /**
     * Stop an instance.
     *
     * @param string $id
     * @return array
     */
    /**
     * Stop an instance. Some API variants require a 'forced' boolean in the
     * request body — pass $force to include it.
     *
     * @param string $id
     * @param string|null $zoneId
     * @param bool|null $force
     * @return array
     */
    public function stopInstance($id, $zoneId = null, $force = null)
    {
        $payload = null;
        if ($force !== null) {
            $payload = ['forced' => (bool)$force];
        }
        if ($zoneId) {
            return $this->request('POST', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($id) . '/stop', $payload);
        }
        return $this->request('POST', '/instances/' . urlencode($id) . '/stop', $payload);
    }

    /**
     * Reboot an instance.
     *
     * @param string $id
     * @param string|null $zoneId
     * @return array
     */
    public function rebootInstance($id, $zoneId = null)
    {
        if ($zoneId) {
            return $this->request('POST', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($id) . '/reboot');
        }
        return $this->request('POST', '/instances/' . urlencode($id) . '/reboot');
    }
    
    /**
     * Get network information for a zone.
     *
     * @param string $zoneId
     * @return array
     */
    public function getNetworkInfo($zoneId)
    {
        return $this->request('GET', "/zone/" . urlencode($zoneId) . "/network");
    }
    
    /**
     * Get instance network information by finding the instance in the network data.
     *
     * @param string $instanceId
     * @param string $zoneId
     * @return array|null Returns the network information or null if not found
     */
    public function getInstanceNetworkInfo($instanceId, $zoneId)
    {
        $networkInfo = $this->getNetworkInfo($zoneId);
        
        if (isset($networkInfo['data']['instance_network']) && is_array($networkInfo['data']['instance_network'])) {
            foreach ($networkInfo['data']['instance_network'] as $network) {
                if (isset($network['instance_id']) && $network['instance_id'] === $instanceId) {
                    return $network;
                }
            }
        }
        
        return null;
    }
    
    /**
     * Get instance details with full information.
     *
     * @param string $id
     * @param string $zoneId
     * @return array
     */
    public function getInstanceDetails($id, $zoneId)
    {
        return $this->request('GET', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($id));
    }

    /**
     * Create a snapshot of an instance.
     *
     * @param string $id
     * @param string|null $name Optional snapshot name
     * @return array
     */
    public function snapshotInstance($id, $name = null, $zoneId = null)
    {
        $payload = [
            'instance_id' => $id,
            'name' => $name ?: 'snapshot-' . gmdate('YmdHis')
        ];
        if ($zoneId) {
            return $this->request('POST', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($id) . '/snapshot', $payload);
        }
        return $this->request('POST', '/instances/' . urlencode($id) . '/snapshot', $payload);
    }

    /**
     * Delete a snapshot of an instance.
     *
     * @param string $instanceId
     * @param string $snapshotId
     * @param string $zoneId
     * @return array
     */
    public function deleteSnapshot($instanceId, $snapshotId, $zoneId)
    {
        return $this->request('DELETE', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($instanceId) . "/snapshot/" . urlencode($snapshotId));
    }

    /**
     * Revert an instance to a specific snapshot.
     *
     * @param string $instanceId
     * @param string $snapshotId
     * @param string $zoneId
     * @return array
     */
    public function revertSnapshot($instanceId, $snapshotId, $zoneId)
    {
        return $this->request('POST', "/zone/" . urlencode($zoneId) . "/instance/" . urlencode($instanceId) . "/snapshot/" . urlencode($snapshotId) . "/revert");
    }

    /**
     * Get snapshots for an instance.
     *
     * @param string $instanceId
     * @param string $zoneId
     * @return array
     */
    public function getInstanceSnapshots($instanceId, $zoneId)
    {
        $details = $this->getInstanceDetails($instanceId, $zoneId);
        return $details['snapshot'] ?? [];
    }

    /**
     * Internal helper to perform an HTTP request with retries and error
     * handling.  It automatically attaches the Authorization header and
     * encodes request bodies as JSON.  On non‑2xx responses, an exception is
     * thrown with either the message returned from the API or the HTTP
     * reason phrase.
     *
     * @param string       $method HTTP verb
     * @param string       $path   Resource path beginning with a slash
     * @param array|null   $data   Optional request body for POST/PUT
     * @return array The decoded JSON response body
     * @throws Exception on error
     */
    private function request($method, $path, array $data = null)
    {
        // Prepend configured path prefix if the path does not already include it
        $effectivePath = $path;
        if ($this->pathPrefix !== '') {
            // if path already starts with prefix, avoid doubling
            if (strpos($path, $this->pathPrefix) !== 0) {
                $effectivePath = $this->pathPrefix . (strpos($path, '/') === 0 ? $path : '/' . $path);
            }
        }
        $url = $this->baseUrl . $effectivePath;
        $attempt = 0;
        $lastError = null;
        do {
            $attempt++;
            $ch = curl_init();
            $headers = [
                'Accept: application/json',
                'Authorization: Bearer ' . $this->token,
            ];
            $options = [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => $this->timeout,
                CURLOPT_TIMEOUT => $this->timeout,
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_HEADER => true,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_MAXREDIRS => 0,
                CURLOPT_USERAGENT => 'VirakCloudReseller-WHMCS/1.0',
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            ];
            if ($data !== null) {
                $json = json_encode($data);
                $headers[] = 'Content-Type: application/json';
                $options[CURLOPT_HTTPHEADER] = $headers;
                $options[CURLOPT_POSTFIELDS] = $json;
            }
            
            
            curl_setopt_array($ch, $options);
            $responseRaw = curl_exec($ch);
            $curlErrNo   = curl_errno($ch);
            $curlErr     = curl_error($ch);
            $status      = curl_getinfo($ch, CURLINFO_HTTP_CODE) ?: 0;
            // If curl_exec returned false, avoid calling substr on a boolean
            if ($responseRaw === false || $responseRaw === null) {
                $headerSize = 0;
                $headerRaw = '';
                $responseBody = '';
            } else {
                $headerSize  = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
                $headerRaw   = substr($responseRaw, 0, $headerSize);
                $responseBody= substr($responseRaw, $headerSize);
            }
            curl_close($ch);

            // Parse headers
            $headersAssoc = [];
            foreach (preg_split('/\r?\n/', trim($headerRaw)) as $line) {
                if (strpos($line, ':') !== false) {
                    list($k, $v) = array_map('trim', explode(':', $line, 2));
                    $headersAssoc[strtolower($k)] = $v;
                }
            }

            // Debug log of every API call (Module Log)
            $in  = $data !== null ? json_encode($data) : '';
            $out = $responseBody;
            $extra = ['status' => $status, 'method' => $method, 'url' => $url, 'curlErrNo' => $curlErrNo, 'curlErr' => $curlErr, 'headers' => $headersAssoc];
            
            // Use Helper class for logging to ensure consistent behavior
            Helper::log('virakcloudreseller', $method . ' ' . $path, json_encode(['request' => $in, 'response' => $out, 'extra' => $extra]));
    if ($curlErrNo !== 0) {
                $lastError = new Exception('cURL error: ' . $curlErr);
                // retry on network errors
            } elseif ($status >= 200 && $status < 300) {
                // decode JSON
                $decoded = json_decode($responseBody, true);
                if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
                    return [];
                }
                return $decoded;
            } else {
                // non‑success status; try to decode error message
                $decoded = json_decode($responseBody, true);
                $msg = null;
                if (is_array($decoded)) {
                    $msg = isset($decoded['message']) ? $decoded['message'] : (isset($decoded['error']) ? $decoded['error'] : null);
                    // Handle nested error structures
                    if (!$msg && isset($decoded['errors']) && is_array($decoded['errors'])) {
                        $msg = implode(', ', $decoded['errors']);
                    }
                }
                $msg = $msg ?: 'HTTP ' . $status;
                
                // Create more descriptive error messages
                switch ($status) {
                    case 400:
                        $msg = 'Bad Request: ' . $msg;
                        break;
                    case 401:
                        $msg = 'Unauthorized: Invalid API token';
                        break;
                    case 403:
                        $msg = 'Forbidden: Insufficient permissions';
                        break;
                    case 404:
                        $msg = 'Not Found: Resource does not exist';
                        break;
                    case 429:
                        $msg = 'Rate Limited: Too many requests';
                        break;
                    case 500:
                        $msg = 'Server Error: ' . $msg;
                        break;
                    case 502:
                    case 503:
                    case 504:
                        $msg = 'Service Unavailable: ' . $msg;
                        break;
                }
                
                $lastError = new Exception($msg);
                // Do not retry client errors (4xx) except 429 too many requests
                if ($status >= 400 && $status < 500 && $status != 429) {
                    break;
                }
            }
            // exponential backoff (100ms * 2^(attempt-1))
            usleep((int)pow(2, $attempt - 1) * 100000);
        } while ($attempt <= $this->retries);
        if ($lastError) {
            throw $lastError;
        }
        throw new Exception('Unknown error');
    }

    /**
     * Fetch available service offerings (flavours) for a specific zone.
     *
     * This is a convenience wrapper around the internal request() method to
     * allow external code (like CLI tools) to retrieve service offerings
     * without exposing the internal request mechanism directly. It returns
     * the decoded API response as an array or throws an Exception on error.
     *
     * @param string $zoneId The zone identifier
     * @return array
     * @throws Exception on failure
     */
    public function getServiceOfferings($zoneId)
    {
        $cacheKey = 'service_offerings_' . $zoneId;
        $cached = $this->getCache($cacheKey);
        if ($cached !== null) {
            return $cached;
        }
        
        $zoneId = urlencode($zoneId);
        $result = $this->request('GET', "/zone/{$zoneId}/instance/service-offerings");
        $this->setCache($cacheKey, $result);
        return $result;
    }

    /**
     * Fetch available VM images for a specific zone.
     *
     * @param string $zoneId The zone identifier
     * @return array
     * @throws Exception on failure
     */
    public function getVmImages($zoneId)
    {
        $cacheKey = 'vm_images_' . $zoneId;
        $cached = $this->getCache($cacheKey);
        if ($cached !== null) {
            return $cached;
        }
        
        $zoneId = urlencode($zoneId);
        $result = $this->request('GET', "/zone/{$zoneId}/instance/vm-images");
        $this->setCache($cacheKey, $result);
        return $result;
    }

    /**
     * Fetch available networks for a specific zone.
     *
     * @param string $zoneId The zone identifier
     * @return array
     * @throws Exception on failure
     */
    public function getNetworks($zoneId)
    {
        $cacheKey = 'networks_' . $zoneId;
        $cached = $this->getCache($cacheKey);
        if ($cached !== null) {
            return $cached;
        }
        
        $zoneId = urlencode($zoneId);
        $result = $this->request('GET', "/zone/{$zoneId}/network");
        $this->setCache($cacheKey, $result);
        return $result;
    }

    /**
     * Fetch a list of available zones (datacenters).
     *
     * Returns an array of zones, each containing an id, name and location.  A
     * valid API token with the `zone:list` ability is required to access this
     * endpoint.  See the API documentation for more details.
     *
     * @return array
     * @throws Exception on failure
     */
    public function getZones()
    {
        $cacheKey = 'zones';
        $cached = $this->getCache($cacheKey);
        if ($cached !== null) {
            return $cached;
        }
        
        $result = $this->request('GET', '/zones');
        $this->setCache($cacheKey, $result);
        return $result;
    }
}