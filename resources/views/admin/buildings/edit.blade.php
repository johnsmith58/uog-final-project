@extends('layouts.master')
@section('title', __('default.building'))
@section('breadcrumb', 'Building')
@section('breadcrumb-info', 'Edit Building')
@section('content')
    <div class="container">
        <form action="{{ route('admin.buildings.update', $building->id) }}" method="POST">
            @method("PATCH")
            <x-form.form-wrapper form-mode="edit" back-route="{{ route('admin.buildings.show', $building->id) }}" :form-title="__('default.building')"
                :id="$building->id">
                @include('admin.buildings.form', [
                    'data' => $building,
                    'formMode' => "edit"
                ])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
