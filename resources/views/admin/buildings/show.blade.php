@extends('layouts.master')
@section('title', __('default.building'))
@section('breadcrumb', 'Building')
@section('breadcrumb-info', 'Building Details')
@section('content')
    <div class="container">

        <x-detail-view 
            :model="$building"
            :form-title="__('default.building') . ' ' . __('default.details')"
            edit-route="admin.buildings.edit"
            :id="$building->id">

            <x-label-text :title="__('default.code')" :value="$building->code" />
            <x-label-text :title="__('default.name')" :value="$building->name" />
            <x-label-text :title="__('default.property_name')" :value="$building->property?->name" />
            <x-label-text :title="__('default.total_floor')" :value="$building->total_floor" />
            <x-label-text :title="__('default.units_per_floor')" :value="$building->units_per_floor" />
            <x-label-text :title="__('default.total_unit')" :value="count($building->units)" />

        </x-detail-view>

    </div>
@endsection