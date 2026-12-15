@extends('layouts.admin')
@section('title', 'Home')
@section('content')
<div class="pr-2 pl-2">
   <div class="row justify-content-center">
        <div class="col-12 col-sm-12 col-md-4 col-xd-4">
            <div class="card card-radius-shadow card-outline">
                {{-- <div class="card-header">
                    Current Stock Product
                </div> --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <h5 style="font-weight: bold">Current Stock</h5>
                        </div>
                        <div class="col-3" style="text-align: center">
                            <i style="color:#6B92A4 " class="fa-solid fa-box-archive fa-2xl"></i>
                        </div>
                    </div>
                    <hr>
                    @can('get-only_gm-master_product')
                    <div class="row p-0">
                        <div class="col-3 mt-2">
                            <p>Location</p>
                        </div>
                        <div class="col-9">
                            <select name="select_location_filter" class="select2" id="select_location_filter" class="select2"></select>
                        </div>
                    </div>
                    @endcan
                    <table class="table" id="product_table">
                        <thead>
                            <tr>
                                <th  style="text-align: center">Location</th>
                                <th  style="text-align: center">Product Name</th>
                                <th  style="text-align: center">Quantity</th>
                                <th  style="text-align: center">UOM</th>
                            </tr>
                        </thead>
                        
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-12 col-md-4 col-xd-4">
            <div class="card card-radius-shadow card-outline">
                {{-- <div class="card-header">
                    Current Stock Product
                </div> --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <h5 style="font-weight: bold">Assignment</h5>
                        </div>
                        <div class="col-3" style="text-align: center">
                            <i style="color:#6B92A4 " class="fa-solid fa-hand fa-2xl"></i>
                        </div>
                    </div>
                    <hr>
                    <table class="table" id="assignment_table">
                        <thead>
                            <tr>
                                <th  style="text-align: center">Created At</th>
                                <th  style="text-align: center">Request Code</th>
                                <th  style="text-align: center">PIC</th>
                                <th  style="text-align: center">Action</th>
                            </tr>
                        </thead>
                        
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-12 col-md-4 col-xd-4">
            <div class="card card-radius-shadow card-outline">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <h5 style="font-weight: bold">Finalize</h5>
                        </div>
                        <div class="col-3" style="text-align: center">
                            <i style="color:#6B92A4 " class="fa-solid fa-star fa-2xl"></i>
                        </div>
                    </div>
                    <hr>
                    <table class="table" id="finalize_table">
                        <thead>
                            <tr>
                                <th  style="text-align: center">Created At</th>
                                <th  style="text-align: center">Request Code</th>
                                <th  style="text-align: center">PIC</th>
                                <th  style="text-align: center">Action</th>
                            </tr>
                        </thead>
                        
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card card-radius-shadow card-outline">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-4">
                            <h5 class="mb-0" style="font-weight: bold">Top Requested Products</h5>
                            <span id="top_product_range" class="text-muted"></span>
                        </div>
                        <div class="col-12 col-md-8 top-product-filter">
                            <div class="top-product-select">
                                <select class="select2" id="top_product_category">
                                    <option value="">All Categories</option>
                                </select>
                            </div>
                            @can('get-only_gm-master_product')
                            <div class="top-product-select">
                                <select class="select2" id="top_product_location"></select>
                            </div>
                            @endcan
                            <div id="top_product_custom" class="top-product-custom" hidden>
                                <input type="date" id="top_product_from" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('-29 days')) }}">
                                <input type="date" id="top_product_to" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="btn-group btn-group-sm" id="top_product_mode">
                                <button type="button" class="btn btn-outline-secondary" data-mode="weekly">Weekly</button>
                                <button type="button" class="btn btn-outline-secondary active" data-mode="monthly">Monthly</button>
                                <button type="button" class="btn btn-outline-secondary" data-mode="custom">Custom</button>
                            </div>
                        </div>
                    </div>
                    <hr>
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
        </div>
        <div class="col-12 col-sm-12 col-md-12 col-xd-12">
            <div class="card card-radius-shadow card-outline">
                {{-- <div class="card-header">
                    Current Stock Product
                </div> --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <h5 style="font-weight: bold">Stock Move</h5>
                        </div>
                        <div class="col-3" style="text-align: center">
                            <i style="color:#6B92A4 " class="fa-solid fa-paper-plane fa-2xl"></i>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">
                            <input type="date" id="from" class="form-control" value="{{date("Y-m-d", strtotime( date( "Y-m-d", strtotime( date("Y-m-d") ) ) . "-1 month" ) )}}">
                        </div>
                        <div class="col">
                            <input type="date" class="form-control" id="to" value="{{date('Y-m-d')}}">
                        </div>
                    </div>
                    <table class="table" id="stock_move_table" style="width: 150px !important; position: sticky;">
                        <thead>
                            <tr>
                                <th  style="text-align: center">Created At</th>
                                <th  style="text-align: center">Request Code</th>
                                <th  style="text-align: center">Item Name</th>
                                <th  style="text-align: center">Quantity</th>
                            </tr>
                        </thead>
                        
                    </table>
                </div>
            </div>
        </div>
       
   </div>
</div>
@include('modal.low_stock')
@include('transaction.multiple_request.modal.detail-request')
@include('transaction.multiple_request.modal.update-request')
@include('modal.approve-assignment')
@endsection
@push('custom-js')
<style>
    .top-product-filter {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
    }
    .top-product-select { width: 200px; }
    .top-product-custom { display: flex; gap: 8px; }
    .top-product-custom[hidden] { display: none; }
    .top-product-custom input { width: 140px; font-size: 10px; }
    #top_product_mode .btn { font-size: 10px; }
    #top_product_table td { vertical-align: middle; }
    @media (max-width: 767.98px) {
        .top-product-filter { justify-content: flex-start; margin-top: 8px; }
    }
</style>
@include('home-js')
@endpush