@extends('layouts.master')
@section('title', __('default.lease'))
@section('breadcrumb', __('default.lease'))
@section('breadcrumb-info', __('default.edit_lease'))
@section('content')
    <div class="container">
        <form action="{{ route('admin.leases.update', $lease) }}" method="POST">
            @method('PATCH')
            <x-form.form-wrapper form-mode="edit" :back-route="route('admin.leases.show', $lease)"
                :form-title="__('default.lease')" :id="$lease->id">
                @include('admin.leases.form', ['data' => $lease])
            </x-form.form-wrapper>
        </form>
    </div>
@endsection
