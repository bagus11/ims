@extends('layouts.admin')
@section('title', 'Multiple Request')
@section('content')
<div class="pl-2 pr-2">
    <div class="row">
            <div class="col-md-12">
                <div class="card card-radius">
                    <div class="card-header bg-core">
                        Multiple Request
                    </div>
                    <div class="card-body">
                        <div class="trx-toolbar">
                            <div class="trx-field">
                                <label for="from">From</label>
                                <input type="date" id="from" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('-1 month')) }}">
                            </div>
                            <div class="trx-field">
                                <label for="to">To</label>
                                <input type="date" id="to" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="trx-field trx-field-select">
                                <label for="location_filter">Office</label>
                                <select name="location_filter" id="location_filter" class="select2">
                                    <option value="">All Offices</option>
                                </select>
                            </div>
                            <div class="trx-field trx-field-select">
                                <label for="reqFilter">PIC</label>
                                <select class="select2" id="reqFilter">
                                    <option value="">All PIC</option>
                                </select>
                            </div>
                            <div class="trx-toolbar-actions">
                                <button type="button" class="btn btn-sm btn-info" id="btn_filter">
                                    <i class="fa-solid fa-filter"></i> Filter
                                </button>
                                <button type="button" class="btn btn-sm trx-btn-primary" id="btn_add_request">
                                    <i class="fas fa-plus"></i> New Request
                                </button>
                            </div>
                        </div>
                        <table class="table table-sm table-hover nowrap trx-list" id="request_table">
                            <thead>
                                <tr>
                                    <th>Created</th>
                                    <th>Request Code</th>
                                    <th>Type</th>
                                    <th>PIC</th>
                                    <th>Location</th>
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
@endsection
@include('transaction.multiple_request.modal.add-request')
@include('transaction.multiple_request.modal.detail-request')
@include('transaction.multiple_request.modal.update-request')
@push('custom-js')
@include('transaction.multiple_request.multiple_request-js')
@endpush
