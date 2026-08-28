@extends('layouts.master')
@section('title', __('default.lease'))
@section('breadcrumb', __('default.lease'))
@section('breadcrumb-info', __('default.lease_list'))
@section('content')
    <div class="container">
        <x-table-list :list="$lists" :list-headers="$tbHeaders" route-name="admin.leases" :title="__('default.lease_list')"
            :model-name="'Lease'" :permission="'lease'" :is-disable-bulk-actions="!auth()->user()->can('delete_lease')" :disable-export-excel="true" :disable-import-excel="true">
            <x-slot name="customFilters">
                <div class="d-flex align-items-center flex-nowrap gap-3 ms-3 overflow-x-auto pb-2">
                    <div class="flex-shrink-0">
                        <select name="property_id" class="form-select form-select-solid min-w-140px" data-control="select2"
                            data-placeholder="{{ __('notifications.all_properties') }}" data-width="140px" onchange="this.form.submit()">
                            <option value="">{{ __('notifications.all_properties') }}</option>
                            @foreach ($properties as $property)
                                <option value="{{ $property->id }}" @selected(request('property_id') === $property->id)>{{ $property->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-shrink-0">
                        <select name="lease_status" class="form-select form-select-solid min-w-130px" data-control="select2"
                            data-placeholder="{{ __('default.all_statuses') }}" data-width="130px" data-hide-search="true"
                            onchange="this.form.submit()">
                            <option value="">{{ __('default.all_statuses') }}</option>
                            @foreach ($leaseStatuses as $status)
                                <option value="{{ $status }}" @selected(request('lease_status') === $status)>{{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-shrink-0">
                        <select name="tenant_id" class="form-select form-select-solid min-w-140px" data-control="select2"
                            data-placeholder="{{ __('default.all_tenants') }}" data-width="160px"
                            onchange="this.form.submit()">
                            <option value="">{{ __('default.all_tenants') }}</option>
                            @foreach ($tenants as $tenant)
                                <option value="{{ $tenant['id'] }}" @selected(request('tenant_id') === $tenant['id'])>
                                    {{ $tenant['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-shrink-0">
                        <select name="landlord_id" class="form-select form-select-solid min-w-160px" data-control="select2"
                            data-placeholder="{{ __('default.all_landlords') }}" data-width="180px" onchange="this.form.submit()">
                            <option value="">{{ __('default.all_landlords') }}</option>
                            @foreach ($landlords as $landlord)
                                <option value="{{ $landlord->id }}" @selected(request('landlord_id') === $landlord->id)>
                                    {{ $landlord->name }} ({{ $landlord->staff_id }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-shrink-0">
                        <select name="unit_id" class="form-select form-select-solid min-w-120px" data-control="select2"
                            data-placeholder="{{ __('default.all_units') }}" data-width="160px" onchange="this.form.submit()">
                            <option value="">{{ __('default.all_units') }}</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit['id'] }}" @selected(request('unit_id') === $unit['id'])>{{ $unit['code'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-shrink-0">
                        @if (request()->filled('property_id') || request()->filled('lease_status') || request()->filled('tenant_id') || request()->filled('landlord_id') || request()->filled('unit_id'))
                            <a href="{{ route('admin.leases.index', request()->only('page', 'per_page', 'order_by', 'sort_by')) }}"
                                class="btn btn-sm btn-light">{{ __('default.clear_filters') }}</a>
                        @endif
                    </div>
                </div>
            </x-slot>
            <x-slot name="tbody">
                @foreach ($lists as $lease)
                    <tr>
                        <td>
                            <div class="form-check form-check-custom form-check-solid"><input
                                    class="form-check-input list-check-input list-check-{{ $lease->id }}" type="checkbox"
                                    value="{{ $lease->id }}" /></div>
                        </td>
                        <td><a href="{{ route('admin.leases.show', $lease) }}" class="underline">{{ $lease->tenant?->name }}</a>
                        </td>
                        <td>{{ $lease->unit?->property?->name ?? '—' }}</td>
                        <td>{{ $lease->unit?->code }}</td>
                        <td>
                            @if ($landlord = $lease->unit?->unitOwners->first()?->propertyOwner)
                                <a href="{{ route('admin.property-owners.show', $landlord) }}" class="underline">{{ $landlord->name }}</a>
                            @else
                                --
                            @endif
                        </td>
                        <td>
                            @php
                                switch ($lease->lease_status->value) {
                                    case App\Enums\LeaseStatusEnum::ACTIVE->value:
                                        $bg = "custom-active-card";
                                        break;
                                    case App\Enums\LeaseStatusEnum::PENDING->value:
                                        $bg = "custom-pending-card";
                                        break;
                                    case App\Enums\LeaseStatusEnum::EXPIRED->value:
                                        $bg = "custom-expired-card";
                                        break;
                                    case App\Enums\LeaseStatusEnum::TERMINATED->value:
                                        $bg = "custom-terminated-card";
                                        break;
                                    default:
                                        $bg = "custom-active-card";
                                }
                            @endphp
                            <span class="custom-card {{ $bg }}">{{ $lease->lease_status->label() }}</span>
                        </td>
                        <td>{{ $lease->start_date?->format(config('system.date_format')) }}</td>
                        <td>{{ $lease->end_date?->format(config('system.date_format')) }}</td>
                        <td>{{ number_format($lease->montly_rent_fee) }} {{ config('system.currency') }}</td>
                        <td>{{ $lease->created_at?->format(config('system.datetime_format')) }}</td>
                        <x-table-action :id="$lease->id" route-name="admin.leases" :permission="'lease'" />
                    </tr>
                @endforeach
            </x-slot>
        </x-table-list>
    </div>
@endsection
