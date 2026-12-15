<div class="modal fade trx-modal" id="addPermission" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Permission <span class="ui-modal-role" id="addPermissionRole"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="roleIdPermissionAdd">
                <table class="table table-sm trx-list" id="rolePermissionInactiveTable">
                    <thead>
                        <tr>
                            <th class="ui-check"><input type="checkbox" id="checkAllPermissionInnactiveTable" name="checkAllPermissionInnactiveTable" class="checkAllPermissionInnactiveTable" aria-label="Select all"></th>
                            <th>Permission</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btnAddRolePermission" type="button" class="btn btn-sm trx-btn-primary">Add</button>
            </div>
        </div>
    </div>
</div>
