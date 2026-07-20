@extends('layouts.master')
@section('title', __('default.unit'))
@section('breadcrumb', 'Unit')
@section('breadcrumb-info', 'Create Unit')
@section('content')
    <div class="container">
        <form action="{{ route('admin.units.store') }}" method="POST">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.units.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                :form-title="__('default.unit')">
                @include('admin.units.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
