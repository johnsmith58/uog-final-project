@extends('layouts.master')
@section('title', __('default.tenant'))
@section('breadcrumb', 'Tenant')
@section('breadcrumb-info', 'Edit Tenant')
@section('content')
    <div class="container">
        <form action="{{ route('admin.tenants.update', $admin->id) }}" method="POST" enctype="multipart/form-data">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.tenants.show', $admin->id) }}" :form-title="__('default.edit_tenant')"
                :id="$admin->id">
                @include('admin.tenants.form', [
                    'data' => $admin,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
