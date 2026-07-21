@extends('layouts.master')
@section('title', __('default.property_owner'))
@section('breadcrumb', 'Property Owner')
@section('breadcrumb-info', 'Edit Property Owner')
@section('content')
    <div class="container">
        <form action="{{ route('admin.property-owners.update', $admin->id) }}" method="POST" enctype="multipart/form-data">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.property-owners.show', $admin->id) }}" :form-title="__('default.edit_property_owner')"
                :id="$admin->id">
                @include('admin.property-owners.form', [
                    'data' => $admin,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
