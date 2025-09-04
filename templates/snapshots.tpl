{* Snapshot Management Template *}
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h3>Snapshot Management</h3>
            
            {* Success/Error Messages *}
            {if $success}
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {$success}
                </div>
            {/if}
            
            {if $error}
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> {$error}
                </div>
            {/if}
            
            {* Create Snapshot Form *}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Create New Snapshot</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{$modulelink|default:''}">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="snapshot_name">Snapshot Name</label>
                                    <input type="text" class="form-control" id="snapshot_name" name="snapshot_name" 
                                           placeholder="Enter snapshot name (optional)" 
                                           value="snapshot-{date('YmdHis')}">
                                    <small class="form-text text-muted">Leave empty for auto-generated name</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" name="create_snapshot" class="btn btn-primary btn-block" 
                                            onclick="return confirm('Are you sure you want to create a snapshot? This may take a few minutes.')">
                                        <i class="fas fa-camera"></i> Create Snapshot
                                    </button>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="instanceId" value="{$instanceId|escape}">
                    </form>
                </div>
            </div>
            
            {* Existing Snapshots *}
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Existing Snapshots</h5>
                </div>
                <div class="card-body">
                    {if $snapshots && count($snapshots) > 0}
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Size</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {foreach from=$snapshots item=snapshot}
                                        <tr>
                                            <td>
                                                <strong>{$snapshot.name|default:'Unnamed'}</strong>
                                                <br>
                                                <small class="text-muted">ID: {$snapshot.id|truncate:20}</small>
                                            </td>
                                            <td>
                                                {if $snapshot.status == 'CREATING'}
                                                    <span class="badge badge-warning">
                                                        <i class="fas fa-spinner fa-spin"></i> Creating
                                                    </span>
                                                {elseif $snapshot.status == 'READY'}
                                                    <span class="badge badge-success">
                                                        <i class="fas fa-check"></i> Ready
                                                    </span>
                                                {elseif $snapshot.status == 'ERROR'}
                                                    <span class="badge badge-danger">
                                                        <i class="fas fa-times"></i> Error
                                                    </span>
                                                {else}
                                                    <span class="badge badge-secondary">
                                                        <i class="fas fa-question"></i> {$snapshot.status}
                                                    </span>
                                                {/if}
                                            </td>
                                            <td>
                                                {if $snapshot.created_at}
                                                    {$snapshot.created_at|date_format:"%Y-%m-%d %H:%M:%S"}
                                                {else}
                                                    Unknown
                                                {/if}
                                            </td>
                                            <td>
                                                {if $snapshot.size}
                                                    {$snapshot.size|number_format} MB
                                                {else}
                                                    -
                                                {/if}
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    {if $snapshot.status == 'READY'}
                                                        <form method="post" action="{$modulelink|default:''}" style="display: inline;">
                                                            <input type="hidden" name="snapshot_id" value="{$snapshot.id}">
                                                            <input type="hidden" name="instanceId" value="{$instanceId|escape}">
                                                            <button type="submit" name="revert_snapshot" class="btn btn-sm btn-warning" 
                                                                    onclick="return confirm('Are you sure you want to revert to this snapshot? This will restore the instance to this state and may cause data loss.')">
                                                                <i class="fas fa-undo"></i> Revert
                                                            </button>
                                                        </form>
                                                    {/if}
                                                    
                                                    <form method="post" action="{$modulelink|default:''}" style="display: inline;">
                                                        <input type="hidden" name="snapshot_id" value="{$snapshot.id}">
                                                        <input type="hidden" name="instanceId" value="{$instanceId|escape}">
                                                        <button type="submit" name="delete_snapshot" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Are you sure you want to delete this snapshot? This action cannot be undone.')">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    {/foreach}
                                </tbody>
                            </table>
                        </div>
                    {else}
                        <div class="text-center py-4">
                            <i class="fas fa-camera fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Snapshots Found</h5>
                            <p class="text-muted">Create your first snapshot to get started.</p>
                        </div>
                    {/if}
                </div>
            </div>
            
            {* Back to Instance Details *}
            <div class="mt-4">
                <a href="{$modulelink|default:''}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Instance Details
                </a>
            </div>
        </div>
    </div>
</div>

{* JavaScript for better UX *}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh page every 30 seconds if there are creating snapshots
    {if $snapshots}
        {foreach from=$snapshots item=snapshot}
            {if $snapshot.status == 'CREATING'}
                setTimeout(function() {
                    location.reload();
                }, 30000);
                break;
            {/if}
        {/foreach}
    {/if}
});
</script>
