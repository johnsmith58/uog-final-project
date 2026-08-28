@extends('layouts.master')
@section('title', __('default.unit'))
@section('breadcrumb', 'Unit')
@section('breadcrumb-info', 'Unit Details')
@section('content')
    <div class="container">
        @php($landlord = $unit->unitOwners->first()?->propertyOwner)

        <x-detail-view 
            :model="$unit" 
            :form-title="__('default.unit') . ' ' . __('default.details')"
            edit-route="admin.units.edit" :id="$unit->id"
        >
            <x-label-text :title="__('default.code')" :value="$unit->code" />
            <x-label-text :title="__('default.property')" :value="$unit->property?->name" />
            <x-label-text :title="__('default.building')" :value="$unit->building?->name" />
            <x-label-text :title="__('default.floor')" :value="$unit->floor" />
            <x-label-text :title="__('default.unit_type')" :value="$unit->unit_type?->label()" />
            <x-label-text :title="__('default.area')" :value="$unit->area" />
            <x-label-text :title="__('default.unit_status')" :value="$unit->unit_status?->label()" />
            <x-label-text :title="__('default.property_owner')" :value="$landlord?->name ?? '--'" :link="$landlord ? route('admin.property-owners.show', $landlord) : null" />
        </x-detail-view>

    </div>
@endsection
