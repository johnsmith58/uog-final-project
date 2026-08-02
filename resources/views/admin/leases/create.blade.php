@extends('layouts.master')
@section('title', __('default.lease'))
@section('breadcrumb', __('default.lease'))
@section('breadcrumb-info', __('default.create_lease'))
@section('content')
    <div class="container">
        <form action="{{ route('admin.leases.store') }}" method="POST">
            <x-form.form-wrapper form-mode="create"
                :back-route="route('admin.leases.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc'])"
                :form-title="__('default.lease')">
                @include('admin.leases.form')
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
