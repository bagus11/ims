<div class="card card-radius-shadow card-outline">
    <div class="card-body">
        <div class="dash-head">
            <div>
                <h5 class="dash-title">Top Requested Products</h5>
                <span id="top_product_range" class="text-muted"></span>
            </div>
            <div class="dash-tools">
                <div class="dash-select">
                    <select class="select2" id="top_product_category">
                        <option value="">All Categories</option>
                    </select>
                </div>
                @can('get-only_gm-master_product')
                <div class="dash-select">
                    <select class="select2" id="top_product_location"></select>
                </div>
                @endcan
                <div id="top_product_custom" class="top-product-custom" hidden>
                    <input type="date" id="top_product_from" class="form-control form-control-sm dash-date" value="{{ date('Y-m-d', strtotime('-29 days')) }}">
                    <input type="date" id="top_product_to" class="form-control form-control-sm dash-date" value="{{ date('Y-m-d') }}">
                </div>
                <div class="btn-group btn-group-sm" id="top_product_mode">
                    <button type="button" class="btn btn-outline-secondary" data-mode="weekly">Weekly</button>
                    <button type="button" class="btn btn-outline-secondary active" data-mode="monthly">Monthly</button>
                    <button type="button" class="btn btn-outline-secondary" data-mode="custom">Custom</button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-7">
                <div id="top_product_chart_wrap" style="position: relative; height: 320px;">
                    <canvas id="top_product_chart"></canvas>
                </div>
            </div>
            <div class="col-12 col-md-5">
                <table class="table table-sm mb-0" id="top_product_table">
                    <thead>
                        <tr>
                            <th style="text-align: center; width: 8%">#</th>
                            <th>Product</th>
                            @can('get-only_gm-master_product')
                            <th>Location</th>
                            @endcan
                            <th style="text-align: right">Transactions</th>
                            <th style="text-align: right">Quantity</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
