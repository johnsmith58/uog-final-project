@extends('layouts.master')
@section('title', 'Role')
@section('breadcrumb', 'Role')
@section('breadcrumb-info', 'Create Role')
@section('content')
    <div class="container">
        <form action="{{ route('admin.roles.store') }}" method="POST">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.roles.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                form-title="Role">
                @include('admin.roles.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
