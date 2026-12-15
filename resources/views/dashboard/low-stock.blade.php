<div class="card card-radius-shadow card-outline">
    <div class="card-body">
        <div class="dash-head">
            <h5 class="dash-title">Low Stock <span class="dash-count" id="low_stock_count"></span></h5>
        </div>
        <table class="table table-sm" id="low_stock_table">
            <thead>
                <tr>
                    @can('get-only_gm-master_product')
                    <th>Location</th>
                    @endcan
                    <th>Product</th>
                    <th class="text-right">Quantity</th>
                    <th class="text-right">Min</th>
                    <th>UOM</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
