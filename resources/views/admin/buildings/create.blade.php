@extends('layouts.master')
@section('title', __('default.building'))
@section('breadcrumb', 'Building')
@section('breadcrumb-info', 'Create Building')
@section('content')
    <div class="container">
        <form action="{{ route('admin.buildings.store') }}" method="POST">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.buildings.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                :form-title="__('default.building')">
                @include('admin.buildings.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
