@extends('layouts.master')
@section('title', 'Admin')
@section('breadcrumb', 'Admin')
@section('breadcrumb-info', 'Create Admin')
@section('content')
    <div class="container">
        <form action="{{ route('admin.admins.store') }}" method="POST">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.admins.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                form-title="Admin">
                @include('admin.admins.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
