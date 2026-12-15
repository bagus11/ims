<div class="modal fade trx-modal" id="updatePassModal" tabindex="-1" aria-labelledby="updatePassModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updatePassModalLabel">Change Password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" class="form-control form-control-sm" id="current_password" autocomplete="current-password">
                    <span class="message_error current_password_error"></span>
                </div>
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" class="form-control form-control-sm" id="new_password" autocomplete="new-password">
                    <span class="message_error new_password_error"></span>
                </div>
                <div class="form-group mb-0">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" class="form-control form-control-sm" id="confirm_password" autocomplete="new-password">
                    <span class="message_error confirm_password_error"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="save_change_password" type="button" class="btn btn-sm trx-btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
