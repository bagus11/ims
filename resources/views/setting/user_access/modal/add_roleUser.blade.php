<div class="modal fade trx-modal" id="addRoleUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Role User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="selectUser">User</label>
                    <select name="selectUser" id="selectUser" class="select2"></select>
                    <input type="hidden" id="userId">
                    <span class="message_error userId_error"></span>
                </div>
                <div class="form-group mb-0">
                    <label for="selectRole">Role</label>
                    <select name="selectRole" id="selectRole" class="select2"></select>
                    <input type="hidden" id="roleId">
                    <span class="message_error roleId_error"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btnAddRoleUser" type="button" class="btn btn-sm trx-btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
