@extends('layouts.master')

@section('title', __('room_owners.title'))
@section('breadcrumb', __('room_owners.property_management'))
@section('breadcrumb-info', __('room_owners.title'))

@section('content')
    <div class="container">
        <x-property-management-tabs active="owners" />
        <x-flash-common-errors />
        <x-flash-message />
        <x-errors />

        <div class="card mb-6">
            <div class="card-header">
                <h3 class="card-title">{{ __('room_owners.title') }}</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.units.owners.store') }}" enctype="multipart/form-data"
                    id="room-owner-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-5">
                            <label class="form-label required">{{ __('room_owners.property') }}</label>
                            <select name="property_id" id="ownership-property" class="form-select" required>
                                <option value="">{{ __('room_owners.select_property') }}</option>
                                @foreach ($properties as $property)
                                    <option value="{{ $property->id }}" @selected(old('property_id') === $property->id)>
                                        {{ $property->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-5">
                            <label class="form-label required">{{ __('room_owners.building') }}</label>
                            <select name="building_id" id="ownership-building" class="form-select" required disabled>
                                <option value="">{{ __('room_owners.select_building') }}</option>
                                @foreach ($buildings as $building)
                                    <option value="{{ $building->id }}" data-property-id="{{ $building->property_id }}"
                                        @selected(old('building_id') === $building->id)>
                                        {{ $building->name }} ({{ $building->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 mb-5">
                            <label class="form-label required">{{ __('room_owners.unit') }}</label>
                            <select name="unit_id" id="ownership-unit" class="form-select" required disabled>
                                <option value="">{{ __('room_owners.select_unit') }}</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}" data-property-id="{{ $unit->property_id }}"
                                        data-building-id="{{ $unit->building_id }}" @selected(old('unit_id') === $unit->id)
                                        @disabled($unit->unit_owners_count > 0)>
                                        {{ $unit->code }}{{ $unit->unit_owners_count > 0 ? ' — ' . __('room_owners.already_registered') : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-5">
                            <label class="form-label required">{{ __('room_owners.property_owner') }}</label>
                            <select name="user_id" class="form-select" required>
                                <option value="">{{ __('room_owners.select_owner') }}</option>
                                @foreach ($propertyOwners as $owner)
                                    <option value="{{ $owner['id'] }}" @selected(old('user_id') === $owner['id'])>
                                        {{ $owner['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-5">
                            <label class="form-label required">{{ __('room_owners.ownership_start_date') }}</label>
                            <input type="date" name="ownership_date" class="form-control"
                                value="{{ old('ownership_date') }}" required>
                        </div>
                        <div class="col-md-6 mb-5">
                            <label class="form-label required">{{ __('room_owners.ownership_document') }}</label>
                            <input type="file" name="ownership_document" class="form-control" accept=".pdf,.jpg,.jpeg,.png"
                                required>
                        </div>
                        <div class="col-md-6 mb-5">
                            <label class="form-label">{{ __('room_owners.remark') }}</label>
                            <textarea name="remark" class="form-control" rows="3">{{ old('remark') }}</textarea>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="reset" class="btn btn-light me-2">{{ __('room_owners.clear') }}</button>
                        <button class="btn btn-primary">{{ __('room_owners.register_owner') }}</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('room_owners.registered_room_owners') }}</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-row-bordered align-middle">
                    <thead>
                        <tr>
                            <th class="ps-5">{{ __('room_owners.owner') }}</th>
                            <th>{{ __('room_owners.contact') }}</th>
                            <th>{{ __('room_owners.units_owned') }}</th>
                            <th>{{ __('room_owners.registered') }}</th>
                            <th class="text-end pe-5">{{ __('room_owners.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registeredOwners as $owner)
                            <tr>
                                <td class="ps-5">
                                    <div class="fw-bold">{{ $owner->name }}</div>
                                    <div class="text-muted fs-7">{{ $owner->staff_id }}</div>
                                </td>
                                <td>
                                    <div>{{ $owner->email }}</div>
                                    <div class="text-muted fs-7">{{ $owner->phone_number }}</div>
                                </td>
                                <td>@foreach ($owner->unitOwners as $ownership)<span
                                class="badge badge-light-primary me-1">{{ $ownership->unit?->code }}</span>@endforeach
                                </td>
                                <td>{{ $owner->unitOwners->min('ownership_date')?->format('d M Y') ?? '—' }}</td>
                                <td class="text-end pe-5">
                                    <button type="button" class="btn btn-sm btn-light-info" data-bs-toggle="modal"
                                        data-bs-target="#room-owner-detail-{{ $owner->id }}"
                                        title="{{ __('room_owners.view_details') }}"><i class="bi bi-eye"></i></button>
                                    <a href="{{ route('admin.property-owners.show', $owner) }}"
                                        class="btn btn-sm btn-light-primary" title="{{ __('room_owners.open_owner') }}"><i
                                            class="bi bi-arrow-right"></i></a>
                                </td>
                            </tr>

                            <div class="modal fade" id="room-owner-detail-{{ $owner->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <div>
                                                <h3 class="modal-title">{{ $owner->name }}</h3>
                                                <div class="text-muted">{{ $owner->staff_id }} · {{ $owner->email }}</div>
                                            </div><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            @foreach ($owner->unitOwners as $ownership)
                                                <div class="border rounded p-5 mb-4 room-owner-detail-card">
                                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-6">
                                                        <div>
                                                            <div class="fw-bold fs-5">{{ $ownership->unit?->code ?? '—' }}</div>
                                                            <div class="text-muted">{{ $ownership->property?->name ?? '—' }} ·
                                                                {{ $ownership->building?->name ?? '—' }}</div>
                                                        </div>
                                                        <div class="ownership-detail-actions d-flex align-items-center justify-content-end gap-3 flex-wrap">
                                                            @if ($ownership->ownership_document)
                                                                <a href="{{ asset('storage/' . $ownership->ownership_document) }}"
                                                                    target="_blank" rel="noopener"
                                                                    class="btn btn-sm ownership-document-button">
                                                                    <span>{{ __('room_owners.view_document') }}</span>
                                                                    <i class="bi bi-box-arrow-up-right ownership-document-external-icon"></i>
                                                                </a>
                                                            @else
                                                                <div class="text-muted">—</div>
                                                            @endif
                                                            <span class="badge badge-light-success">{{ __('room_owners.owned_since', ['date' => $ownership->ownership_date?->format('d M Y') ?? '—']) }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="row g-4">
                                                        <div class="col-12">
                                                            <div class="ownership-remark-panel">
                                                                <span
                                                                    class="text-muted d-block fs-7 mb-2">{{ __('room_owners.remark') }}</span>
                                                                <div class="ownership-remark-text">{{ $ownership->remark ?: '—' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="modal-footer"><button type="button" class="btn btn-light"
                                                data-bs-dismiss="modal">{{ __('room_owners.close') }}</button></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-10">{{ __('room_owners.no_owners') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($registeredOwners->hasPages())
            <div class="card-footer">{{ $registeredOwners->links() }}</div>@endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const property = document.getElementById('ownership-property');
            const building = document.getElementById('ownership-building');
            const unit = document.getElementById('ownership-unit');
            const filterOptions = (select, attribute, value) => {
                Array.from(select.options).slice(1).forEach(option => option.hidden = !value || option.dataset[attribute] !== value);
            };
            const refreshUnits = () => {
                filterOptions(unit, 'buildingId', building.value);
                if (unit.selectedOptions[0]?.hidden) unit.value = '';
                unit.disabled = !building.value;
            };
            const refreshBuildings = () => {
                filterOptions(building, 'propertyId', property.value);
                if (building.selectedOptions[0]?.hidden) building.value = '';
                building.disabled = !property.value;
                refreshUnits();
            };
            property.addEventListener('change', refreshBuildings);
            building.addEventListener('change', refreshUnits);
            document.getElementById('room-owner-form').addEventListener('reset', () => setTimeout(refreshBuildings));
            refreshBuildings();
        });
    </script>
@endpush
