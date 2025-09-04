<?php
/**
 * Virak Cloud Reseller provisioning module for WHMCS
 *
 * This module allows WHMCS to provision and manage Virak Cloud virtual machines
 * on behalf of resellers. The implementation follows the recommended
 * provisioning module structure provided by WHMCS and adds a lightweight
 * API client for communicating with the Virak Cloud public API. All
 * configuration values are defined via the ConfigOptions function and are
 * considered admin-only settings. Sensitive information such as API tokens
 * are stored using the password field type so WHMCS will handle encryption
 * and masking automatically.
 *
 * @see https://developers.whmcs.com/provisioning-modules/
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Database\Capsule;
use VirakCloudReseller\Helper;

require_once __DIR__ . '/lib/ApiClient.php';
require_once __DIR__ . '/lib/Helper.php';

/**
 * Define module meta data.  This informs WHMCS of the module name, API
 * version and other descriptive details. The DisplayName will appear in
 * the module selection drop down when adding a new server. The API
 * version of 1.1 enables the TestConnection function.
 *
 * @return array
 */
function virakcloudreseller_MetaData()
{
    return [
        'DisplayName' => 'Virak Cloud Reseller',
        'APIVersion'   => '1.1',
        // Set RequiresServer to true so WHMCS will allow a server of this type to
        // be created. Setting this to false hides the module from the add server
        // dropdown, which prevents users from assigning Virak Cloud to a server
        // and thus the module will not appear in the server list. See
        // https://developers.whmcs.com/provisioning-modules/meta-data-params/#requiresserver
        'RequiresServer' => true,
        'DefaultNonSSLPort' => '443',
        'DefaultSSLPort'    => '443',
        'ServiceSingleSignOnLabel' => 'Open Console',
        'AdminSingleSignOnLabel'   => 'Open Console',
        // Module logo for display in WHMCS admin area
        'Logo' => 'logo.png',
        // Module description
        'Description' => 'Provision and manage Virak Cloud virtual machine instances directly from WHMCS. Features include instance management, power controls, snapshot support, and comprehensive monitoring.',
        // Support contact information
        'SupportEmail' => 'support@virakcloud.com',
        'SupportUrl' => 'https://virakcloud.com/support',
        // Module category
        'Category' => 'Cloud Hosting',
        // Integration developer information
        'Author' => 'Virak Cloud',
        'AuthorUrl' => 'https://virakcloud.com',
    ];
}

/**
 * Define module configuration options.  These options are presented to the
 * administrator when configuring a server of this type and are not visible
 * to end users ordering products.  They are used to supply the API
 * connection details and enable or disable optional features.
 *
 * The array keys returned here must exactly match the names used when
 * accessing $params['configoptionX'] within other module functions.
 *
 * @return array
 */

function virakcloudreseller_ConfigOptions()
{
    return [
        // Core API configuration
        'API Base URL' => [
            'FriendlyName' => 'API Base URL',
            'Type'         => 'text',
            'Size'         => '64',
            'Default'      => 'https://public-api.virakcloud.com',
            'Description'  => 'Base URL used for all API requests',
        ],
        'API Token' => [
            'FriendlyName' => 'API Token',
            'Type'         => 'password',
            'Size'         => '64',
            'Description'  => 'Your Virak Cloud API bearer token (kept secret)',
        ],

        // Dynamic selection fields. These dropdowns are populated by loader
        // functions that query the API using the base URL and token above.  The
        // selected values serve as defaults when provisioning new services.
        'Zone' => [
            'FriendlyName' => 'Zone',
            'Type'         => 'dropdown',
            'Loader'       => 'virakcloudreseller_ZonesLoader',
            'SimpleMode'   => true,
            'ReloadOnChange' => true,
            'Description'  => 'Select the datacenter zone to deploy instances in',
        ],
        'Service Offering' => [
            'FriendlyName' => 'Service Offering',
            'Type'         => 'dropdown',
            'Loader'       => 'virakcloudreseller_ServiceOfferingsLoader',
            'SimpleMode'   => true,
            'Description'  => 'Select the compute flavour to use by default',
        ],
        'VM Image' => [
            'FriendlyName' => 'VM Image',
            'Type'         => 'dropdown',
            'Loader'       => 'virakcloudreseller_ImagesLoader',
            'SimpleMode'   => true,
            'Description'  => 'Select the operating system or application image',
        ],
        'Network' => [
            'FriendlyName' => 'Network',
            'Type'         => 'dropdown',
            'Loader'       => 'virakcloudreseller_NetworksLoader',
            'SimpleMode'   => true,
            'Description'  => 'Select the network to attach the instance to',
        ],

        // Advanced Mode - Manual Configuration Fields
        'Zone ID (Advanced)' => [
            'FriendlyName' => 'Zone ID',
            'Type'         => 'text',
            'Size'         => '32',
            'Description'  => 'Zone ID for advanced configuration (e.g., 01gg7tvgt37mke88etpy7m3g67)',
        ],
        'Service Offering ID (Advanced)' => [
            'FriendlyName' => 'Service Offering ID',
            'Type'         => 'text',
            'Size'         => '32',
            'Description'  => 'Service Offering ID for advanced configuration',
        ],
        'VM Image ID (Advanced)' => [
            'FriendlyName' => 'VM Image ID',
            'Type'         => 'text',
            'Size'         => '32',
            'Description'  => 'VM Image ID for advanced configuration',
        ],
        'Network ID (Advanced)' => [
            'FriendlyName' => 'Network ID',
            'Type'         => 'text',
            'Size'         => '32',
            'Description'  => 'Network ID for advanced configuration',
        ],

        // Feature toggles
        'Enable Snapshots' => [
            'FriendlyName' => 'Snapshots',
            'Type'         => 'yesno',
            'Description'  => 'Allow snapshot creation for instances',
        ],
        'Enable IPv6' => [
            'FriendlyName' => 'IPv6',
            'Type'         => 'yesno',
            'Description'  => 'Allow IPv6 addresses to be provisioned',
        ],
        'Enable Firewall' => [
            'FriendlyName' => 'Firewall',
            'Type'         => 'yesno',
            'Description'  => 'Enable firewall management features',
        ],
        'Enable Volumes' => [
            'FriendlyName' => 'Volumes',
            'Type'         => 'yesno',
            'Description'  => 'Allow additional block storage volumes',
        ],
        'Enable Network Management' => [
            'FriendlyName' => 'Networks',
            'Type'         => 'yesno',
            'Description'  => 'Expose network management actions',
        ],

        // Other settings
        'Console URL' => [
            'FriendlyName' => 'White-label Console URL',
            'Type'         => 'text',
            'Size'         => '64',
            'Description'  => 'Optional override for the console base URL',
        ],
        'Reverse DNS Template' => [
            'FriendlyName' => 'Reverse DNS Template',
            'Type'         => 'text',
            'Size'         => '64',
            'Description'  => 'Use {instanceId}, {ip}, {clientId} to build hostnames',
        ],
        'Timeout' => [
            'FriendlyName' => 'Timeout (seconds)',
            'Type'         => 'text',
            'Size'         => '5',
            'Default'      => '20',
            'Description'  => 'HTTP timeout for API calls',
        ],
        'Retries' => [
            'FriendlyName' => 'Retries',
            'Type'         => 'text',
            'Size'         => '2',
            'Default'      => '2',
            'Description'  => 'Number of retries on failure',
        ],
        'API Path Prefix' => [
            'FriendlyName' => 'API Path Prefix',
            'Type'         => 'text',
            'Size'         => '32',
            'Default'      => '',
            'Description'  => 'Optional path prefix for API routes (for example /api/external). Leave empty if base URL already includes the API path.',
        ],
    ];
}

/**
 * Helper to map configuration options from the numbered configoption fields
 * into a more convenient associative array.  Booleans are normalised to
 * boolean types and numeric values are cast where applicable.
 *
 * @param array $params Module parameters
 * @return array
 */
function virakcloudreseller_getConfig(array $params)
{
    // List of configuration option names as defined in virakcloudreseller_ConfigOptions.
    // The order must match the order returned by ConfigOptions so that the
    // configoptionX values in $params align correctly.  If you add or remove
    // fields in ConfigOptions, update this list accordingly.
    $names = [
        'API Base URL',
        'API Token',
        'Zone',
        'Service Offering',
        'VM Image',
        'Network',
        'Zone ID (Advanced)',
        'Service Offering ID (Advanced)',
        'VM Image ID (Advanced)',
        'Network ID (Advanced)',
        'Enable Snapshots',
        'Enable IPv6',
        'Enable Firewall',
        'Enable Volumes',
        'Enable Network Management',
        'Console URL',
        'Reverse DNS Template',
        'Timeout',
        'Retries',
        'API Path Prefix',
    ];
    $out = [];
    foreach ($names as $idx => $name) {
        $key = 'configoption' . ($idx + 1);
        $value = isset($params[$key]) ? $params[$key] : '';
        $out[$name] = $value;
    }
    // Determine the API base URL. Prefer the configured option; otherwise use the
    // server hostname if set on the server. If no scheme is provided, prefix
    // with https:// for security. Default to the public Virak Cloud API.
    $baseUrl = trim($out['API Base URL']);
    if ($baseUrl === '' || $baseUrl === 'https://public-api.virakcloud.com') {
        if (!empty($params['serverhostname'])) {
            $host = trim($params['serverhostname']);
            if (!preg_match('/^https?:\/\//i', $host)) {
                $host = 'https://' . $host;
            }
            $baseUrl = rtrim($host, '/');
        } else {
            $baseUrl = 'https://public-api.virakcloud.com';
        }
    }

    // Determine the API token. Prefer the configured option; otherwise fall back
    // to the server password or access hash fields. Many WHMCS server modules
    // store API keys in the password or access hash because there is no custom
    // field support on the server configuration page. The serverpassword is
    // encrypted by WHMCS whereas the access hash can accommodate longer tokens.
    $token = $out['API Token'];
    if (empty($token)) {
        if (!empty($params['serverpassword'])) {
            $token = $params['serverpassword'];
        } elseif (!empty($params['serveraccesshash'])) {
            $token = trim($params['serveraccesshash']);
        } else {
            $token = '';
        }
    }

    return [
        'base_url'      => rtrim($baseUrl, '/'),
        'token'         => $token,
        // Selected defaults from the dynamic dropdowns (Simple Mode) or manual IDs (Advanced Mode)
        'zone_id'       => !empty($out['Zone']) ? trim($out['Zone']) : 
                          (!empty($out['Zone ID (Advanced)']) ? trim($out['Zone ID (Advanced)']) : ''),
        'service_offering' => !empty($out['Service Offering']) ? trim($out['Service Offering']) : 
                             (!empty($out['Service Offering ID (Advanced)']) ? trim($out['Service Offering ID (Advanced)']) : ''),
        'image'         => !empty($out['VM Image']) ? trim($out['VM Image']) : 
                          (!empty($out['VM Image ID (Advanced)']) ? trim($out['VM Image ID (Advanced)']) : ''),
        'network'       => !empty($out['Network']) ? trim($out['Network']) : 
                          (!empty($out['Network ID (Advanced)']) ? trim($out['Network ID (Advanced)']) : ''),
        'features'      => [
            'snapshots' => !empty($out['Enable Snapshots']),
            'ipv6'      => !empty($out['Enable IPv6']),
            'firewall'  => !empty($out['Enable Firewall']),
            'volumes'   => !empty($out['Enable Volumes']),
            'networks'  => !empty($out['Enable Network Management']),
        ],
        'console_url'   => trim($out['Console URL']),
        'rdns_template' => trim($out['Reverse DNS Template']),
        'timeout'       => (int)($out['Timeout'] ?: 20),
        'retries'       => (int)($out['Retries'] ?: 2),
        'path_prefix'   => trim($out['API Path Prefix'] ?? ''),
    ];
}

/**
 * Try to get the currently selected Zone ID even if the admin hasn't clicked
 * "Save Changes" yet. WHMCS only passes saved values in $params['configoptionX'],
 * so when a loader depends on another field (Zone -> Offerings/Images/Network),
 * we also inspect the current request payload.
 *
 * @param array $params
 * @return string zone id or empty string
 */
function virakcloudreseller_resolveZoneId(array $params)
{
    // 1) Saved value (most reliable on a fresh page load)
    if (!empty($params['configoption3'])) {
        return trim($params['configoption3']);
    }

    // 2) Product config parsed by our getConfig helper (uses friendly names)
    try {
        $cfg = virakcloudreseller_getConfig($params);
        if (!empty($cfg['zone_id'])) {
            return trim($cfg['zone_id']);
        }
    } catch (\Throwable $e) {
        // ignore
    }

    // 3) Unsaved value in the current request (when admin just changed the field)
    if (isset($_REQUEST)) {
        // direct flat param
        if (!empty($_REQUEST['configoption3'])) {
            return trim($_REQUEST['configoption3']);
        }
        // grouped configoptions array
        if (isset($_REQUEST['configoption']) && is_array($_REQUEST['configoption'])) {
            if (!empty($_REQUEST['configoption'][3])) {
            return trim($_REQUEST['configoption'][3]);
            }
            if (!empty($_REQUEST['configoption']['Zone'])) {
            return trim($_REQUEST['configoption']['Zone']);
            }
        }
    }
    // 4) Fallback: if there is exactly one zone available, use it automatically
    try {
        $cfg = virakcloudreseller_getConfig($params);
        if (!empty($cfg['token'])) {
            $client = new VirakCloudReseller\ApiClient($cfg['base_url'], $cfg['token'], $cfg['timeout'], $cfg['retries'], $cfg['path_prefix']);
            $resp = $client->getZones();
            if (isset($resp['data']) && is_array($resp['data']) && count($resp['data']) === 1) {
                $only = reset($resp['data']);
                if (!empty($only['id'])) {
                    return (string)$only['id'];
                }
            }
        }
    } catch (\Throwable $e) {
    }
    
    return '';
}

/**
 * Loader function to populate the Zone dropdown in the module configuration.  It
 * queries the Virak Cloud API for available zones and returns an array of
 * identifier => display label pairs.  If the API credentials are not set
 * or the request fails, an exception is thrown to alert the admin.
 *
 * @param array $params Module parameters including configoption values
 * @return array
 * @throws Exception
 */
function virakcloudreseller_ZonesLoader(array $params)
{

    try {
    $cfg = virakcloudreseller_getConfig($params);
        if (empty($cfg['token'])) { 
            return ['' => 'Please configure API Token first']; 
        }
        
    $client = new VirakCloudReseller\ApiClient(
        $cfg['base_url'],
        $cfg['token'],
        $cfg['timeout'],
        $cfg['retries'],
        $cfg['path_prefix']
    );
        
    $resp = $client->getZones();
        if (!isset($resp['data']) || !is_array($resp['data'])) { 
            return ['' => 'Failed to load zones from API']; 
        }
        
    $zones = [];
    foreach ($resp['data'] as $zone) {
        $id   = isset($zone['id']) ? (string)$zone['id'] : null;
        $name = isset($zone['name']) ? (string)$zone['name'] : $id;
        if ($id) {
            $zones[$id] = $name;
        }
    }
        
    if (empty($zones)) {
            return ['' => 'No zones available'];
    }
        
    return $zones;
        
    } catch (\Exception $e) {
        return ['' => 'Error loading zones: ' . $e->getMessage()];
    }
}

/**
 * Loader for the Service Offering dropdown.  Requires that a zone has been
 * selected.  Uses configoption3 (Zone) to determine which zone to query.
 *
 * @param array $params Module parameters
 * @return array
 * @throws Exception
 */
function virakcloudreseller_ServiceOfferingsLoader(array $params)
{
    try {

    // Zone is the third configuration option (configoption3)
    $zoneId = virakcloudreseller_resolveZoneId($params);
        if ($zoneId === '') { 
            return ['' => 'Please select a Zone first']; 
        }
        
$cfg = virakcloudreseller_getConfig($params);
        if (empty($cfg['token'])) { 
            return ['' => 'Please configure API Token first']; 
        }
        
    $client = new VirakCloudReseller\ApiClient(
        $cfg['base_url'],
        $cfg['token'],
        $cfg['timeout'],
        $cfg['retries'],
        $cfg['path_prefix']
    );
        
    $resp = $client->getServiceOfferings($zoneId);
        if (!isset($resp['data']) || !is_array($resp['data'])) { 
            return ['' => 'Failed to load service offerings from API']; 
        }
        
    $offers = [];
    foreach ($resp['data'] as $off) {
        $id   = isset($off['id']) ? (string)$off['id'] : null;
        $name = isset($off['name']) ? (string)$off['name'] : $id;
        if ($id) {
            $offers[$id] = $name;
        }
    }
        
        if (empty($offers)) { 
            return ['' => 'No service offerings available for this zone']; 
        }
        
        Helper::log('virakcloudreseller','virakcloudreseller_ServiceOfferingsLoader','service_offerings_count: ' . count($offers));
    return $offers;
        
    } catch (\Throwable $e) {
        return ['' => 'Error loading service offerings: ' . $e->getMessage()];
    }
}

/**
 * Loader for the VM Image dropdown.  Requires that a zone has been selected.
 *
 * @param array $params Module parameters
 * @return array
 * @throws Exception
 */
function virakcloudreseller_ImagesLoader(array $params)
{
    try {

    $zoneId = virakcloudreseller_resolveZoneId($params);
        if ($zoneId === '') { 
            return ['' => 'Please select a Zone first']; 
        }
        
$cfg = virakcloudreseller_getConfig($params);
        if (empty($cfg['token'])) { 
            return ['' => 'Please configure API Token first']; 
        }
        
    $client = new VirakCloudReseller\ApiClient(
        $cfg['base_url'],
        $cfg['token'],
        $cfg['timeout'],
        $cfg['retries'],
        $cfg['path_prefix']
    );
        
    $resp = $client->getVmImages($zoneId);
        if (!isset($resp['data']) || !is_array($resp['data'])) { 
            return ['' => 'Failed to load VM images from API']; 
        }
        
    $images = [];
    foreach ($resp['data'] as $img) {
        $id = isset($img['id']) ? (string)$img['id'] : null;
        $label = $img['display_text'] ?? ($img['name'] ?? $id);
        if ($id) {
            $images[$id] = (string)$label;
        }
    }
        
        if (empty($images)) { 
            return ['' => 'No VM images available for this zone']; 
        }
        
        Helper::log('virakcloudreseller','virakcloudreseller_ImagesLoader','vm_images_count: ' . count($images));
    return $images;
        
    } catch (\Throwable $e) {
        return ['' => 'Error loading VM images: ' . $e->getMessage()];
    }
}

/**
 * Loader for the Network dropdown.  Requires that a zone has been selected.
 *
 * @param array $params Module parameters
 * @return array
 * @throws Exception
 */
function virakcloudreseller_NetworksLoader(array $params)
{
    try {

    $zoneId = virakcloudreseller_resolveZoneId($params);
        if ($zoneId === '') { 
            return ['' => 'Please select a Zone first']; 
        }
        
$cfg = virakcloudreseller_getConfig($params);
        if (empty($cfg['token'])) { 
            return ['' => 'Please configure API Token first']; 
        }
        
    $client = new VirakCloudReseller\ApiClient(
        $cfg['base_url'],
        $cfg['token'],
        $cfg['timeout'],
        $cfg['retries'],
        $cfg['path_prefix']
    );
        
    $resp = $client->getNetworks($zoneId);
        if (!isset($resp['data']) || !is_array($resp['data'])) { 
            return ['' => 'Failed to load networks from API']; 
        }
        
    $nets = [];
    foreach ($resp['data'] as $net) {
        $id   = isset($net['id']) ? (string)$net['id'] : null;
        $name = $net['name'] ?? $id;
        if ($id) {
            $nets[$id] = (string)$name;
        }
    }
        
        if (empty($nets)) { 
            return ['' => 'No networks available for this zone']; 
        }
        
        Helper::log('virakcloudreseller','virakcloudreseller_NetworksLoader','networks_count: ' . count($nets));
    return $nets;
        
    } catch (\Throwable $e) {
        return ['' => 'Error loading networks: ' . $e->getMessage()];
    }
}

/**
 * Test connection to the Virak Cloud API using the supplied credentials.  This
 * method is invoked from the WHMCS server configuration screen when the
 * administrator clicks the "Test Connection" button.  A successful
 * connection returns an array with success=true.  Exceptions are caught
 * and returned as error messages.
 *
 * @param array $params
 * @return array
 */
function virakcloudreseller_TestConnection(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        $client->testConnection();
        return ['success' => true, 'error' => ''];
    } catch (\Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

/**
 * Provision a new Virak Cloud instance.  This function will be called when
 * WHMCS requests creation of a new service. The function reads
 * configuration values, constructs the API payload based upon configurable
 * options, performs the API call and stores the resulting instance ID in
 * the service username field.  In case of failure, an error message is
 * returned to WHMCS.
 *
 * @param array $params
 * @return string "success" or an error message
 */
function virakcloudreseller_CreateAccount(array $params)
{
    try {
        
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        // Build the API payload from configurable options or fallback to product defaults.
        $payload = [];
        // Service offering ID (flavor).  Prefer configurable option named 'Service Offering';
        // fall back to the product's default configured value if not provided.
        $serviceOfferingId = null;
        if (isset($params['configoptions']['Service Offering']) && $params['configoptions']['Service Offering'] !== '') {
            $serviceOfferingId = trim($params['configoptions']['Service Offering']);
        } elseif (!empty($cfg['service_offering'])) {
            $serviceOfferingId = trim($cfg['service_offering']);
        }
        if ($serviceOfferingId) {
            // Validate service offering ID format
            if (!preg_match('/^[a-zA-Z0-9]{26}$/', $serviceOfferingId)) {
                throw new Exception('Invalid service offering ID format');
            }
            $payload['service_offering_id'] = $serviceOfferingId;
        }
        // VM image ID
        $imageId = null;
        if (isset($params['configoptions']['VM Image']) && $params['configoptions']['VM Image'] !== '') {
            $imageId = trim($params['configoptions']['VM Image']);
        } elseif (!empty($cfg['image'])) {
            $imageId = trim($cfg['image']);
        }
        if ($imageId) {
            // Validate VM image ID format
            if (!preg_match('/^[a-zA-Z0-9]{26}$/', $imageId)) {
                throw new Exception('Invalid VM image ID format');
            }
            $payload['vm_image_id'] = $imageId;
        }
        // Network IDs.  Accept multiple networks as comma-separated values or single string.
        $networkIds = [];
        if (isset($params['configoptions']['Network']) && $params['configoptions']['Network'] !== '') {
            $val = trim($params['configoptions']['Network']);
            // If multiple networks are separated by commas, split them.
            $networkIds = array_filter(array_map('trim', explode(',', $val)));
        } elseif (!empty($cfg['network'])) {
            $networkIds = [ trim($cfg['network']) ];
        }
        if (!empty($networkIds)) {
            // Validate each network ID format
            foreach ($networkIds as $networkId) {
                if (!preg_match('/^[a-zA-Z0-9]{26}$/', $networkId)) {
                    throw new Exception('Invalid network ID format: ' . $networkId);
                }
            }
            $payload['network_ids'] = array_values($networkIds);
        }
        // Optional IPv6 flag if present as a configurable option.  Convert to boolean.
        if (isset($params['configoptions']['IPv6'])) {
            $val = $params['configoptions']['IPv6'];
            $payload['ipv6'] = (strtolower($val) === 'yes' || strtolower($val) === 'on' || strtolower($val) === 'true');
        }
        // Optional extra storage in GB
        if (isset($params['configoptions']['Extra Storage'])) {
            $extraStorage = (int)$params['configoptions']['Extra Storage'];
            if ($extraStorage < 0 || $extraStorage > 1000) {
                throw new Exception('Extra storage must be between 0 and 1000 GB');
            }
            $payload['extra_storage_gb'] = $extraStorage;
        }
        // Instance name is required by the API.  Use order number for better tracking.
        // Try to get the actual order number (not order ID) from various sources
        $orderNumber = null;
        
        // Check if we can get the order number from the service record
        if (isset($params['serviceid'])) {
            try {
                $service = Capsule::table('tblhosting')
                    ->where('id', $params['serviceid'])
                    ->first();
                
                if ($service && isset($service->orderid)) {
                    // Get the actual order number from the orders table
                    $order = Capsule::table('tblorders')
                        ->where('id', $service->orderid)
                        ->first();
                    
                    if ($order && isset($order->ordernum)) {
                        $orderNumber = $order->ordernum;
                    }
                }
            } catch (\Exception $e) {
                // Ignore database errors, fall back to service ID
            }
        }
        
        // If we still don't have an order number, fall back to service ID
        if (!$orderNumber) {
            $serviceId = (int)$params['serviceid'];
            if ($serviceId <= 0) {
                throw new Exception('Invalid service ID');
            }
            $orderNumber = $serviceId; // Use service ID as fallback
        }
        
        $payload['name'] = 'svc-' . $orderNumber;
        // Determine the zone ID to deploy into.  Prefer configurable option named 'Zone' or product default.
        $zoneId = null;
        if (isset($params['configoptions']['Zone']) && $params['configoptions']['Zone'] !== '') {
            $zoneId = $params['configoptions']['Zone'];
        } elseif (!empty($cfg['zone_id'])) {
            $zoneId = $cfg['zone_id'];
        }
        if (!$zoneId) {
            throw new Exception('No zone selected');
        }
        
        // Validate zone ID format (should be a valid UUID-like string)
        if (!preg_match('/^[a-zA-Z0-9]{26}$/', $zoneId)) {
            throw new Exception('Invalid zone ID format');
        }
        // Call the API with the zone ID and payload.
        $response = $client->createInstance($zoneId, $payload);
        
        
        // Try multiple possible locations for the instance ID
        $instanceId = null;
        
        // Check various possible response structures
        if (isset($response['id'])) {
            $instanceId = $response['id'];
        } elseif (isset($response['data']['id'])) {
            $instanceId = $response['data']['id'];
        } elseif (isset($response['Instance']['id'])) {
            $instanceId = $response['Instance']['id'];
        } elseif (isset($response['data']['instance_id'])) {
            $instanceId = $response['data']['instance_id'];
        } elseif (isset($response['instance_id'])) {
            $instanceId = $response['instance_id'];
        }
        
        // If we still don't have an instance ID, but the API says success=true,
        // we need to query for the instance using the name we provided
        if (!$instanceId && isset($response['data']['success']) && $response['data']['success'] === true) {
            try {
                // Query for the instance by name since the API didn't return the ID
                $instances = $client->getInstances($zoneId);
                $instanceName = $payload['name'];
                
                if (isset($instances['data']) && is_array($instances['data'])) {
                    foreach ($instances['data'] as $instance) {
                        if (isset($instance['name']) && $instance['name'] === $instanceName) {
                            $instanceId = $instance['id'];
                            break;
                        }
                    }
                }
                
            } catch (\Exception $e) {
                // Ignore lookup errors
            }
        }
        
        if (!$instanceId) {
            throw new Exception('Instance ID missing from API response. Response: ' . json_encode($response));
        }
        // Update the service with instance ID and set status to Active
        Capsule::table('tblhosting')
            ->where('id', $params['serviceid'])
            ->update([
                'username' => $instanceId,
                'domainstatus' => 'Active'
            ]);
        
        
        return 'success';
    } catch (\Exception $e) {
        $errorMsg = 'Failed to create account: ' . $e->getMessage();
        Helper::log('virakcloudreseller', __FUNCTION__, $errorMsg);
        return $errorMsg;
    }
}

/**
 * Suspend an instance by issuing a stop command.  WHMCS will call this
 * when a service is suspended.  The instance ID is retrieved from the
 * service username field.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_SuspendAccount(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        $client->stopInstance($params['username'], $cfg['zone_id'], true);
        
        // Update service status to Suspended
        Capsule::table('tblhosting')
            ->where('id', $params['serviceid'])
            ->update(['domainstatus' => 'Suspended']);
        
        return 'success';
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Unsuspend an instance by starting it again.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_UnsuspendAccount(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        $client->startInstance($params['username'], $cfg['zone_id']);
        
        // Update service status to Active after unsuspending
        Capsule::table('tblhosting')
            ->where('id', $params['serviceid'])
            ->update(['domainstatus' => 'Active']);
        
        return 'success';
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Terminate an instance permanently.  If the instance no longer exists,
 * a 404 from the API is treated as success.  The username is cleared
 * after termination.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_TerminateAccount(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        $instanceId = $params['username'];
        if ($instanceId) {
            try {
                // Get instance details to retrieve the instance name
                $instanceDetails = $client->getInstance($instanceId, $cfg['zone_id']);
                $instanceName = $instanceDetails['name'] ?? null;
                
                // Delete the instance with the instance name if available
                $client->deleteInstance($instanceId, $cfg['zone_id'], $instanceName);
                
            } catch (\Exception $inner) {
                if (strpos($inner->getMessage(), '404') === false) {
                    throw $inner;
                }
                // If instance doesn't exist (404), that's fine - it's already terminated
            }
            
            // Clear the username field in the database
            Capsule::table('tblhosting')
                ->where('id', $params['serviceid'])
                ->update(['username' => '']);
        }
        return 'success';
    } catch (\Exception $e) {
        $errorMsg = 'Failed to terminate account: ' . $e->getMessage();
        Helper::log('virakcloudreseller', __FUNCTION__, $errorMsg);
        return $errorMsg;
    }
}

/**
 * Change the package of an instance.  If your API supports resizing or
 * reconfiguring instances then implement the call here.  Currently this
 * method simply logs the request and returns success.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_ChangePackage(array $params)
{
    try {
        return 'success';
    } catch (\Exception $e) {
        return $e->getMessage();
    }
}

/**
 * Change password function is not utilised because Virak Cloud does not
 * provide a password reset mechanism via the API.  It always returns success.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_ChangePassword(array $params)
{
    return 'success';
}

/**
 * Define custom buttons available to administrators.  The key represents
 * the button label and the value represents the function name without
 * the module prefix.
 *
 * @return array
 */
function virakcloudreseller_AdminCustomButtonArray($params)
{
    // Log that WHMCS requested admin custom buttons
    
    $arr = [
        'Refresh Status' => 'RefreshInstanceStatus',
        'Console'        => 'ConsoleInstance',
    ];
    
    // Get instance status to show appropriate buttons
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $instanceId = $params['username'];
        
        if ($instanceId) {
            $client = new VirakCloudReseller\ApiClient(
                $cfg['base_url'],
                $cfg['token'],
                $cfg['timeout'],
                $cfg['retries'],
                $cfg['path_prefix']
            );
            
            $details = $client->getInstance($instanceId, $cfg['zone_id']);
            $status = $details['status'] ?? $details['instance_status'] ?? 'UNKNOWN';
            
            
            // Show buttons based on status
            if (strtoupper($status) === 'UP' || strtoupper($status) === 'RUNNING') {
                // Instance is running - show Stop and Reboot
                $arr['Stop'] = 'StopInstance';
                $arr['Reboot'] = 'RebootInstance';
                
                // Add Snapshot management if enabled
                if ($cfg['features']['snapshots']) {
                    $arr['Create Snapshot'] = 'SnapshotInstance';
                    $arr['List Snapshots'] = 'ListSnapshots';
                }
            } elseif (strtoupper($status) === 'DOWN' || strtoupper($status) === 'STOPPED') {
                // Instance is stopped - show Start
                $arr['Start'] = 'StartInstance';
            }
            // For other statuses (UNKNOWN, etc.), only show Refresh and Console
        }
    } catch (\Exception $e) {
        // On error, show all buttons as fallback
        $arr['Start'] = 'StartInstance';
        $arr['Stop'] = 'StopInstance';
        $arr['Reboot'] = 'RebootInstance';
        $arr['Snapshot'] = 'SnapshotInstance';
    }
    
    return $arr;
}

/**
 * Define custom buttons available to clients.
 *
 * @return array
 */
function virakcloudreseller_ClientAreaCustomButtonArray($params)
{
    // Log that WHMCS requested client custom buttons
    
    $arr = [
        'Console' => 'ConsoleInstance',
    ];
    
    // Get instance status to show appropriate buttons
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $instanceId = $params['username'];
        
        if ($instanceId) {
            $client = new VirakCloudReseller\ApiClient(
                $cfg['base_url'],
                $cfg['token'],
                $cfg['timeout'],
                $cfg['retries'],
                $cfg['path_prefix']
            );
            
            $details = $client->getInstance($instanceId, $cfg['zone_id']);
            $status = $details['status'] ?? $details['instance_status'] ?? 'UNKNOWN';
            
            
            // Show buttons based on status
            if (strtoupper($status) === 'UP' || strtoupper($status) === 'RUNNING') {
                // Instance is running - show Stop and Reboot
                $arr['Stop'] = 'StopInstance';
                $arr['Reboot'] = 'RebootInstance';
                
                // Add Snapshot management if enabled
                if ($cfg['features']['snapshots']) {
                    $arr['Create Snapshot'] = 'SnapshotInstance';
                    $arr['List Snapshots'] = 'ListSnapshots';
                }
            } elseif (strtoupper($status) === 'DOWN' || strtoupper($status) === 'STOPPED') {
                // Instance is stopped - show Start
                $arr['Start'] = 'StartInstance';
            }
            // For other statuses (UNKNOWN, etc.), only show Console
        }
    } catch (\Exception $e) {
        // On error, show all buttons as fallback
        $arr['Start'] = 'StartInstance';
        $arr['Stop'] = 'StopInstance';
        $arr['Reboot'] = 'RebootInstance';
        $arr['Snapshot'] = 'SnapshotInstance';
    }
    
    return $arr;
}

/**
 * Start instance custom action.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_StartInstance(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
    $client->startInstance($params['username'], $cfg['zone_id']);
        return 'success';
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Stop instance custom action.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_StopInstance(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
    $client->stopInstance($params['username'], $cfg['zone_id'], true);
        return 'success';
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Reboot instance custom action.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_RebootInstance(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
    $client->rebootInstance($params['username'], $cfg['zone_id']);
        return 'success';
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Snapshot instance custom action.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_SnapshotInstance(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        if (empty($cfg['features']['snapshots'])) {
            return 'Snapshots are disabled for this server configuration';
        }
        
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        
        $name = 'snapshot-' . gmdate('YmdHis');
        $result = $client->snapshotInstance($params['username'], $name, $cfg['zone_id']);
        return 'success';
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * List snapshots for an instance
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_ListSnapshots(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        if (empty($cfg['features']['snapshots'])) {
            return 'Snapshots are disabled for this server configuration';
        }
        
        // Redirect to snapshot management page
        $redirectUrl = 'clientarea.php?action=productdetails&id=' . $params['serviceid'] . '&list_snapshots=1';
        header('Location: ' . $redirectUrl);
        exit;
        
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Delete a snapshot
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_DeleteSnapshot(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        if (empty($cfg['features']['snapshots'])) {
            return 'Snapshots are disabled for this server configuration';
        }
        
        $snapshotId = $_REQUEST['snapshot_id'] ?? '';
        if (empty($snapshotId)) {
            return 'Snapshot ID is required';
        }
        
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        
        $result = $client->deleteSnapshot($params['username'], $snapshotId, $cfg['zone_id']);
        return 'success';
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Revert instance to a snapshot
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_RevertSnapshot(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        if (empty($cfg['features']['snapshots'])) {
            return 'Snapshots are disabled for this server configuration';
        }
        
        $snapshotId = $_REQUEST['snapshot_id'] ?? '';
        if (empty($snapshotId)) {
            return 'Snapshot ID is required';
        }
        
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        
        $result = $client->revertSnapshot($params['username'], $snapshotId, $cfg['zone_id']);
        return 'success';
    } catch (\Exception $e) {
        Helper::log('virakcloudreseller', __FUNCTION__, $e->getMessage());
        return $e->getMessage();
    }
}

/**
 * Snapshot management page for client area
 *
 * @param array $params
 * @return array
 */
function virakcloudreseller_SnapshotManagement(array $params)
{
    $vars = [];
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $instanceId = $params['username'];
        $vars['instanceId'] = $instanceId;
        
        // If zone_id is empty, try to get it from service details
        if (empty($cfg['zone_id'])) {
            if (!empty($params['configoptions']['Zone'])) {
                $cfg['zone_id'] = $params['configoptions']['Zone'];
            } elseif (!empty($params['configoption3'])) {
                $cfg['zone_id'] = $params['configoption3'];
            }
        }
        
        // Note: Zone ID validation removed to prevent breaking existing functionality
        
        if (empty($cfg['features']['snapshots'])) {
            $vars['error'] = 'Snapshots are disabled for this server configuration';
            return [
                'pagetitle'    => 'Snapshot Management',
                'templatefile' => 'snapshots',
                'requirelogin' => true,
                'vars'         => $vars,
            ];
        }
        
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        
        // Handle snapshot actions
        if (isset($_REQUEST['create_snapshot'])) {
            $snapshotName = $_REQUEST['snapshot_name'] ?? 'snapshot-' . gmdate('YmdHis');
            $result = $client->snapshotInstance($instanceId, $snapshotName, $cfg['zone_id']);
            $vars['success'] = 'Snapshot creation initiated successfully';
        }
        
        if (isset($_REQUEST['revert_snapshot'])) {
            $snapshotId = $_REQUEST['snapshot_id'] ?? '';
            if ($snapshotId) {
                $result = $client->revertSnapshot($instanceId, $snapshotId, $cfg['zone_id']);
                $vars['success'] = 'Snapshot revert initiated successfully';
            }
        }
        
        if (isset($_REQUEST['delete_snapshot'])) {
            $snapshotId = $_REQUEST['snapshot_id'] ?? '';
            if ($snapshotId) {
                $result = $client->deleteSnapshot($instanceId, $snapshotId, $cfg['zone_id']);
                $vars['success'] = 'Snapshot deleted successfully';
            }
        }
        
        // Get instance details to extract snapshots
        $details = $client->getInstance($instanceId, $cfg['zone_id']);
        $vars['snapshots'] = $details['snapshot'] ?? [];
        
        $vars['modulelink'] = 'clientarea.php?action=productdetails&id=' . $params['serviceid'];
        
    } catch (\Exception $e) {
        $vars['error'] = $e->getMessage();
    }
    
    return [
        'pagetitle'    => 'Snapshot Management',
        'templatefile' => 'snapshots',
        'requirelogin' => true,
        'vars'         => $vars,
    ];
}

/**
 * Refresh status custom action.  Calling this function will fetch the
 * current instance details and clear any cached data to force a refresh.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_RefreshInstanceStatus(array $params)
{
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $client = new VirakCloudReseller\ApiClient(
            $cfg['base_url'],
            $cfg['token'],
            $cfg['timeout'],
            $cfg['retries'],
            $cfg['path_prefix']
        );
        
        // Clear cache to force fresh data
        $client->clearCache();
        
        // Fetch fresh instance details
        $instanceDetails = $client->getInstance($params['username'], $cfg['zone_id']);
        
        // Fetch fresh network information
        $networkInfo = $client->getNetworkInfo($cfg['zone_id']);
        
            'instanceId' => $params['username'],
            'status' => $instanceDetails['status'] ?? 'unknown',
            'networkInfoCount' => count($networkInfo['data'] ?? [])
        ]);
        
        return 'success';
    } catch (\Exception $e) {
        $errorMsg = 'Failed to refresh instance status: ' . $e->getMessage();
        Helper::log('virakcloudreseller', __FUNCTION__, $errorMsg);
            'instanceId' => $params['username'] ?? 'unknown',
            'error' => $e->getMessage()
        ]);
        return $errorMsg;
    }
}

/**
 * Console custom action.  This function builds a URL to the instance
 * console based on the configured console URL and redirects the user.
 *
 * @param array $params
 * @return string
 */
function virakcloudreseller_ConsoleInstance(array $params)
{
    $cfg = virakcloudreseller_getConfig($params);
    $instanceId = $params['username'];
    if (!$instanceId) {
        return 'Instance not provisioned';
    }
    $base = rtrim($cfg['console_url'] ?: $cfg['base_url'], '/');
    $consoleUrl = $base . '/console/' . urlencode($instanceId);
    header('Location: ' . $consoleUrl);
    exit;
}

/**
 * Admin services tab fields.  Returns an associative array of label => value
 * pairs to display on the admin service management page.
 *
 * @param array $params
 * @return array
 */
function virakcloudreseller_AdminServicesTabFields(array $params)
{
    $fields = [];
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $instanceId = $params['username'];
        $fields['Instance ID'] = $instanceId ?: 'Not provisioned';
        $fields['API Token']  = Helper::maskToken($cfg['token']);
        $fields['Features']   = 'Snapshots: ' . ($cfg['features']['snapshots'] ? 'Yes' : 'No') . ', '
            . 'IPv6: ' . ($cfg['features']['ipv6'] ? 'Yes' : 'No') . ', '
            . 'Firewall: ' . ($cfg['features']['firewall'] ? 'Yes' : 'No') . ', '
            . 'Volumes: ' . ($cfg['features']['volumes'] ? 'Yes' : 'No') . ', '
            . 'Networks: ' . ($cfg['features']['networks'] ? 'Yes' : 'No');
            
        if ($instanceId) {
            $client = new VirakCloudReseller\ApiClient(
                $cfg['base_url'],
                $cfg['token'],
                $cfg['timeout'],
                $cfg['retries'],
                $cfg['path_prefix']
            );
            
            // Get instance details
            $details = $client->getInstance($instanceId, $cfg['zone_id']);
            
            // Get full instance details with additional information
            try {
                $fullDetails = $client->getInstanceDetails($instanceId, $cfg['zone_id']);
            } catch (\Exception $e) {
                $fullDetails = null;
            }
            
            // Get network information
            try {
                $networkInfo = $client->getNetworkInfo($cfg['zone_id']);
            } catch (\Exception $e) {
                $networkInfo = null;
            }

            // Status: prefer 'status', fall back to 'instance_status'
            if (!empty($details['status'])) {
                $fields['Status'] = $details['status'];
            } elseif (!empty($details['instance_status'])) {
                $fields['Status'] = $details['instance_status'];
            } else {
                $fields['Status'] = 'Unknown';
            }

            // Instance Name
            if (!empty($details['name'])) {
                $fields['Instance Name'] = $details['name'];
            } elseif (!empty($fullDetails['data']['name'])) {
                $fields['Instance Name'] = $fullDetails['data']['name'];
            }

            // VM Image Information
            if (!empty($fullDetails['data']['vm_image'])) {
                $vmImage = $fullDetails['data']['vm_image'];
                $imageInfo = $vmImage['name'] ?? 'Unknown';
                if (!empty($vmImage['os_name']) && !empty($vmImage['os_version'])) {
                    $imageInfo .= ' (' . $vmImage['os_name'] . ' ' . $vmImage['os_version'] . ')';
                }
                $fields['VM Image'] = $imageInfo;
            } elseif (!empty($details['vm_image']['name'])) {
                $fields['VM Image'] = $details['vm_image']['name'];
            }

            // Service Offering (Hardware Specs)
            if (!empty($fullDetails['data']['service_offering'])) {
                $offering = $fullDetails['data']['service_offering'];
                $offeringInfo = $offering['name'] ?? 'Unknown';
                if (!empty($offering['hardware'])) {
                    $hw = $offering['hardware'];
                    $offeringInfo .= ' - CPU: ' . ($hw['cpu_core'] ?? 'N/A') . ' cores @ ' . ($hw['cpu_speed_MHz'] ?? 'N/A') . ' MHz';
                    $offeringInfo .= ', RAM: ' . round(($hw['memory_mb'] ?? 0) / 1024, 1) . ' GB';
                    $offeringInfo .= ', Disk: ' . ($hw['root_disk_size_gB'] ?? 'N/A') . ' GB';
                    if (!empty($hw['network_rate'])) {
                        $offeringInfo .= ', Network: ' . $hw['network_rate'] . ' Mbps';
                    }
                }
                $fields['Service Offering'] = $offeringInfo;
            } elseif (!empty($details['service_offering']['name'])) {
                $fields['Service Offering'] = $details['service_offering']['name'];
            }

            // Zone Information
            if (!empty($fullDetails['data']['zone'])) {
                $zone = $fullDetails['data']['zone'];
                $zoneInfo = $zone['name'] ?? 'Unknown';
                if (!empty($zone['location'])) {
                    $zoneInfo .= ' (' . $zone['location'] . ')';
                }
                $fields['Zone'] = $zoneInfo;
            }

            // Creation Date
            if (!empty($details['created_at'])) {
                $fields['Created'] = date('Y-m-d H:i:s', $details['created_at']);
            } elseif (!empty($fullDetails['data']['created_at'])) {
                $fields['Created'] = date('Y-m-d H:i:s', $fullDetails['data']['created_at']);
            }

            // Username and Password
            if (!empty($details['username'])) {
                $fields['Username'] = $details['username'];
            } elseif (!empty($fullDetails['data']['username'])) {
                $fields['Username'] = $fullDetails['data']['username'];
            }
            
            if (!empty($details['password'])) {
                $fields['Password'] = $details['password'];
            } elseif (!empty($fullDetails['data']['password'])) {
                $fields['Password'] = $fullDetails['data']['password'];
            }

            // Network Information - Extract IP addresses from network data
            $publicIp = '';
            $privateIp = '';
            $ipv6 = '';
            $macAddress = '';
            
            // Try to get IP from network information first
            if (!empty($networkInfo['data']) && is_array($networkInfo['data'])) {
                foreach ($networkInfo['data'] as $network) {
                    if (!empty($network['instance_network']) && is_array($network['instance_network'])) {
                        foreach ($network['instance_network'] as $instanceNetwork) {
                            if (!empty($instanceNetwork['instance_id']) && $instanceNetwork['instance_id'] === $instanceId) {
                                if (!empty($instanceNetwork['ipaddress']) && empty($publicIp)) {
                                    $publicIp = $instanceNetwork['ipaddress'];
                                }
                                if (!empty($instanceNetwork['ipaddress_v6']) && empty($ipv6)) {
                                    $ipv6 = $instanceNetwork['ipaddress_v6'];
                                }
                                if (!empty($instanceNetwork['ipaddress_private']) && empty($privateIp)) {
                                    $privateIp = $instanceNetwork['ipaddress_private'];
                                }
                                if (!empty($instanceNetwork['macaddress']) && empty($macAddress)) {
                                    $macAddress = $instanceNetwork['macaddress'];
                                }
                            }
                        }
                    }
                }
            }
            
            // Fallback to instance details if network info didn't provide IPs
            if (empty($publicIp)) {
            if (!empty($details['publicIp'])) {
                $publicIp = $details['publicIp'];
            } elseif (!empty($details['public_ip'])) {
                $publicIp = $details['public_ip'];
            } elseif (!empty($details['public_ips']) && is_array($details['public_ips'])) {
                $publicIp = implode(', ', $details['public_ips']);
                    }
                    }
            
            if (empty($privateIp)) {
            if (!empty($details['privateIp'])) {
                $privateIp = $details['privateIp'];
            } elseif (!empty($details['private_ip'])) {
                $privateIp = $details['private_ip'];
            } elseif (!empty($details['private_ips']) && is_array($details['private_ips'])) {
                $privateIp = implode(', ', $details['private_ips']);
                }
            }
            
            if (empty($ipv6)) {
                if (!empty($details['ipv6'])) {
                    $ipv6 = $details['ipv6'];
                } elseif (!empty($details['ipv6_address'])) {
                    $ipv6 = $details['ipv6_address'];
                }
            }
            
            if (empty($macAddress)) {
                if (!empty($details['macAddress'])) {
                    $macAddress = $details['macAddress'];
                } elseif (!empty($details['mac_address'])) {
                    $macAddress = $details['mac_address'];
                }
            }

            $fields['Public IP'] = $publicIp ?: 'Not assigned';
            $fields['Private IP'] = $privateIp ?: 'Not assigned';
            
            if ($ipv6) {
                $fields['IPv6'] = $ipv6;
            }
            
            if ($macAddress) {
                $fields['MAC Address'] = $macAddress;
            }
            
            // Additional instance information
            if (!empty($details['template_id'])) {
                $fields['Template ID'] = $details['template_id'];
            }
            
            if (!empty($details['disk_offering_id'])) {
                $fields['Disk Offering ID'] = $details['disk_offering_id'];
            }
            
            if (!empty($details['service_offering_id'])) {
                $fields['Service Offering ID'] = $details['service_offering_id'];
            }
        }
    } catch (\Exception $e) {
        $fields['Error'] = $e->getMessage();
            'serviceid' => $params['serviceid'] ?? 'unknown',
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
    return $fields;
}

/**
 * Client area output.  Prepares variables for the client template and
 * returns the template name.  Error handling ensures that any API
 * exceptions are caught and displayed to the user.
 *
 * @param array $params
 * @return array
 */
function virakcloudreseller_ClientArea(array $params)
{
    $vars = [];
    try {
        $cfg = virakcloudreseller_getConfig($params);
        $instanceId = $params['username'];
        $vars['instanceId'] = $instanceId;
        
        // Handle snapshot management page
        if (isset($_REQUEST['list_snapshots']) || isset($_REQUEST['create_snapshot']) || isset($_REQUEST['revert_snapshot']) || isset($_REQUEST['delete_snapshot'])) {
            return virakcloudreseller_SnapshotManagement($params);
        }
        if ($instanceId) {
            $client = new VirakCloudReseller\ApiClient(
                $cfg['base_url'],
                $cfg['token'],
                $cfg['timeout'],
                $cfg['retries'],
                $cfg['path_prefix']
            );
            
            // Get instance details first (for backward compatibility)
            $details = $client->getInstance($instanceId, $cfg['zone_id']);
            
            // Get network information to find the instance IP
            $networkInfo = $client->getNetworkInfo($cfg['zone_id']);
            
            // Try to get full instance details with additional information
            try {
                $fullDetails = $client->getInstanceDetails($instanceId, $cfg['zone_id']);
                if (!empty($fullDetails['data'])) {
                    $vars['instanceDetails'] = $fullDetails['data'];
                    
                    // Extract VM image and service offering details
                    if (!empty($fullDetails['data']['vm_image']['name'])) {
                        $vars['vmImage'] = $fullDetails['data']['vm_image']['name'];
                    }
                    
                    if (!empty($fullDetails['data']['service_offering']['name'])) {
                        $vars['serviceOffering'] = $fullDetails['data']['service_offering']['name'];
                    }
                    
                    // Extract username and password if available
                    if (!empty($fullDetails['data']['username'])) {
                        $vars['username'] = $fullDetails['data']['username'];
                    }
                    
                    if (!empty($fullDetails['data']['password'])) {
                        $vars['password'] = $fullDetails['data']['password'];
                    }
                }
            } catch (\Exception $e) {
                // If full details fail, continue with basic details
            }
            
            // Process network information to extract IP addresses
            $vars['networkInfo'] = [];
            if (!empty($networkInfo['data']) && is_array($networkInfo['data'])) {
                    'instanceId' => $instanceId,
                    'networksCount' => count($networkInfo['data'])
                ]);
                
                foreach ($networkInfo['data'] as $network) {
                    if (!empty($network['instance_network']) && is_array($network['instance_network'])) {
                        foreach ($network['instance_network'] as $instanceNetwork) {
                            if (!empty($instanceNetwork['instance_id']) && $instanceNetwork['instance_id'] === $instanceId) {
                                // Add network context to the instance network data
                                $instanceNetwork['network_id'] = $network['id'];
                                $instanceNetwork['network_name'] = $network['name'];
                                $instanceNetwork['network_status'] = $network['status'];
                                $vars['networkInfo'][] = $instanceNetwork;
                                
                                    'networkId' => $network['id'],
                                    'networkName' => $network['name'],
                                    'instanceNetworkId' => $instanceNetwork['id'],
                                    'ipaddress' => $instanceNetwork['ipaddress'] ?? 'none',
                                    'ipaddress_v6' => $instanceNetwork['ipaddress_v6'] ?? 'none'
                                ]);
                            }
                        }
                    }
                }
            }
            
                'networkInfoCount' => count($vars['networkInfo']),
                'networkInfo' => $vars['networkInfo']
            ]);
            
            // Map status from instance details
            if (!empty($details['status'])) {
                $vars['status'] = $details['status'];
            } elseif (!empty($details['instance_status'])) {
                $vars['status'] = $details['instance_status'];
            } else {
                $vars['status'] = '';
            }
            
            // Find IP address from network information
            $vars['publicIp'] = '';
            $vars['privateIp'] = '';
            $vars['ipv6'] = '';
            $vars['macAddress'] = '';
            $vars['secondaryIps'] = [];
            
            // Extract IP information from network data
            if (!empty($vars['networkInfo'])) {
                foreach ($vars['networkInfo'] as $network) {
                    // Primary public IP
                    if (!empty($network['ipaddress']) && empty($vars['publicIp'])) {
                            $vars['publicIp'] = $network['ipaddress'];
                        }
                    
                    // IPv6 address
                    if (!empty($network['ipaddress_v6']) && empty($vars['ipv6'])) {
                            $vars['ipv6'] = $network['ipaddress_v6'];
                        }
                    
                    // Private IP
                    if (!empty($network['ipaddress_private']) && empty($vars['privateIp'])) {
                        $vars['privateIp'] = $network['ipaddress_private'];
                    }
                    
                    // MAC address
                    if (!empty($network['macaddress']) && empty($vars['macAddress'])) {
                            $vars['macAddress'] = $network['macaddress'];
                        }
                    
                    // Secondary IPs
                    if (!empty($network['secondary_ips']) && is_array($network['secondary_ips'])) {
                        $vars['secondaryIps'] = array_merge($vars['secondaryIps'], $network['secondary_ips']);
                    }
                }
            }
            
            // Fallback to traditional methods if network info didn't provide IP
            if (empty($vars['publicIp'])) {
                if (!empty($details['publicIp'])) {
                    $vars['publicIp'] = $details['publicIp'];
                } elseif (!empty($details['public_ip'])) {
                    $vars['publicIp'] = $details['public_ip'];
                } elseif (!empty($details['public_ips']) && is_array($details['public_ips'])) {
                    $vars['publicIp'] = implode(', ', $details['public_ips']);
                }
            }
            
            // Get private IP (fallback)
            if (empty($vars['privateIp'])) {
            if (!empty($details['privateIp'])) {
                $vars['privateIp'] = $details['privateIp'];
            } elseif (!empty($details['private_ip'])) {
                $vars['privateIp'] = $details['private_ip'];
            } elseif (!empty($details['private_ips']) && is_array($details['private_ips'])) {
                $vars['privateIp'] = implode(', ', $details['private_ips']);
            }
        }
            
            // Get IPv6 (fallback)
            if (empty($vars['ipv6'])) {
                if (!empty($details['ipv6'])) {
                    $vars['ipv6'] = $details['ipv6'];
                } elseif (!empty($details['ipv6_address'])) {
                    $vars['ipv6'] = $details['ipv6_address'];
                }
            }
            
            // Get MAC address (fallback)
            if (empty($vars['macAddress'])) {
                if (!empty($details['macAddress'])) {
                    $vars['macAddress'] = $details['macAddress'];
                } elseif (!empty($details['mac_address'])) {
                    $vars['macAddress'] = $details['mac_address'];
                }
            }
        }
        
        // Add user-friendly variables for the new template
        $vars['vmImage'] = '';
        if (!empty($vars['instanceDetails']['vm_image']['name'])) {
            $vars['vmImage'] = $vars['instanceDetails']['vm_image']['name'];
        } elseif (!empty($details['vm_image']['name'])) {
            $vars['vmImage'] = $details['vm_image']['name'];
        }

        $vars['serviceOffering'] = '';
        if (!empty($vars['instanceDetails']['service_offering']['name'])) {
            $vars['serviceOffering'] = $vars['instanceDetails']['service_offering']['name'];
        } elseif (!empty($details['service_offering']['name'])) {
            $vars['serviceOffering'] = $details['service_offering']['name'];
        }

        $vars['zone'] = '';
        if (!empty($vars['instanceDetails']['zone']['name'])) {
            $vars['zone'] = $vars['instanceDetails']['zone']['name'];
            if (!empty($vars['instanceDetails']['zone']['location'])) {
                $vars['zone'] .= ' (' . $vars['instanceDetails']['zone']['location'] . ')';
            }
        } elseif (!empty($details['zone']['name'])) {
            $vars['zone'] = $details['zone']['name'];
            if (!empty($details['zone']['location'])) {
                $vars['zone'] .= ' (' . $details['zone']['location'] . ')';
            }
        }

        $vars['created'] = '';
        if (!empty($vars['instanceDetails']['created_at'])) {
            $vars['created'] = date('Y-m-d H:i:s', $vars['instanceDetails']['created_at']);
        } elseif (!empty($details['created_at'])) {
            $vars['created'] = date('Y-m-d H:i:s', $details['created_at']);
        }

        // Ensure username and password are available
        if (empty($vars['username']) && !empty($details['username'])) {
            $vars['username'] = $details['username'];
        }
        if (empty($vars['password']) && !empty($details['password'])) {
            $vars['password'] = $details['password'];
        }
        
        $vars['features']   = $cfg['features'];
        $vars['modulelink'] = 'clientarea.php?action=productdetails&id=' . $params['serviceid'];
    } catch (\Exception $e) {
        $vars['error'] = $e->getMessage();
    }
    return [
        'pagetitle'    => 'Virak Cloud Reseller',
        'templatefile' => 'clientarea',
        'requirelogin' => true,
        'vars'         => $vars,
    ];
}
