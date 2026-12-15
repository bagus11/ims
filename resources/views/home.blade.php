@extends('layouts.admin')
@section('title', 'Home')
@section('content')
@php
    // Tampilan dashboard mengikuti permission, bukan nama role, supaya tetap benar kalau role diubah.
    $dashUser    = auth()->user();
    $dashIsGm    = $dashUser->can('get-only_gm-master_product');
    $dashIsStock = $dashUser->can('view-master_product');
@endphp
<div class="pr-2 pl-2">
    @if ($dashIsGm)
        {{-- Pengawasan lintas lokasi --}}
        <div class="row">
            <div class="col-12">@include('dashboard.top-products')</div>
            <div class="col-12 col-md-5">@include('dashboard.low-stock')</div>
            <div class="col-12 col-md-7">@include('dashboard.current-stock')</div>
            <div class="col-12 col-md-6">@include('dashboard.approval')</div>
            <div class="col-12 col-md-6">@include('dashboard.finalize')</div>
            <div class="col-12">@include('dashboard.stock-move')</div>
        </div>
    @elseif ($dashIsStock)
        {{-- Pengelola stok: antrian kerja lebih dulu --}}
        <div class="row">
            <div class="col-12 col-md-4">@include('dashboard.approval')</div>
            <div class="col-12 col-md-4">@include('dashboard.finalize')</div>
            <div class="col-12 col-md-4">@include('dashboard.low-stock')</div>
            <div class="col-12">@include('dashboard.top-products')</div>
            <div class="col-12 col-md-5">@include('dashboard.current-stock')</div>
            <div class="col-12 col-md-7">@include('dashboard.stock-move')</div>
        </div>
    @else
        {{-- Pemohon --}}
        <div class="row">
            <div class="col-12">@include('dashboard.approval', ['hideWhenEmpty' => true])</div>
            <div class="col-12">@include('dashboard.my-requests')</div>
        </div>
    @endif
</div>
@if ($dashIsStock)
    @include('modal.low_stock')
@endif
@include('transaction.multiple_request.modal.detail-request')
@include('transaction.multiple_request.modal.update-request')
@include('modal.approve-assignment')
@endsection
@push('custom-js')
<style>
    .dash-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding-bottom: 10px;
        margin-bottom: 10px;
        border-bottom: 1px solid #e9ecef;
    }
    .dash-title { margin: 0; font-size: 14px; font-weight: bold; }
    .dash-count { margin-left: 6px; font-weight: normal; color: #6c757d; }
    .dash-tools { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .dash-select { width: 200px; }
    .dash-date { width: 140px; font-size: 10px; height: 35px; }
    .dash-btn { font-size: 10px; color: #fff; }
    .top-product-custom { display: flex; gap: 8px; }
    .top-product-custom[hidden] { display: none; }
    #top_product_mode .btn { font-size: 10px; }
    .card-body .table td { vertical-align: middle; }
    tr.dash-low td { color: #c0392b; font-weight: 600; }
    @media (max-width: 767.98px) {
        .dash-select, .dash-date { width: 100%; }
    }
</style>
<script>
    var dashIsGm = @json($dashIsGm);
</script>
@include('home-js')
@endpush
