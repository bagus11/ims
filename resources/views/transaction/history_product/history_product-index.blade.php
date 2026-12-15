@extends('layouts.admin')
@section('title', 'Stock Move')
@section('content')
<div class="pl-2 pr-2">
    <div class="row">
            <div class="col-md-12">
                <div class="card card-radius">
                    <div class="card-header bg-core">
                        Stock Move
                    </div>
                    <div class="card-body">
                        <div class="stock-move-filter">
                            <div class="stock-move-field">
                                <label for="from">From</label>
                                <input type="date" id="from" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('-1 month')) }}">
                            </div>
                            <div class="stock-move-field">
                                <label for="to">To</label>
                                <input type="date" id="to" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="stock-move-field stock-move-select">
                                <label for="officeFilter">Office</label>
                                <select name="officeFilter" id="officeFilter" class="select2">
                                    <option value="">All Offices</option>
                                </select>
                            </div>
                            @can('get-only_gm-master_product')
                            <div class="stock-move-field stock-move-select">
                                <label for="categoryFilter">Category</label>
                                <select class="select2" id="categoryFilter">
                                    <option value="">All Categories</option>
                                </select>
                            </div>
                            @endcan
                            <div class="stock-move-field stock-move-select">
                                <label for="productFilter">Item</label>
                                <select class="select2" id="productFilter">
                                    <option value="">Choose Office First</option>
                                </select>
                            </div>
                            <div class="stock-move-field stock-move-select">
                                <label for="reqFilter">PIC</label>
                                <select class="select2" id="reqFilter">
                                    <option value="">All PIC</option>
                                </select>
                            </div>
                            <div class="stock-move-actions">
                                <button type="button" class="btn btn-sm btn-info" id="btn_filter_stock">
                                    <i class="fa-solid fa-filter"></i> Filter
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="btn_report_stock">
                                    <i class="fa-solid fa-file-pdf"></i> PDF
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-success" id="btn_export_stock">
                                    <i class="fa-solid fa-file-excel"></i> Excel
                                </button>
                            </div>
                        </div>
                        <table class="table table-sm table-hover nowrap stock-move-table" id="product_table">
                            <thead>
                                <tr>
                                    <th rowspan="2">Date</th>
                                    <th rowspan="2">Request Code</th>
                                    <th rowspan="2">Item Name</th>
                                    <th rowspan="2">Location</th>
                                    <th rowspan="2">Destination Location</th>
                                    <th colspan="3" class="text-center">Quantity</th>
                                    <th rowspan="2">UOM</th>
                                    <th rowspan="2">PIC</th>
                                </tr>
                                <tr>
                                    <th class="text-right">Before</th>
                                    <th class="text-right">Request</th>
                                    <th class="text-right">Current</th>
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

@push('custom-js')
<style>
    .stock-move-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 10px;
        margin-bottom: 16px;
    }
    .stock-move-field label {
        display: block;
        margin-bottom: 2px;
        font-size: 9px;
        font-weight: 600;
        color: #6c757d;
    }
    .stock-move-field input { width: 140px; font-size: 10px; height: 35px; }
    .stock-move-select { width: 190px; }
    .stock-move-actions { display: flex; gap: 6px; margin-left: auto; }
    .stock-move-actions .btn { font-size: 10px; height: 35px; }
    .stock-move-table thead th {
        font-size: 9px;
        vertical-align: middle;
        border-bottom-width: 1px;
        background-color: #f8f9fa;
    }
    .stock-move-table td { font-size: 9px; vertical-align: middle; }
    @media (max-width: 767.98px) {
        .stock-move-field, .stock-move-select, .stock-move-field input { width: 100%; }
        .stock-move-actions { margin-left: 0; }
    }
</style>
@include('transaction.history_product.history_product-js')
@endpush
