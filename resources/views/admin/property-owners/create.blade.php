@extends('layouts.master')
@section('title', __('default.property_owner'))
@section('breadcrumb', 'Property Owner')
@section('breadcrumb-info', 'Create Property Owner')
@section('content')
    <div class="container">
        <form action="{{ route('admin.property-owners.store') }}" method="POST" enctype="multipart/form-data">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.property-owners.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                :form-title="__('default.property_owner')">
                @include('admin.property-owners.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
