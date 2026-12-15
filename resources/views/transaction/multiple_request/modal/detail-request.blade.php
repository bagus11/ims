<div class="modal fade trx-modal" id="detailTransacrionModal" tabindex="-1" aria-labelledby="detail_transaction_code" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="trx-head">
                    <h5 class="modal-title" id="detail_transaction_code"></h5>
                    <span id="detail_status"></span>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <dl class="trx-meta">
                    <div>
                        <dt>Type</dt>
                        <dd id="detail_type"></dd>
                    </div>
                    <div>
                        <dt>Created</dt>
                        <dd id="detail_created_at"></dd>
                    </div>
                    <div>
                        <dt>PIC</dt>
                        <dd id="detail_user_id"></dd>
                    </div>
                    <div>
                        <dt>Source Location</dt>
                        <dd id="detail_location_id"></dd>
                    </div>
                    <div>
                        <dt>Destination Location</dt>
                        <dd id="detail_des_location"></dd>
                    </div>
                    <div>
                        <dt>Current Approval</dt>
                        <dd id="detail_approval_id"></dd>
                    </div>
                    <div>
                        <dt>Attachment</dt>
                        <dd id="detail_attachment"></dd>
                    </div>
                    <div class="trx-meta-wide">
                        <dt>Remark</dt>
                        <dd class="trx-remark" id="detail_remark"></dd>
                    </div>
                </dl>

                <div class="trx-section">Items <span id="detail_item_table_count"></span></div>
                <div class="table-responsive">
                    <table class="table table-sm trx-table" id="detail_item_table">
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
                <ol class="trx-steps" id="detail_log"></ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
