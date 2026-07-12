@extends('layouts.master')
@section('title', 'Patient')
@section('breadcrumb', 'Patient')
@section('breadcrumb-info', 'Create Patient')
@section('content')
    <div class="container">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            <x-form.form-wrapper form-mode="create"
                back-route="{{ route('admin.users.index', ['page' => 1, 'per_page' => 10, 'order_by' => 'desc']) }}"
                form-title="Patient">
                @include('admin.users.form', [
                    'formMode' => 'create',
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
