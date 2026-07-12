@extends('layouts.master')
@section('title', 'Role')
@section('breadcrumb', 'Role')
@section('breadcrumb-info', 'Edit Role')
@section('content')
    <div class="container">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.roles.show', $role->id) }}" form-title="Role"
                :id="$role->id">
                @include('admin.roles.form', [
                    'data' => $role,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
