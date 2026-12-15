<div class="card card-radius-shadow card-outline">
    <div class="card-body">
        <div class="dash-head">
            <h5 class="dash-title">Current Stock</h5>
            @can('get-only_gm-master_product')
            <div class="dash-tools">
                <div class="dash-select">
                    <select name="select_location_filter" class="select2" id="select_location_filter">
                        <option value="">All Locations</option>
                    </select>
                </div>
            </div>
            @endcan
        </div>
        <table class="table table-sm" id="product_table">
            <thead>
                <tr>
                    @can('get-only_gm-master_product')
                    <th>Location</th>
                    @endcan
                    <th>Product</th>
                    <th class="text-right">Quantity</th>
                    <th>UOM</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
