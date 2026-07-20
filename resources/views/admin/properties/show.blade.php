@extends('layouts.master')
@section('title', __('default.property'))
@section('breadcrumb', 'Property')
@section('breadcrumb-info', 'Property Details')
@section('content')
    <div class="container">

        <x-detail-view 
            :model="$property"
            :form-title="__('default.property') . ' ' . __('default.details')"
            edit-route="admin.properties.edit"
            :id="$property->id">

            <x-label-text :title="__('default.code')" :value="$property->code" />
            <x-label-text :title="__('default.name')" :value="$property->name" />
            <x-label-text :title="__('default.address')" :value="$property->address" />
            <x-label-text :title="__('default.status')" :value="$property->is_active ? __('default.active') : __('default.inactive')" :status="$property->is_active" :showStatus="true" />

        </x-detail-view>

    </div>
@endsection