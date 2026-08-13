@extends('layouts.master')
@section('title', __('default.lease'))
@section('breadcrumb', __('default.lease'))
@section('breadcrumb-info', __('default.lease_list'))
@section('content')
    <div class="container">
        <x-table-list :list="$lists" :list-headers="$tbHeaders" route-name="admin.leases" :title="__('default.lease_list')"
            :model-name="'Lease'" :permission="'lease'" :is-disable-bulk-actions="!auth()->user()->can('delete_lease')" :disable-export-excel="true" :disable-import-excel="true">
            <x-slot name="customFilters">
                <select name="property_id" class="form-select form-select-solid ms-3 min-w-200px" onchange="this.form.submit()">
                    <option value="">All properties</option>
                    @foreach ($properties as $property)
                        <option value="{{ $property->id }}" @selected(request('property_id') === $property->id)>{{ $property->name }}</option>
                    @endforeach
                </select>
                <select name="lease_status" class="form-select form-select-solid ms-3 min-w-150px"
                    onchange="this.form.submit()">
                    <option value="">{{ __('default.all_statuses') }}</option>
                    @foreach ($leaseStatuses as $status)
                        <option value="{{ $status }}" @selected(request('lease_status') === $status)>{{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
                <select name="tenant_id" class="form-select form-select-solid ms-3 min-w-200px"
                    onchange="this.form.submit()">
                    <option value="">{{ __('default.all_tenants') }}</option>
                    @foreach ($tenants as $tenant)
                        <option value="{{ $tenant['id'] }}" @selected(request('tenant_id') === $tenant['id'])>
                            {{ $tenant['name'] }}</option>
                    @endforeach
                </select>
                <select name="unit_id" class="form-select form-select-solid ms-3 min-w-150px" onchange="this.form.submit()">
                    <option value="">{{ __('default.all_units') }}</option>
                    @foreach ($units as $unit)
                        <option value="{{ $unit['id'] }}" @selected(request('unit_id') === $unit['id'])>{{ $unit['code'] }}
                        </option>
                    @endforeach
                </select>
                @if (request()->filled('property_id') || request()->filled('lease_status') || request()->filled('tenant_id') || request()->filled('unit_id'))
                    <a href="{{ route('admin.leases.index', request()->only('page', 'per_page', 'order_by', 'sort_by')) }}"
                        class="btn btn-sm btn-light ms-3">{{ __('default.clear_filters') }}</a>
                @endif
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
