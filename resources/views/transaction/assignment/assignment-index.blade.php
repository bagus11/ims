@extends('layouts.admin')
@section('title', 'Assignment')
@section('content')
<div class="pl-2 pr-2">
    <div class="row">
            <div class="col-md-12">
                <div class="card card-radius">
                    <div class="card-header bg-core">
                        Assignment
                    </div>
                    <div class="card-body">
                        <div class="trx-toolbar">
                            <div class="trx-toolbar-actions">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="btn_refresh">
                                    <i class="fas fa-refresh"></i> Refresh
                                </button>
                            </div>
                        </div>
                        <table class="table table-sm table-hover nowrap trx-list" id="assignment_table">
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
@include('modal.approve-assignment')
@endsection
@push('custom-js')
@include('transaction.assignment.assignment-js')
@endpush
