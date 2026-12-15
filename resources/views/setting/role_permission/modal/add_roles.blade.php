<div class="modal fade trx-modal" id="addRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Role</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <label for="roles_name">Name</label>
                <input type="text" class="form-control form-control-sm" id="roles_name">
                <span class="message_error roles_name_error"></span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btn_save_role" type="button" class="btn btn-sm trx-btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
