<div class="modal fade trx-modal" id="addRequestModal" role="dialog" aria-labelledby="addRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRequestModalLabel">New Request</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="trx-form-row">
                    <div>
                        <label for="select_transaction_type">Transaction Type</label>
                        <select name="select_transaction_type" class="select2" id="select_transaction_type">
                            <option value="">Choose Request Type</option>
                            <option value="1">Request</option>
                            <option value="2">Return</option>
                            @can('get-only_staff-item_request')
                                <option value="3">Disposal</option>
                            @endcan
                        </select>
                        <input type="hidden" id="transaction_id">
                        <span class="message_error transaction_id_error"></span>
                    </div>
                    <div>
                        <label for="select_location">Source Location</label>
                        <select name="select_location" class="select2" id="select_location"></select>
                        <input type="hidden" id="location_id">
                        <span class="message_error location_id_error"></span>
                    </div>
                    <div class="trx-form-row-wide trx-remark-editor">
                        <label for="comment">Remark</label>
                        <textarea name="comment" class="summernote" id="comment" cols="30" rows="4"></textarea>
                        <span class="message_error comment_error"></span>
                    </div>
                </div>

                <div class="trx-section">Items <span id="itemListCount">0</span></div>
                <div class="trx-item-entry">
                    <div class="trx-item-select">
                        <label for="select_category">Category</label>
                        <select name="select_category" class="select2" id="select_category"></select>
                        <input type="hidden" id="category_id">
                        <span class="message_error category_id_error"></span>
                    </div>
                    <div class="trx-item-select">
                        <label for="select_product">Product</label>
                        <select name="select_product" class="select2" id="select_product">
                            <option value="">Choose Category First</option>
                        </select>
                        <input type="hidden" id="itemArrayId">
                        <input type="hidden" id="product_id">
                        <span class="message_error product_id_error"></span>
                    </div>
                    <div class="trx-item-qty">
                        <label for="quantity_product">Stock <span class="label_uom"></span></label>
                        <input type="text" class="form-control form-control-sm" id="quantity_product" disabled>
                    </div>
                    <div class="trx-item-qty">
                        <label for="quantity_request">Quantity <span class="label_uom"></span></label>
                        <input type="number" min="1" step="1" class="form-control form-control-sm" id="quantity_request" name="quantity_request">
                        <span class="message_error quantity_request_error"></span>
                    </div>
                    <div class="trx-item-add">
                        <button type="button" class="btn btn-sm trx-btn-primary" id="btn_add_array_item">
                            <i class="fas fa-plus"></i> Add
                        </button>
                        <button type="button" class="btn btn-sm trx-btn-primary" id="btn_edit_array_item" hidden>
                            <i class="fas fa-check"></i> Update
                        </button>
                    </div>
                </div>

                <div class="table-responsive" id="itemListContainer">
                    <table class="table table-sm trx-table" id="itemListTable">
                        <thead>
                            <tr>
                                <th class="trx-num">No</th>
                                <th>Item</th>
                                <th class="text-right">Stock</th>
                                <th class="text-right">Request</th>
                                <th>UOM</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="btn_save_transaction" type="button" class="btn btn-sm trx-btn-primary">Submit</button>
            </div>
        </div>
    </div>
</div>
<style>
    .trx-remark-editor .note-editor { margin-bottom: 0; }
    .trx-remark-editor .note-editable { height: 110px !important; font-size: 11px; }
    .trx-item-entry {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1.6fr) 90px 90px auto;
        align-items: start;
        gap: 10px;
        margin: 12px 0 14px;
    }
    .trx-item-entry .form-control { height: 35px; }
    .trx-item-add { padding-top: 16px; }
    .trx-item-add .btn { height: 35px; font-size: 10px; white-space: nowrap; }
    .trx-table .btn-link { padding: 0 4px; font-size: 10px; color: #34505d; }
    .trx-table .btn-link.deleteListItem { color: #c0392b; }
    @media (max-width: 767.98px) {
        .trx-item-entry { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .trx-item-select { grid-column: 1 / -1; }
        .trx-item-add { grid-column: 1 / -1; padding-top: 0; }
    }
</style>
