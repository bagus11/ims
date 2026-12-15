<div class="modal fade trx-modal" id="deletePermission" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Remove Permission <span class="ui-modal-role" id="deletePermissionRole"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="roleIdPermissionDelete">
                <table class="table table-sm trx-list" id="rolePermissionActiveTable">
                    <thead>
                        <tr>
                            <th class="ui-check"><input type="checkbox" id="checkAllPermissionActiveTable" name="checkAllPermissionActiveTable" class="checkAllPermissionActiveTable" aria-label="Select all"></th>
                            <th>Permission</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btnDeleteRolePermission" type="button" class="btn btn-sm btn-danger">Remove</button>
            </div>
        </div>
    </div>
</div>
