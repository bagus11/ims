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
<style>
    .trx-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 10px;
        margin-bottom: 16px;
    }
    .trx-field label {
        display: block;
        margin-bottom: 2px;
        font-size: 9px;
        font-weight: 600;
        color: #6c757d;
    }
    .trx-field input { width: 140px; font-size: 10px; height: 35px; }
    .trx-field-select { width: 190px; }
    .trx-toolbar-actions { display: flex; gap: 6px; margin-left: auto; }
    .trx-toolbar-actions .btn { font-size: 10px; height: 35px; }
    .table.trx-list thead th {
        font-size: 9px;
        vertical-align: middle;
        border-bottom-width: 1px;
        background-color: #f8f9fa;
    }
    .table.trx-list td { font-size: 9px; vertical-align: middle; }
    .trx-list .btn { padding: 2px 10px; font-size: 9px; }
    @media (max-width: 767.98px) {
        .trx-field, .trx-field-select, .trx-field input { width: 100%; }
        .trx-toolbar-actions { margin-left: 0; }
    }
</style>
@include('transaction.multiple_request.multiple_request-js')
@endpush
