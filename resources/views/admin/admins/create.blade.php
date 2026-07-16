@extends('layouts.master')
@section('title', __('default.staff'))
@section('breadcrumb', 'Staff')
@section('breadcrumb-info', 'Create Staff')
@section('content')
    <div class="container">
        <form action="{{ route('admin.admins.store') }}" method="POST" enctype="multipart/form-data">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.admins.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                :form-title="__('default.staff')">
                @include('admin.admins.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
