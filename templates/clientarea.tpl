{*
  Simple, Clean Client Area Template for Virak Cloud Reseller Module
  Organized: Status -> Access -> Network
*}

{if $error}
<div class="alert alert-danger">
    <strong>Error:</strong> {$error}
</div>
{/if}

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2>Server Information</h2>
            <p class="text-muted">Manage your cloud server instance</p>
            
            <hr>
            
            {* Instance Status - FIRST *}
            <h4>Instance Status</h4>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th width="200">Property</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>
                                <span class="badge badge-{if $status == 'UP' || $status == 'RUNNING'}success{elseif $status == 'DOWN' || $status == 'STOPPED'}danger{else}warning{/if} badge-lg">
                                    {if $status == 'UP' || $status == 'RUNNING'}
                                        <i class="fas fa-play-circle"></i> Running
                                    {elseif $status == 'DOWN' || $status == 'STOPPED'}
                                        <i class="fas fa-stop-circle"></i> Stopped
                                    {else}
                                        <i class="fas fa-question-circle"></i> {$status|default:'Unknown'}
                                    {/if}
                                </span>
                            </td>
    </tr>
    <tr>
                            <td><strong>Name</strong></td>
                            <td>{$instanceDetails.name|default:'My Server'}</td>
    </tr>
                        <tr>
                            <td><strong>Operating System</strong></td>
                            <td>
                                {if $instanceDetails.vm_image}
                                    {$instanceDetails.vm_image.name|default:$vmImage}
                                    {if $instanceDetails.vm_image.os_name && $instanceDetails.vm_image.os_version}
                                        <br><small class="text-muted">{$instanceDetails.vm_image.os_name} {$instanceDetails.vm_image.os_version}</small>
                                    {/if}
                                {else}
                                    Cloud Server
    {/if}
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Location</strong></td>
                            <td>
                                {if $instanceDetails.zone}
                                    <i class="fas fa-map-marker-alt text-primary"></i> {$instanceDetails.zone.name}
                                    {if $instanceDetails.zone.location}
                                        <br><small class="text-muted">{$instanceDetails.zone.location}</small>
                                    {/if}
        {else}
                                    <i class="fas fa-globe text-muted"></i> Cloud Datacenter
        {/if}
      </td>
    </tr>
    <tr>
                            <td><strong>Plan</strong></td>
                            <td>
                                {if $instanceDetails.service_offering}
                                    {$instanceDetails.service_offering.name}
                                {else}
                                    Cloud Plan
                                {/if}
                            </td>
    </tr>
                        {if $instanceDetails.created_at}
                        <tr>
                            <td><strong>Created</strong></td>
                            <td>
                                <i class="fas fa-calendar-alt text-primary"></i> {$instanceDetails.created_at|date_format:"%Y-%m-%d %H:%M:%S"}
                            </td>
    </tr>
    {/if}
                    </tbody>
                </table>
            </div>
            
            <hr>
            
            {* Access Information - SECOND *}
            <h4>Access Information</h4>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th width="200">Property</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        {if $username}
                        <tr>
                            <td><strong>Username</strong></td>
                            <td>
                                <code class="text-primary">{$username}</code>
                                <button class="btn btn-sm btn-outline-secondary ml-2" onclick="copyToClipboard('{$username}')" title="Copy Username">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </td>
    </tr>
    {/if}
                        {if $password}
                        <tr>
                            <td><strong>Password</strong></td>
                            <td>
                                <code class="text-warning" id="password-display">••••••••••</code>
                                <button class="btn btn-sm btn-outline-secondary ml-2" onclick="togglePassword()" title="Show/Hide Password">
                                    <i class="fas fa-eye" id="password-icon"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-secondary ml-1" onclick="copyToClipboard('{$password}')" title="Copy Password">
                                    <i class="fas fa-copy"></i>
                                </button>
      </td>
    </tr>
                        {/if}
                        {if !$username && !$password}
    <tr>
                            <td colspan="2" class="text-muted text-center">No access information available</td>
    </tr>
    {/if}
                    </tbody>
                </table>
            </div>
            
            <hr>
            
            {* Network Information - THIRD *}
            <h4>Network Information</h4>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th width="200">Property</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        {if $networkInfo && count($networkInfo) > 0}
                            {foreach from=$networkInfo item=network}
                                <tr>
                                    <td><strong>Network</strong></td>
                                    <td>
                                        {$network.network_name|default:'Public Network'}
                                        {if $network.is_default}
                                            <span class="badge badge-success ml-2">Default</span>
        {/if}
      </td>
    </tr>
                                {if $network.ipaddress}
                                <tr>
                                    <td><strong>IPv4 Address</strong></td>
                                    <td>
                                        <code class="text-success">{$network.ipaddress}</code>
                                        <button class="btn btn-sm btn-outline-secondary ml-2" onclick="copyToClipboard('{$network.ipaddress}')" title="Copy IP">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </td>
    </tr>
    {/if}
                                {if $network.ipaddress_v6}
                                <tr>
                                    <td><strong>IPv6 Address</strong></td>
                                    <td>
                                        <code class="text-info">{$network.ipaddress_v6}</code>
                                        <button class="btn btn-sm btn-outline-secondary ml-2" onclick="copyToClipboard('{$network.ipaddress_v6}')" title="Copy IPv6">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </td>
    </tr>
    {/if}
                                {if $network.macaddress}
                                <tr>
                                    <td><strong>MAC Address</strong></td>
                                    <td>
                                        <code class="text-secondary">{$network.macaddress}</code>
                                        <button class="btn btn-sm btn-outline-secondary ml-2" onclick="copyToClipboard('{$network.macaddress}')" title="Copy MAC">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </td>
    </tr>
    {/if}
                                {if !$network@last}
    <tr>
                                    <td colspan="2"><hr class="my-2"></td>
    </tr>
    {/if}
                            {/foreach}
                        {else}
    <tr>
                                <td colspan="2" class="text-muted text-center">No network information available</tr>
    </tr>
    {/if}
                    </tbody>
  </table>
            </div>
            
            <hr>
            
            {* Hardware Specifications *}
            <h4>Hardware Specifications</h4>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th width="200">Property</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        {if $instanceDetails.service_offering && $instanceDetails.service_offering.hardware}
                        <tr>
                            <td><strong>CPU</strong></td>
                            <td>
                                <i class="fas fa-microchip text-primary"></i> 
                                {$instanceDetails.service_offering.hardware.cpu_core} cores @ {$instanceDetails.service_offering.hardware.cpu_speed_MHz} MHz
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Memory</strong></td>
                            <td>
                                <i class="fas fa-memory text-success"></i> 
                                {math equation="x/1024" x=$instanceDetails.service_offering.hardware.memory_mb format="%.1f"} GB
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Disk</strong></td>
                            <td>
                                <i class="fas fa-hdd text-warning"></i> 
                                {$instanceDetails.service_offering.hardware.root_disk_size_gB} GB
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Network</strong></td>
                            <td>
                                <i class="fas fa-tachometer-alt text-info"></i> 
                                {$instanceDetails.service_offering.hardware.network_rate} Mbps
                            </td>
                        </tr>
                        {else}
                        <tr>
                            <td colspan="2" class="text-muted text-center">Hardware specifications not available</td>
                        </tr>
                        {/if}
                    </tbody>
                </table>
            </div>
            
            <hr>
            
            {* Actions *}
            <h4>Actions</h4>
            <form method="post" action="{$modulelink|default:''}" id="actionForm">
                <div class="btn-group" role="group">
                    {* Show buttons based on instance status *}
                    {if $status == 'UP' || $status == 'RUNNING'}
                        {* Instance is running - show Stop and Reboot *}
                        {if $features.stop}
                            <button type="submit" name="stop" class="btn btn-warning" onclick="return confirmAction('stop')">
                                <i class="fas fa-stop"></i> Stop
                            </button>
                        {/if}
                        {if $features.reboot}
                            <button type="submit" name="reboot" class="btn btn-info" onclick="return confirmAction('reboot')">
                                <i class="fas fa-redo"></i> Reboot
                            </button>
                        {/if}
                        {if $features.snapshot}
                            <button type="submit" name="snapshot" class="btn btn-primary" onclick="return confirmAction('snapshot')">
                                <i class="fas fa-camera"></i> Create Snapshot
                            </button>
                            <a href="{$modulelink|default:''}&list_snapshots=1" class="btn btn-outline-primary">
                                <i class="fas fa-list"></i> Manage Snapshots
                            </a>
                        {/if}
                    {elseif $status == 'DOWN' || $status == 'STOPPED'}
                        {* Instance is stopped - show Start *}
                        {if $features.start}
                            <button type="submit" name="start" class="btn btn-success" onclick="return confirmAction('start')">
                                <i class="fas fa-play"></i> Start
                            </button>
                        {/if}
                        {if $features.snapshot}
                            <a href="{$modulelink|default:''}&list_snapshots=1" class="btn btn-outline-primary">
                                <i class="fas fa-list"></i> Manage Snapshots
                            </a>
                        {/if}
                    {else}
                        {* Unknown status - show all buttons as fallback *}
        {if $features.start}
                            <button type="submit" name="start" class="btn btn-success" onclick="return confirmAction('start')">
                                <i class="fas fa-play"></i> Start
                            </button>
        {/if}
        {if $features.stop}
                            <button type="submit" name="stop" class="btn btn-warning" onclick="return confirmAction('stop')">
                                <i class="fas fa-stop"></i> Stop
                            </button>
        {/if}
        {if $features.reboot}
                            <button type="submit" name="reboot" class="btn btn-info" onclick="return confirmAction('reboot')">
                                <i class="fas fa-redo"></i> Reboot
                            </button>
        {/if}
        {if $features.snapshot}
                            <button type="submit" name="snapshot" class="btn btn-primary" onclick="return confirmAction('snapshot')">
                                <i class="fas fa-camera"></i> Create Snapshot
                            </button>
                            <a href="{$modulelink|default:''}&list_snapshots=1" class="btn btn-outline-primary">
                                <i class="fas fa-list"></i> Manage Snapshots
                            </a>
                        {/if}
        {/if}
                    <button type="submit" name="refresh" class="btn btn-outline-primary">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
      </div>
      <input type="hidden" name="instanceId" value="{$instanceId|escape}">
    </form>
        </div>
    </div>
</div>

<style>
.badge-lg {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.table td {
    vertical-align: middle;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,.02);
}

.table-responsive {
    border-radius: 0.375rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.thead-light th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
}

/* Hide hostname and nameserver information from WHMCS default display */
.row:has(td:contains("Hostname")),
.row:has(td:contains("Nameserver")),
.row:has(td:contains("vaheeD123.1111.com")),
.row:has(td:contains("ns1.1111.com")),
.row:has(td:contains("ns2.1111.com")),
tr:has(td:contains("Hostname")),
tr:has(td:contains("Nameserver")),
tr:has(td:contains("vaheeD123.1111.com")),
tr:has(td:contains("ns1.1111.com")),
tr:has(td:contains("ns2.1111.com")) {
    display: none !important;
}

/* Alternative approach - hide specific text content */
td:contains("vaheeD123.1111.com"),
td:contains("ns1.1111.com"),
td:contains("ns2.1111.com") {
    display: none !important;
}

/* Hide parent rows containing hostname/nameserver info */
tr:has(td:contains("Hostname")),
tr:has(td:contains("Nameserver")) {
    display: none !important;
}
</style>

<script>
// Hide hostname and nameserver information
document.addEventListener('DOMContentLoaded', function() {
    // Function to hide elements containing specific text
    function hideElementsWithText() {
        const elementsToHide = [
            'vaheeD123.1111.com',
            'ns1.1111.com', 
            'ns2.1111.com',
            'Hostname',
            'Nameserver'
        ];
        
        elementsToHide.forEach(text => {
            // Find all elements containing the text
            const walker = document.createTreeWalker(
                document.body,
                NodeFilter.SHOW_TEXT,
                null,
                false
            );
            
            let node;
            while (node = walker.nextNode()) {
                if (node.textContent.includes(text)) {
                    // Hide the parent row or table cell
                    let parent = node.parentElement;
                    while (parent && parent !== document.body) {
                        if (parent.tagName === 'TR' || parent.tagName === 'TD') {
                            parent.style.display = 'none';
                            break;
                        }
                        parent = parent.parentElement;
                    }
                }
            }
        });
    }
    
    // Run immediately and after a short delay to catch dynamically loaded content
    hideElementsWithText();
    setTimeout(hideElementsWithText, 100);
    setTimeout(hideElementsWithText, 500);
});

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        const btn = event.target.closest('button');
        const originalIcon = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        setTimeout(() => {
            btn.innerHTML = originalIcon;
        }, 1500);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        
        const btn = event.target.closest('button');
        const originalIcon = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        setTimeout(() => {
            btn.innerHTML = originalIcon;
        }, 1500);
    });
}

function togglePassword() {
    const passwordDisplay = document.getElementById('password-display');
    const passwordIcon = document.getElementById('password-icon');
    const actualPassword = '{$password}';
    
    if (passwordDisplay.textContent === '••••••••••') {
        passwordDisplay.textContent = actualPassword;
        passwordIcon.className = 'fas fa-eye-slash';
    } else {
        passwordDisplay.textContent = '••••••••••';
        passwordIcon.className = 'fas fa-eye';
    }
}

function confirmAction(action) {
    const messages = {
        'start': 'Are you sure you want to start this server?',
        'stop': 'Are you sure you want to stop this server?',
        'reboot': 'Are you sure you want to reboot this server?',
        'snapshot': 'Are you sure you want to create a snapshot?'
    };
    
    return confirm(messages[action] || 'Are you sure you want to perform this action?');
}
</script>