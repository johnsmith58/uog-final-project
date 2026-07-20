@extends('layouts.master')
@section('title', __('default.unit'))
@section('breadcrumb', 'Unit')
@section('breadcrumb-info', 'Edit Unit')
@section('content')
    <div class="container">
        <form action="{{ route('admin.units.update', $unit->id) }}" method="POST">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.units.show', $unit->id) }}" :form-title="__('default.unit')"
                :id="$unit->id">
                @include('admin.units.form', [
                    'data' => $unit,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
