@extends('layouts.master')
@section('title', __('default.lease'))
@section('breadcrumb', __('default.lease'))
@section('breadcrumb-info', __('default.lease_details'))
@section('content')
    <div class="container">
        @php($landlord = $lease->unit?->unitOwners->first()?->propertyOwner)
        <x-detail-view :model="$lease" :form-title="__('default.lease_details')" edit-route="admin.leases.edit" :id="$lease->id">
            <x-label-text :title="__('default.tenant')" :value="$lease->tenant?->name" :link="route('admin.tenants.show', $lease->user_id)" />
            <x-label-text :title="__('default.unit')" :value="$lease->unit?->code" :link="route('admin.units.show', $lease->unit_id)"/>
            <x-label-text :title="__('default.property')" :value="$lease->unit?->property?->name" :link="route('admin.properties.show', $lease->unit?->property_id)" />
            <x-label-text :title="__('default.building')" :value="$lease->unit?->building?->name" :link="route('admin.buildings.show', $lease->unit?->building_id)" />
            <x-label-text :title="__('default.property_owner')" :value="$landlord?->name ?? '--'" :link="$landlord ? route('admin.property-owners.show', $landlord) : null" />
            <x-label-text :title="__('default.lease_status')" :value="$lease->lease_status?->label()" />
            <x-label-text :title="__('default.start_date')" :value="$lease->start_date?->format(config('system.date_format'))" />
            <x-label-text :title="__('default.end_date')" :value="$lease->end_date?->format(config('system.date_format'))" />
            <x-label-text :title="__('default.monthly_rent_fee')" :value="$lease->montly_rent_fee" />
            <x-label-text :title="__('default.security_deposit_fee')" :value="$lease->security_deposit_fee" />
            <x-label-text :title="__('default.remark')" :value="$lease->remark" />
        </x-detail-view>
    </div>
@endsection
