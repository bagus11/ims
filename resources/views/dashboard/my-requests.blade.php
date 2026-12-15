<div class="card card-radius-shadow card-outline">
    <div class="card-body">
        <div class="dash-head">
            <h5 class="dash-title">My Requests</h5>
            @can('view-multiple_request')
            <div class="dash-tools">
                <a href="multiple_request" class="btn btn-sm btn-info dash-btn">
                    <i class="fa-solid fa-plus"></i> New Request
                </a>
            </div>
            @endcan
        </div>
        <table class="table table-sm" id="my_request_table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Request Code</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
