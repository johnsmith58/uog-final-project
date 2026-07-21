@extends('layouts.master')
@section('title', __('default.tenant'))
@section('breadcrumb', 'Tenant')
@section('breadcrumb-info', 'Create Tenant')
@section('content')
    <div class="container">
        <form action="{{ route('admin.tenants.store') }}" method="POST" enctype="multipart/form-data">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.tenants.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                :form-title="__('default.tenant')">
                @include('admin.tenants.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
