<div class="modal fade trx-modal" id="updateProgressModal" tabindex="-1" aria-labelledby="update_transaction_code" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="trx-head">
                    <h5 class="modal-title" id="update_transaction_code"></h5>
                    <span id="update_status"></span>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="update_transaction_id">
                <dl class="trx-meta">
                    <div>
                        <dt>Type</dt>
                        <dd id="update_type"></dd>
                    </div>
                    <div>
                        <dt>Created</dt>
                        <dd id="update_created_at"></dd>
                    </div>
                    <div>
                        <dt>PIC</dt>
                        <dd id="update_user_id"></dd>
                    </div>
                    <div>
                        <dt>Source Location</dt>
                        <dd id="update_location_id"></dd>
                    </div>
                    <div>
                        <dt>Destination Location</dt>
                        <dd id="update_des_location"></dd>
                    </div>
                    <div>
                        <dt>Current Approval</dt>
                        <dd id="update_approval_id"></dd>
                    </div>
                    <div>
                        <dt>Attachment</dt>
                        <dd id="update_attachment"></dd>
                    </div>
                    <div class="trx-meta-wide">
                        <dt>Remark</dt>
                        <dd class="trx-remark" id="update_remark"></dd>
                    </div>
                </dl>

                <div class="trx-section">Items <span id="update_item_table_count"></span></div>
                <div class="table-responsive">
                    <table class="table table-sm trx-table" id="update_item_table">
                        <thead>
                            <tr>
                                <th class="trx-num">No</th>
                                <th>Item</th>
                                <th class="text-right">Current</th>
                                <th class="text-right">Request</th>
                                <th class="text-right">Result</th>
                                <th>UOM</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="trx-section">Finalize</div>
                <div class="trx-form-row mt-3">
                    <div>
                        <label for="select_update_approval_id">Decision</label>
                        <select name="select_update_approval_id" class="form-control form-control-sm" id="select_update_approval_id">
                            <option value="">Choose Decision</option>
                            <option value="6">Done</option>
                            <option value="7">Reject</option>
                        </select>
                        <input type="hidden" id="update_approvalId">
                        <span class="message_error update_approvalId_error"></span>
                    </div>
                    <div class="trx-form-row-wide">
                        <label for="update_comment">Remark</label>
                        <textarea name="update_comment" class="form-control form-control-sm" id="update_comment" rows="3"></textarea>
                        <span class="message_error update_comment_error"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm trx-btn-primary" id="btn_update_progress">Save</button>
            </div>
        </div>
    </div>
</div>
