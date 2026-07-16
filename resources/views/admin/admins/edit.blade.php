@extends('layouts.master')
@section('title', __('default.staff'))
@section('breadcrumb', 'Admin')
@section('breadcrumb-info', 'Edit Admin')
@section('content')
    <div class="container">
        <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST" enctype="multipart/form-data">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.admins.show', $admin->id) }}" :form-title="__('default.edit_staff')"
                :id="$admin->id">
                @include('admin.admins.form', [
                    'data' => $admin,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
