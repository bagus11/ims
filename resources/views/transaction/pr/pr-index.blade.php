@extends('layouts.admin')
@section('title', 'Purchase Request')
@section('content')
<div class="pl-2 pr-2">
    <div class="row">
            <div class="col-md-12">
                <div class="card card-radius">
                    <div class="card-header bg-core">
                        Purchase Request
                    </div>
                    <div class="card-body">
                        <div class="trx-toolbar">
                            <div class="trx-toolbar-actions">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="btn_refresh">
                                    <i class="fas fa-refresh"></i> Refresh
                                </button>
                                <button type="button" class="btn btn-sm trx-btn-primary" id="btn_add_pr">
                                    <i class="fas fa-plus"></i> New Request
                                </button>
                            </div>
                        </div>
                        <table class="table table-sm table-hover nowrap trx-list" id="pr_table">
                            <thead>
                                <tr>
                                    <th>Created</th>
                                    <th>Request Code</th>
                                    <th>Location</th>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
    </div>
</div>
@include('transaction.pr.modal.add-pr')
{{-- pop up detail dan finalize sama dengan Multiple Request --}}
@include('transaction.multiple_request.modal.detail-request')
@include('transaction.multiple_request.modal.update-request')
@endsection
@push('custom-js')
@include('transaction.pr.pr-js')
@endpush
