<?php
/**
 * English language file for the Virak Cloud Reseller module.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

// Client Area
$_LANG['virakcloudreseller']['clientarea_heading']      = 'Server Information';
$_LANG['virakcloudreseller']['clientarea_subtitle']     = 'Manage your cloud server instance';

// Instance Status
$_LANG['virakcloudreseller']['instance_status']         = 'Instance Status';
$_LANG['virakcloudreseller']['status']                  = 'Status';
$_LANG['virakcloudreseller']['name']                    = 'Name';
$_LANG['virakcloudreseller']['operating_system']        = 'Operating System';
$_LANG['virakcloudreseller']['location']                = 'Location';
$_LANG['virakcloudreseller']['plan']                    = 'Plan';
$_LANG['virakcloudreseller']['created']                 = 'Created';
$_LANG['virakcloudreseller']['running']                 = 'Running';
$_LANG['virakcloudreseller']['stopped']                 = 'Stopped';
$_LANG['virakcloudreseller']['unknown']                 = 'Unknown';

// Access Information
$_LANG['virakcloudreseller']['access_information']      = 'Access Information';
$_LANG['virakcloudreseller']['username']                = 'Username';
$_LANG['virakcloudreseller']['password']                = 'Password';
$_LANG['virakcloudreseller']['no_access_info']          = 'No access information available';

// Network Information
$_LANG['virakcloudreseller']['network_information']     = 'Network Information';
$_LANG['virakcloudreseller']['network']                 = 'Network';
$_LANG['virakcloudreseller']['public_network']          = 'Public Network';
$_LANG['virakcloudreseller']['default']                 = 'Default';
$_LANG['virakcloudreseller']['ipv4_address']            = 'IPv4 Address';
$_LANG['virakcloudreseller']['ipv6_address']            = 'IPv6 Address';
$_LANG['virakcloudreseller']['mac_address']             = 'MAC Address';
$_LANG['virakcloudreseller']['no_network_info']         = 'No network information available';

// Hardware Specifications
$_LANG['virakcloudreseller']['hardware_specifications'] = 'Hardware Specifications';
$_LANG['virakcloudreseller']['cpu']                     = 'CPU';
$_LANG['virakcloudreseller']['memory']                  = 'Memory';
$_LANG['virakcloudreseller']['disk']                    = 'Disk';
$_LANG['virakcloudreseller']['network_rate']            = 'Network';
$_LANG['virakcloudreseller']['cores']                   = 'cores';
$_LANG['virakcloudreseller']['gb']                      = 'GB';
$_LANG['virakcloudreseller']['mbps']                    = 'Mbps';
$_LANG['virakcloudreseller']['no_hardware_info']        = 'Hardware specifications not available';

// Actions
$_LANG['virakcloudreseller']['actions']                 = 'Actions';
$_LANG['virakcloudreseller']['button_start']            = 'Start';
$_LANG['virakcloudreseller']['button_stop']             = 'Stop';
$_LANG['virakcloudreseller']['button_reboot']           = 'Reboot';
$_LANG['virakcloudreseller']['button_snapshot']         = 'Create Snapshot';
$_LANG['virakcloudreseller']['button_manage_snapshots'] = 'Manage Snapshots';
$_LANG['virakcloudreseller']['button_refresh']          = 'Refresh';
$_LANG['virakcloudreseller']['button_console']          = 'Console';

// Copy functionality
$_LANG['virakcloudreseller']['copy_username']           = 'Copy Username';
$_LANG['virakcloudreseller']['copy_password']           = 'Copy Password';
$_LANG['virakcloudreseller']['copy_ip']                 = 'Copy IP';
$_LANG['virakcloudreseller']['copy_ipv6']               = 'Copy IPv6';
$_LANG['virakcloudreseller']['copy_mac']                = 'Copy MAC';
$_LANG['virakcloudreseller']['show_hide_password']      = 'Show/Hide Password';

// Snapshot Management
$_LANG['virakcloudreseller']['snapshot_management']     = 'Snapshot Management';
$_LANG['virakcloudreseller']['create_snapshot']         = 'Create New Snapshot';
$_LANG['virakcloudreseller']['snapshot_name']           = 'Snapshot Name';
$_LANG['virakcloudreseller']['snapshot_name_placeholder'] = 'Enter snapshot name (optional)';
$_LANG['virakcloudreseller']['snapshot_name_help']      = 'Leave empty for auto-generated name';
$_LANG['virakcloudreseller']['existing_snapshots']      = 'Existing Snapshots';
$_LANG['virakcloudreseller']['snapshot_status']         = 'Status';
$_LANG['virakcloudreseller']['snapshot_created']        = 'Created';
$_LANG['virakcloudreseller']['snapshot_size']           = 'Size';
$_LANG['virakcloudreseller']['snapshot_actions']        = 'Actions';
$_LANG['virakcloudreseller']['snapshot_revert']         = 'Revert';
$_LANG['virakcloudreseller']['snapshot_delete']         = 'Delete';
$_LANG['virakcloudreseller']['no_snapshots']            = 'No Snapshots Found';
$_LANG['virakcloudreseller']['no_snapshots_message']    = 'Create your first snapshot to get started.';
$_LANG['virakcloudreseller']['back_to_instance']        = 'Back to Instance Details';

// Confirmations
$_LANG['virakcloudreseller']['confirm_start']           = 'Are you sure you want to start this server?';
$_LANG['virakcloudreseller']['confirm_stop']            = 'Are you sure you want to stop this server?';
$_LANG['virakcloudreseller']['confirm_reboot']          = 'Are you sure you want to reboot this server?';
$_LANG['virakcloudreseller']['confirm_snapshot']        = 'Are you sure you want to create a snapshot?';
$_LANG['virakcloudreseller']['confirm_revert']          = 'Are you sure you want to revert to this snapshot? This will restore the instance to this state and may cause data loss.';
$_LANG['virakcloudreseller']['confirm_delete_snapshot'] = 'Are you sure you want to delete this snapshot? This action cannot be undone.';

// Errors
$_LANG['virakcloudreseller']['error']                   = 'Error';
$_LANG['virakcloudreseller']['copy_failed']             = 'Failed to copy to clipboard';