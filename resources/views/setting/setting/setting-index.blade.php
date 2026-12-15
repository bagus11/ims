@extends('layouts.admin')
@section('title', 'Setting')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card card-radius">
                <div class="card-header bg-core">
                    Profile
                </div>
                <div class="card-body ui-form">
                    <div class="trx-form-row">
                        <div>
                            <label for="nik">NIK</label>
                            <input type="text" id="nik" value="{{auth()->user()->nik}}" class="form-control form-control-sm" readonly>
                        </div>
                        <div>
                            <label for="user_name">Name</label>
                            <input type="text" id="user_name" value="{{auth()->user()->name}}" class="form-control form-control-sm">
                            <span class="message_error user_name_error"></span>
                        </div>
                        <div class="trx-form-row-wide">
                            <label for="email_user">Email</label>
                            <input type="text" id="email_user" value="{{auth()->user()->email}}" class="form-control form-control-sm">
                            <span class="message_error email_user_error"></span>
                        </div>
                    </div>
                    <div class="ui-row justify-content-end">
                        <button type="button" class="btn btn-sm trx-btn-primary" id="update_profile">Save</button>
                    </div>

                    <div class="trx-section">Password</div>
                    <div class="ui-row">
                        <span>********</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-toggle="modal" data-target="#updatePassModal" onclick="clear_pass()">Change Password</button>
                    </div>

                    <div class="trx-section">Signature</div>
                    <div class="ui-row">
                        <input type="hidden" id="signaturePad" value="{{auth()->user()->signature}}">
                        @if(auth()->user()->signature)
                            <img class="ui-signature" src="{{auth()->user()->signature}}" alt="Signature">
                        @else
                            <span class="text-muted">No signature</span>
                        @endif
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-toggle="modal" id="btnSignatureModal" data-target="#editSignatureModal">Update Signature</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .ui-signature { max-width: 260px; max-height: 90px; border: 1px solid #dee2e6; border-radius: 4px; background: #fff; }
    .ui-signature-pad { display: block; max-width: 100%; border: 1px dashed #b3c2c9; border-radius: 4px; background: #fff; touch-action: none; }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/signature_pad/1.5.3/signature_pad.min.js"></script>
@include('setting.setting.modal.update-pass_modal')
@include('setting.setting.modal.edit-signature')
@endsection
@push('custom-js')
@include('setting.setting.setting-js')
@endpush
