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
@once
<style>
    .trx-modal .modal-header { align-items: center; padding: 14px 20px; }
    .trx-modal .modal-title { font-size: 14px; font-weight: bold; }
    .trx-modal .modal-body { padding: 16px 20px; font-size: 11px; }
    .trx-modal .modal-footer { padding: 10px 20px; }
    .trx-modal .modal-footer .btn { font-size: 10px; }
    .trx-head { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }

    .trx-tag {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 3px;
        font-size: 9px;
        font-weight: 500;
        white-space: nowrap;
        background: #e9ecef;
        color: #495057;
    }
    .trx-tag-progress { background: #e1ebf0; color: #34505d; }
    .trx-tag-revision { background: #fff3cd; color: #856404; }
    .trx-tag-done { background: #d4edda; color: #155724; }
    .trx-tag-reject { background: #f8d7da; color: #721c24; }

    .btn.trx-btn-primary { background: #6B92A4; border-color: #6B92A4; color: #fff; }
    .btn.trx-btn-primary:hover, .btn.trx-btn-primary:focus { background: #587d8e; border-color: #587d8e; color: #fff; }

    .trx-meta {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px 20px;
        margin: 0 0 4px;
    }
    .trx-meta dt { margin-bottom: 1px; font-size: 9px; font-weight: 600; color: #6c757d; }
    .trx-meta dd { margin: 0; font-size: 11px; overflow-wrap: anywhere; }
    .trx-meta dd a { color: #34505d; text-decoration: underline; }
    .trx-meta-wide { grid-column: 1 / -1; }
    .trx-remark { white-space: pre-line; }

    .trx-section {
        margin-top: 18px;
        padding-bottom: 6px;
        font-size: 11px;
        font-weight: 600;
        border-bottom: 2px solid #6B92A4;
    }
    .trx-section span { margin-left: 6px; font-weight: normal; color: #6c757d; }

    .table.trx-table { margin-bottom: 0; }
    .table.trx-table thead th, .table.trx-table td { padding: 6px 8px !important; text-align: left; }
    .table.trx-table thead th.text-right, .table.trx-table td.text-right { text-align: right; }
    .table.trx-table thead th {
        border-top: none;
        border-bottom: 1px solid #dee2e6;
        font-size: 9px;
        font-weight: 600;
        color: #6c757d;
        white-space: nowrap;
    }
    .table.trx-table td { font-size: 10px; vertical-align: middle; }
    .trx-table .trx-num { width: 36px; color: #6c757d; }
    .trx-table .trx-empty { padding: 14px 0; text-align: center; color: #6c757d; }

    .trx-steps {
        display: flex;
        margin: 0;
        padding: 16px 0 6px 3px;
        list-style: none;
        overflow-x: auto;
    }
    .trx-step {
        position: relative;
        flex: 1 0 150px;
        padding: 22px 14px 0 0;
        font-size: 10px;
    }
    .trx-step::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        width: 12px;
        height: 12px;
        border: 2px solid #6B92A4;
        border-radius: 50%;
        background: #6B92A4;
    }
    .trx-step::after {
        content: '';
        position: absolute;
        top: 5px;
        left: 12px;
        right: 0;
        height: 2px;
        background: #6B92A4;
    }
    .trx-step:last-child::after { display: none; }
    .trx-step.to-pending::after { background: #d5dde1; }
    .trx-step.is-current::before { box-shadow: 0 0 0 3px rgba(107, 146, 164, .3); }
    .trx-step.is-reject::before { border-color: #c0392b; background: #c0392b; }
    .trx-step.is-reject.is-current::before { box-shadow: 0 0 0 3px rgba(192, 57, 43, .25); }
    .trx-step.is-pending::before { border-color: #b3c2c9; background: #fff; }
    .trx-step.is-pending { color: #6c757d; }
    .trx-step-status { font-size: 11px; font-weight: 600; }
    .trx-step-status span { margin-left: 4px; font-size: 9px; font-weight: normal; color: #6c757d; }
    .trx-step.is-reject .trx-step-status, .trx-step.is-reject .trx-step-status span { color: #a3261c; }
    .trx-step-pic { margin-top: 2px; }
    .trx-step-time { color: #6c757d; font-size: 9px; }
    .trx-step-note {
        display: -webkit-box;
        margin-top: 4px;
        overflow: hidden;
        color: #495057;
        font-size: 9px;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .trx-form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 20px; }
    .trx-form-row-wide { grid-column: 1 / -1; }
    .trx-modal label { display: block; margin-bottom: 2px; font-size: 9px; font-weight: 600; color: #6c757d; }
    .trx-modal .form-control { font-size: 11px; }
    .trx-modal .message_error { display: block; font-size: 9px; color: #c0392b; }

    @media (max-width: 767.98px) {
        .trx-meta { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .trx-form-row { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 575.98px) {
        .trx-steps { flex-direction: column; overflow: visible; }
        .trx-step { flex: none; padding: 0 0 16px 24px; }
        .trx-step:last-child { padding-bottom: 0; }
        .trx-step::after { top: 12px; bottom: 0; left: 5px; right: auto; width: 2px; height: auto; }
    }
</style>
@endonce
