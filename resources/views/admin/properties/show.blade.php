@extends('layouts.master')
@section('title', __('default.property'))
@section('breadcrumb', 'Property')
@section('breadcrumb-info', 'Property Details')
@section('content')
<div class="container">

    <x-detail-view :model="$property" :form-title="__('default.property') . ' ' . __('default.details')"
        edit-route="admin.properties.edit" :id="$property->id">

        <x-label-text :title="__('default.code')" :value="$property->code" />
        <x-label-text :title="__('default.name')" :value="$property->name" />
        <x-label-text :title="__('default.address')" :value="$property->address" />
        <x-label-text :title="__('default.hotline')" :value="$property->hotline ?: '—'" />
        <x-label-text :title="__('default.email')" :value="$property->email ?: '—'" />
        <x-label-text :title="__('default.office')" :value="$property->office ?: '—'" />
        <x-label-text :title="__('default.hours')" :value="$property->hours ?: '—'" />
        <x-label-text :title="__('default.status')" :value="$property->is_active ? __('default.active') : __('default.inactive')" :status="$property->is_active" :showStatus="true" />

        <x-label-text :title="__('default.building_count')" :value="$property->buildings_count" />
        <x-label-text :title="__('default.unit_count')" :value="$property->units_count" />
        <x-label-text :title="__('default.occupied_units_count')" :value="$property->occupied_units_count" />
        <x-label-text :title="__('default.available_units_count')" :value="$property->available_units_count" />
        <x-label-text :title="__('default.maintenance_units_count')" :value="$property->maintenance_units_count" />

    </x-detail-view>

    <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x fs-6 fw-semibold border-0 property-management-nav"
        role="tablist">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#property-buildings"><i
                    class="bi bi-buildings me-2"></i>{{ __('default.buildings') }} <span
                    class="badge badge-light-primary ms-2">{{ $buildings->count() }}</span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#property-units"><i
                    class="bi bi-door-open me-2"></i>{{ __('default.units') }} <span
                    class="badge badge-light-primary ms-2">{{ $units->count() }}</span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#property-landlords"><i
                    class="bi bi-person-badge me-2"></i>{{ __('default.landlords') }} <span
                    class="badge badge-light-primary ms-2">{{ $landlords->count() }}</span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#property-tenants"><i
                    class="bi bi-people me-2"></i>{{ __('default.tenants') }} <span
                    class="badge badge-light-primary ms-2">{{ $leases->count() }}</span></a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#property-maintenance"><i
                    class="bi bi-tools me-2"></i>{{ __('default.maintenance_requests') }} <span
                    class="badge badge-light-primary ms-2">{{ $maintenanceRequests->count() }}</span></a></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="property-buildings" role="tabpanel">
            <div class="row g-2 mt-4">
                @forelse ($buildings as $building)
                    <div class="col-12 mb-2">
                        <a href="{{ route('admin.buildings.show', $building) }}"
                            class="card border border-gray-300 h-100 text-decoration-none hover-elevate-up">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-5">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="symbol symbol-45px"><span
                                                class="symbol-label bg-light-primary text-primary"><i
                                                    class="bi bi-building fs-2"></i></span></span>
                                        <div>
                                            <div class="fw-bold fs-4 text-gray-900">{{ $building->name }}</div>
                                            <div class="text-muted">{{ $building->code }}</div>
                                        </div>
                                    </div>
                                    <span class="badge badge-light">{{ $building->total_floor }} floors</span>
                                </div>
                                <div class="row g-3 text-center">
                                    <div class="col-4">
                                        <div class="rounded bg-light p-3">
                                            <div class="fs-3 fw-bold text-gray-900">{{ $building->units_count }}</div>
                                            <div class="text-muted fs-8 text-uppercase">Units</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="rounded bg-light-success p-3">
                                            <div class="fs-3 fw-bold text-success">{{ $building->occupied_units_count }}
                                            </div>
                                            <div class="text-muted fs-8 text-uppercase">Occupied</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="rounded bg-light-warning p-3">
                                            <div class="fs-3 fw-bold text-warning">{{ $building->maintenance_units_count }}
                                            </div>
                                            <div class="text-muted fs-8 text-uppercase">Maintenance</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-10">No buildings found for this property.</div>
                @endforelse
            </div>
        </div>

        <div class="tab-pane fade" id="property-units" role="tabpanel">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-4 mb-6 mt-4">
                <ul class="nav nav-pills bg-light rounded p-1" role="tablist">
                    <li class="nav-item"><a class="nav-link active py-2 px-5" data-bs-toggle="tab"
                            href="#property-unit-grid"><i class="bi bi-grid me-2"></i>Grid</a></li>
                    <li class="nav-item"><a class="nav-link py-2 px-5" data-bs-toggle="tab"
                            href="#property-unit-table"><i class="bi bi-table me-2"></i>Table</a></li>
                </ul>
                <div class="d-flex flex-wrap gap-5 text-muted">
                    <span><i class="bi bi-square-fill text-success me-2"></i>Occupied
                        ({{ $property->occupied_units_count }})</span>
                    <span><i class="bi bi-square-fill text-primary me-2"></i>Available
                        ({{ $property->available_units_count }})</span>
                    <span><i class="bi bi-square-fill text-warning me-2"></i>Maintenance
                        ({{ $property->maintenance_units_count }})</span>
                </div>
            </div>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="property-unit-grid" role="tabpanel">
                    @forelse ($units->groupBy(fn($unit) => $unit->building?->name ?? 'No Building') as $buildingName => $buildingUnits)
                        <div class="card bg-white">
                            <div class="border border-gray-300 rounded p-5 mb-5">
                                <h4 class="mb-5">
                                    <i class="bi bi-building me-2 text-muted"></i>{{ $buildingName }}
                                    <span class="text-muted fw-normal fs-6">— {{ $buildingUnits->first()->building->total_floor }} floors</span>
                                </h4>
                                <div class="row g-2">
                                    @foreach ($buildingUnits as $unit)
                                        @php
                                            $unitCardClass = match ($unit->unit_status) {
                                                App\Enums\UnitStatusEnum::Occupied => 'border-success bg-light-success',
                                                App\Enums\UnitStatusEnum::Maintenance => 'border-warning bg-light-warning',
                                                default => 'border-primary bg-light-primary',
                                            };
                                        @endphp
                                        <div class="col-sm-6 col-md-4 col-xl-2 mb-2 ">
                                            <a href="{{ route('admin.units.show', $unit) }}" class="d-block border rounded-lg p-4 h-100 text-decoration-none {{ $unitCardClass }}">
                                                @php
                                                    $parts = explode('-', $unit->code);
                                                @endphp
                                                <div class="fw-semibold fs-5 text-gray-900">{{ end($parts)  }}</div>
                                                <div class="text-muted mt-1" style="font-size: 10px">{{ $unit->unit_type?->label() }} · Floor {{ $unit->floor }}</div>
                                                <div class="fw-semibold text-gray-700 mt-2" style="font-size: 10px">{{ formatMoney($unit->monthly_price) }}/mo</div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-10">No units found for this property.</div>
                    @endforelse
                </div>

                <div class="tab-pane fade" id="property-unit-table" role="tabpanel">
                    <div class="card bg-white">
                        <div class="table-responsive border rounded">
                            <table class="table table-row-bordered align-middle gy-5 mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="ps-5">Unit</th>
                                        <th>Building</th>
                                        <th>Floor</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Landlord</th>
                                        <th>Tenant</th>
                                        <th class="pe-5">Rent/Month</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($units as $unit)
                                    @php($landlord = $unit->unitOwners->first()?->propertyOwner)
                                    @php($tenant = $unit->activeLeases->first()?->tenant)
                                    <tr>
                                        <td class="ps-5"><a href="{{ route('admin.units.show', $unit) }}"
                                                class="fw-bold underline">{{ $unit->code }}</a></td>
                                        <td>{{ $unit->building?->name ?? '--' }}</td>
                                        <td>{{ $unit->floor }}</td>
                                        <td>{{ $unit->unit_type?->label() }}</td>
                                        <td><span
                                                class="badge {{ $unit->unit_status === App\Enums\UnitStatusEnum::Occupied ? 'badge-light-success' : ($unit->unit_status === App\Enums\UnitStatusEnum::Maintenance ? 'badge-light-warning' : 'badge-light-primary') }}">{{ $unit->unit_status?->label() }}</span>
                                        </td>
                                        <td>@if($landlord)<a class="underline"
                                        href="{{ route('admin.property-owners.show', $landlord) }}">{{ $landlord->name }}</a>@else
                                                -- @endif</td>
                                        <td>@if($tenant)<a class="underline"
                                        href="{{ route('admin.tenants.show', $tenant) }}">{{ $tenant->name }}</a>@else
                                                -- @endif</td>
                                        <td class="pe-5 fw-semibold">{{ formatMoney($unit->monthly_price) }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-10">No units found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="property-landlords" role="tabpanel">
            <div class="row mt-4">
                @forelse ($landlords as $landlord)
                    <div class="col-6">
                        <a href="{{ route('admin.property-owners.show', $landlord) }}"
                            class="card border border-gray-300 h-100 text-decoration-none hover-elevate-up">
                            <div class="card-body d-flex align-items-center">
                                <span class="symbol symbol-50px symbol-circle"><span
                                        class="symbol-label bg-light-primary text-primary fw-bold fs-3">{{ str($landlord->name)->substr(0, 1)->upper() }}</span></span>
                                <div class="flex-grow-1">
                                    <div class="fw-bold fs-5 text-gray-900">{{ $landlord->name }}</div>
                                    <div class="text-muted">{{ $landlord->staff_id }}</div>
                                    <div class="text-muted mt-1">{{ $landlord->unitOwners->count() }} unit(s)</div>
                                </div>
                                <i class="bi bi-chevron-right text-muted"></i>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-10">No landlords found for this property.</div>
                @endforelse
            </div>
        </div>

        <div class="tab-pane fade" id="property-tenants" role="tabpanel">
            <div class="card bg-white mt-4">
                <div class="table-responsive border rounded">
                    <table class="table table-row-bordered align-middle gy-5 mb-0">

                        <thead class="bg-light">
                            <tr>
                                <th class="ps-5">{{ __('default.tenant') }}</th>
                                <th>{{ __('default.unit') }}</th>
                                <th>{{ __('default.building') }}</th>
                                <th>{{ __('default.property_owner') }}</th>
                                <th>{{ __('default.lease_period') }}</th>
                                <th class="pe-5">{{ __('default.monthly_rent') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leases as $lease)
                            @php($leaseLandlord = $lease->unit?->unitOwners->first()?->propertyOwner)
                            <tr>
                                <td class="ps-5"><a href="{{ route('admin.tenants.show', $lease->tenant) }}"
                                        class="fw-bold underline">{{ $lease->tenant?->name ?? '--' }}</a></td>
                                <td><a href="{{ route('admin.units.show', $lease->unit) }}"
                                        class="underline">{{ $lease->unit?->code }}</a></td>
                                <td>{{ $lease->unit?->building?->name ?? '--' }}</td>
                                <td>@if($leaseLandlord)<a
                                    href="{{ route('admin.property-owners.show', $leaseLandlord) }}"
                                class="underline">{{ $leaseLandlord->name }}</a>@else -- @endif</td>
                                <td>{{ $lease->start_date?->format(config('system.date_format')) }} –
                                    {{ $lease->end_date?->format(config('system.date_format')) }}
                                </td>
                                <td class="pe-5 fw-semibold">{{ formatMoney($lease->montly_rent_fee) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-10">No active tenants found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="property-maintenance" role="tabpanel">
            <div class="row g-4 mb-7 mt-4">
                @foreach (App\Enums\MaintenanceRequestStatusEnum::cases() as $status)
                    <div class="col-6 col-md ">
                        <div class="border rounded p-4 h-100 bg-white">
                            <div class="text-muted text-uppercase fs-8">{{ $status->label() }}</div>
                            <div class="fs-2 fw-bold mt-2">{{ $maintenanceCounts->get($status->value, 0) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="card bg-white">
                <div class="table-responsive border rounded">
                    <table class="table table-row-bordered align-middle gy-5 mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-5">{{ __('default.request') }}</th>
                                <th>{{ __('default.unit') }}</th>
                                <th>{{ __('default.category') }}</th>
                                <th>{{ __('default.priority') }}</th>
                                <th>{{ __('default.status') }}</th>
                                <th>{{ __('default.requested_by') }}</th>
                                <th class="pe-5">{{ __('default.date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($maintenanceRequests->take(10) as $maintenance)
                                <tr>
                                    <td class="ps-5 fw-semibold">{{ $maintenance->title }}</td>
                                    <td>{{ $maintenance->unit?->code ?? '--' }}</td>
                                    <td>{{ $maintenance->maintenanceRequestCategory?->name ?? '--' }}</td>
                                    <td><span
                                            class="badge badge-light-warning">{{ $maintenance->priority?->label() }}</span>
                                    </td>
                                    <td><span class="badge badge-light-primary">{{ $maintenance->status?->label() }}</span>
                                    </td>
                                    <td>{{ $maintenance->requestUser?->name ?? '--' }}</td>
                                    <td class="pe-5">{{ $maintenance->request_date?->format(config('system.date_format')) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-10">No maintenance requests found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($maintenanceRequests->isNotEmpty())
                <div class="text-end mt-5"><a
                        href="{{ route('admin.maintenance-requests.index', ['property_id' => $property->id]) }}"
                        class="btn btn-sm btn-light-primary">{{ __('default.view_all_maintenance_requests') }} <i
                            class="bi bi-arrow-right ms-1"></i></a></div>
            @endif
        </div>
    </div>

</div>
@endsection
