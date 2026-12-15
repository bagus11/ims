@extends('layouts.admin')
@section('title', 'Role & Permission')
@section('content')
<div class="container-fluid pl-2 pr-2">
  <div class="row">
        <div class="col-lg-6">
            <div class="card card-radius">
                <div class="card-header bg-core ui-card-head">
                    <span>Role</span>
                    <button class="btn btn-sm" id="btn_add_role" data-toggle="modal" type="button" data-target="#addRoleModal"><i class="fas fa-plus"></i> Add</button>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-hover trx-list" id="roles_table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-radius">
                <div class="card-header bg-core ui-card-head">
                    <span>Permission</span>
                    <button class="btn btn-sm" id="btn_add_permission" data-toggle="modal" type="button" data-target="#addPermissionModal"><i class="fas fa-plus"></i> Add</button>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-hover trx-list" id="permission_table">
                        <thead>
                            <tr>
                                <th>Name</th>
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
@include('setting.role_permission.modal.add_roles')
@include('setting.role_permission.modal.edit_roles')
@include('setting.role_permission.modal.add_permission')
@endsection
@push('custom-js')
    @include('setting.role_permission.role_permission-js')
@endpush
