<div class="modal fade trx-modal" id="addPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Permission</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="option">Option</label>
                    <select name="option" class="select2" id="option">
                        <option value="view">View</option>
                        <option value="get-dashboard_admin">Dashboard Admin</option>
                        <option value="get-only_user">Only User</option>
                        <option value="get-only_staff">Only Staff</option>
                        <option value="get-only_admin">Only Admin</option>
                        <option value="get-only_gm">Only GM</option>
                        <option value="create">Create</option>
                        <option value="update">Update</option>
                        <option value="delete">Delete</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="menus_name">Menu</label>
                    <select name="menus_name" class="menus_name select2" id="menus_name"></select>
                </div>
                <div class="form-group mb-0">
                    <label for="permission_name">Permission</label>
                    <input type="text" class="form-control form-control-sm" id="permission_name" readonly>
                    <span class="message_error permission_name_error"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btn_save_permission" type="button" class="btn btn-sm trx-btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
