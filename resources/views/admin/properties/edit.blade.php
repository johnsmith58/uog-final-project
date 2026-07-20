@extends('layouts.master')
@section('title', __('default.property'))
@section('breadcrumb', 'Property')
@section('breadcrumb-info', 'Edit Property')
@section('content')
    <div class="container">
        <form action="{{ route('admin.properties.update', $property->id) }}" method="POST">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.properties.show', $property->id) }}" :form-title="__('default.building')"
                :id="$property->id">
                @include('admin.properties.form', [
                    'data' => $property,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
