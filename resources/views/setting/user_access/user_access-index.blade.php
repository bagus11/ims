@extends('layouts.admin')
@section('title', 'User Access')
@section('content')
<div class="container-fluid pl-2 pr-2">
  <div class="row">
        <div class="col-lg-6">
            <div class="card card-radius">
                <div class="card-header bg-core ui-card-head">
                    <span>Role User</span>
                    <button class="btn btn-sm" id="btn_add_role_user" data-toggle="modal" type="button" data-target="#addRoleUserModal"><i class="fas fa-plus"></i> Add</button>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-hover trx-list" id="role_user_table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Role</th>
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
                    <span>Role Permission</span>
                    
                </div>
                <div class="card-body">
                    <table class="table table-sm table-hover trx-list" id="role_permission_table">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th class="text-right">Permission</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
  </div>
</div>
@include('setting.user_access.modal.add_roleUser')
@include('setting.user_access.modal.edit_roleUser')
@include('setting.user_access.modal.add_rolePermission')
@include('setting.user_access.modal.edit_rolePermission')
@endsection
@push('custom-js')
    @include('setting.user_access.user_access-js')
@endpush
