<div class="card card-radius-shadow card-outline">
    <div class="card-body">
        <div class="dash-head">
            <h5 class="dash-title">Stock Move</h5>
            <div class="dash-tools">
                <input type="date" id="from" class="form-control form-control-sm dash-date" value="{{ date('Y-m-d', strtotime('-1 month')) }}">
                <input type="date" id="to" class="form-control form-control-sm dash-date" value="{{ date('Y-m-d') }}">
            </div>
        </div>
        <table class="table table-sm" id="stock_move_table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Request Code</th>
                    <th>Item Name</th>
                    <th class="text-right">Quantity</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
