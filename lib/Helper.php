<?php
namespace VirakCloudReseller;

use WHMCS\Module\Logger; // optional; fallback to logModuleCall

/**
 * Helper utilities for the Virak Cloud Reseller module.
 *
 * Contains common functions used throughout the module such as token
 * masking, reverse DNS template expansion, FQDN validation and module
 * logging. Keeping these helpers in a dedicated class reduces
 * duplication and makes it easy to unit test the behaviour outside of
 * the WHMCS runtime.
 */
class Helper
{
    /**
     * Redact an API token so that only the first 4 and last 4 characters
     * remain visible.  Useful when displaying tokens in the admin UI or
     * writing to logs.
     *
     * @param string $token The original token
     * @return string The masked token
     */
    public static function maskToken($token)
    {
        $token = (string)$token;
        if (strlen($token) <= 8) {
            return str_repeat('*', strlen($token));
        }
        return substr($token, 0, 4) . str_repeat('*', max(strlen($token) - 8, 0)) . substr($token, -4);
    }

    /**
     * Expand a reverse DNS template by replacing placeholders with
     * concrete values.  Supported placeholders include {instanceId},
     * {ip} and {clientId}.  After replacement, the result is validated
     * as a fully qualified domain name.  If the result is not valid an
     * exception is thrown.
     *
     * @param string $template
     * @param string $instanceId
     * @param string $ip
     * @param int    $clientId
     * @return string
     * @throws \Exception
     */
    public static function expandReverseDnsTemplate($template, $instanceId, $ip, $clientId)
    {
        $result = str_replace(
            ['{instanceId}', '{ip}', '{clientId}'],
            [$instanceId, $ip, $clientId],
            $template
        );
        if (!self::isValidFqdn($result)) {
            throw new \Exception('Invalid reverse DNS hostname generated');
        }
        return $result;
    }

    /**
     * Simple FQDN validation.  Ensures the hostname contains only
     * alphanumeric characters and hyphens, has at least one dot and
     * does not start or end with a hyphen.  This is a basic check and
     * may be expanded if stricter validation is desired.
     *
     * @param string $fqdn
     * @return bool
     */
    public static function isValidFqdn($fqdn)
    {
        $fqdn = (string)$fqdn;
        // Must contain at least one dot
        if (strpos($fqdn, '.') === false) {
            return false;
        }
        // Split into labels and validate each
        $labels = explode('.', $fqdn);
        foreach ($labels as $label) {
            if ($label === '' || strlen($label) > 63) {
                return false;
            }
            if ($label[0] === '-' || substr($label, -1) === '-') {
                return false;
            }
            if (!preg_match('/^[A-Za-z0-9-]+$/', $label)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Write a structured log entry using WHMCS's logModuleCall helper.  This
     * utility automatically timestamps entries and protects against
     * accidentally logging sensitive data such as API tokens.  Only a
     * message string is logged; request and response bodies are omitted.
     *
     * @param string $module Module name
     * @param string $action Action or function name
     * @param string $message Human readable message
     * @return void
     */
    public static function log($module, $action, $message)
    {
        // Use WHMCS built‑in logging.  Leave request/response empty to avoid
        // leaking sensitive data.  Additional metadata can be passed as
        // the last parameter if required.
        if (function_exists('logModuleCall')) {
            logModuleCall($module, $action, '', $message, '');
        } elseif (class_exists('WHMCS\Module\Logger')) {
            // Use the WHMCS Logger class if available
            $logger = new \WHMCS\Module\Logger();
            $logger->log($action, $message, $module);
        }
    }
}