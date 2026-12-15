<div class="modal fade trx-modal" id="editRoleUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Role User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="selectUserEdit">User</label>
                    <select name="selectUserEdit" id="selectUserEdit" class="select2" disabled></select>
                    <input type="hidden" id="userIdEdit">
                    <span class="message_error userIdEdit_error"></span>
                </div>
                <div class="form-group mb-0">
                    <label for="selectRoleEdit">Role</label>
                    <select name="selectRoleEdit" id="selectRoleEdit" class="select2"></select>
                    <input type="hidden" id="roleIdEdit">
                    <span class="message_error roleIdEdit_error"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btnUpdateRoleUser" type="button" class="btn btn-sm trx-btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
