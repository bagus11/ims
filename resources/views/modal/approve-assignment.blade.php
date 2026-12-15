<div class="modal fade trx-modal" id="approvalTransactionModal" tabindex="-1" aria-labelledby="assignment_transaction_code" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="trx-head">
                    <h5 class="modal-title" id="assignment_transaction_code"></h5>
                    <span id="assignment_status"></span>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="transaction_code">
                <dl class="trx-meta">
                    <div>
                        <dt>Type</dt>
                        <dd id="assignment_type"></dd>
                    </div>
                    <div>
                        <dt>Created</dt>
                        <dd id="assignment_created_at"></dd>
                    </div>
                    <div>
                        <dt>PIC</dt>
                        <dd id="assignment_user_id"></dd>
                    </div>
                    <div>
                        <dt>Source Location</dt>
                        <dd id="assignment_location_id"></dd>
                    </div>
                    <div>
                        <dt>Destination Location</dt>
                        <dd id="assignment_des_location"></dd>
                    </div>
                    <div>
                        <dt>Current Approval</dt>
                        <dd id="assignment_approval_id"></dd>
                    </div>
                    <div>
                        <dt>Attachment</dt>
                        <dd id="assignment_attachment"></dd>
                    </div>
                    <div class="trx-meta-wide">
                        <dt>Remark</dt>
                        <dd class="trx-remark" id="assignment_remark"></dd>
                    </div>
                </dl>

                <div class="trx-section">Items <span id="assignment_item_table_count"></span></div>
                <div class="table-responsive">
                    <table class="table table-sm trx-table" id="assignment_item_table">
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

                <div class="trx-section">Log</div>
                <ol class="trx-steps" id="assignment_log"></ol>

                <div class="trx-section">Approval</div>
                <div class="trx-form-row mt-3">
                    <div>
                        <label for="select_approval">Decision</label>
                        <select name="select_assign_approval" class="form-control form-control-sm" id="select_approval">
                            <option value="">Choose Decision</option>
                            <option value="1">Approve</option>
                            <option value="7">Reject</option>
                        </select>
                        <input type="hidden" id="approval_id">
                        <span class="message_error approval_id_error"></span>
                    </div>
                    <div class="trx-form-row-wide">
                        <label for="approve_comment">Comment</label>
                        <textarea name="approve_comment" class="form-control form-control-sm" id="approve_comment" rows="3"></textarea>
                        <span class="message_error approve_comment_error"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btn_save_approval" type="button" class="btn btn-sm trx-btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
