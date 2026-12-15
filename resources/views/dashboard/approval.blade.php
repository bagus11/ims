<div class="card card-radius-shadow card-outline" id="approval_card" {{ !empty($hideWhenEmpty) ? 'hidden' : '' }}>
    <div class="card-body">
        <div class="dash-head">
            <h5 class="dash-title">Waiting for My Approval <span class="dash-count" id="approval_count"></span></h5>
        </div>
        <table class="table table-sm" id="assignment_table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Request Code</th>
                    <th>Requester</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
