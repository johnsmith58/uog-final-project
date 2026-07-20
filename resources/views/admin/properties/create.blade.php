@extends('layouts.master')
@section('title', __('default.property'))
@section('breadcrumb', 'Property')
@section('breadcrumb-info', 'Create Property')
@section('content')
    <div class="container">
        <form action="{{ route('admin.properties.store') }}" method="POST">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.properties.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                :form-title="__('default.building')">
                @include('admin.properties.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
