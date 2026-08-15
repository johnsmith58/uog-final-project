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
            <x-label-text title="Hotline" :value="$property->hotline ?: '—'" />
            <x-label-text title="{{ __('default.email') }}" :value="$property->email ?: '—'" />
            <x-label-text title="Office" :value="$property->office ?: '—'" />
            <x-label-text title="Hours" :value="$property->hours ?: '—'" />
            <x-label-text :title="__('default.status')" :value="$property->is_active ? __('default.active') : __('default.inactive')" :status="$property->is_active" :showStatus="true" />
            
            <x-label-text :title="__('default.building_count')" :value="$property->buildings_count" />
            <x-label-text :title="__('default.unit_count')" :value="$property->units_count" />
            <x-label-text :title="__('default.occupied_units_count')" :value="$property->occupied_units_count" />
            <x-label-text :title="__('default.available_units_count')" :value="$property->available_units_count" />
            <x-label-text :title="__('default.maintenance_units_count')" :value="$property->maintenance_units_count" />

        </x-detail-view>

    </div>
@endsection
