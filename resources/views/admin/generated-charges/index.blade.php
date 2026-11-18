@extends('layouts.master')
@section('title', __('default.generated_charges'))
@section('breadcrumb', __('default.charge_types'))
@section('breadcrumb-info', __('default.generated_charges'))
@section('content')
@php($currency = config('system.currency', '฿'))
<div class="container">
    <div class="nav nav-pills mb-7">
        <a class="btn btn-sm btn-light"
            href="{{ route('admin.charge-types.index') }}">{{ __('default.charge_types') }}</a>
        <a
            class="btn btn-sm btn-primary ms-2"
            href="{{ route('admin.generated-charges.index') }}">{{ __('default.generated_charges') }}</a>
        {{-- <a
            class="btn btn-sm btn-light ms-2"
            href="{{ route('admin.payment-review.index') }}">{{ __('default.payment_review') }} <span
                class="badge badge-circle badge-light-warning ms-1">{{ $summary['under_review'] }}</span>
        </a> --}}
    </div>
    <div class="row g-2 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body"><span>Total Charges</span>
                    <div class="fs-2 fw-bold">{{ $summary['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-warning">
                <div class="card-body"><span>{{ __('portal.pending_payment') }}</span>
                    <div class="fs-2 fw-bold">{{ $summary['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-info">
                <div class="card-body"><span>{{ __('ui.under_review') }}</span>
                    <div class="fs-2 fw-bold">{{ $summary['under_review'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-success">
                <div class="card-body"><span>{{ __('ui.invoice_created') }}</span>
                    <div class="fs-2 fw-bold">{{ $summary['invoiced'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div class="nav nav-pills gap-2"><a class="btn btn-sm {{ $selectedStatus ? 'btn-light' : 'btn-primary' }}"
                href="{{ route('admin.generated-charges.index') }}">{{ __('default.all') }}</a>@foreach ([App\Enums\ChargeStatusEnum::PENDING, App\Enums\ChargeStatusEnum::PAID, App\Enums\ChargeStatusEnum::OVERDUE, App\Enums\ChargeStatusEnum::CANCELLED] as $status)<a
                    class="btn btn-sm {{ $selectedStatus === $status->value ? 'btn-primary' : 'btn-light' }}"
                href="{{ route('admin.generated-charges.index', ['status' => $status->value]) }}">{{ $status->label() }}</a>@endforeach
        </div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generate-charges-modal"><i
                class="bi bi-lightning-charge"></i> Auto-Generate</button>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle gy-4 mb-0">
                <thead class="text-uppercase text-gray-600 fw-semibold bg-light">
                    <tr>
                        <th class="ps-5">{{ __('ui.charge') }}</th>
                        <th>{{ __('room_owners.owner') }}</th>
                        <th>{{ __('default.unit') }}</th>
                        <th>Period</th>
                        <th>{{ __('default.amount') }}</th>
                        <th>{{ __('default.due_date') }}</th>
                        <th>{{ __('default.status') }}</th>
                    </tr>
                </thead>
                <tbody>@forelse($charges as $charge)
                    <tr>
                        <td class="ps-5"><span
                                class="badge badge-light-primary me-2">{{ $charge->chargeType?->category }}</span><strong>{{ $charge->title }}</strong>
                        </td>
                        <td>{{ $charge->user?->name }}</td>
                        <td>{{ $charge->unit?->code }}</td>
                        <td>{{ $charge->billing_month?->format('Y-m') }}</td>
                        <td class="fw-bold">{{ formatMoney($charge->amount, 2) }}</td>
                        <td>{{ $charge->due_date?->format('d M Y') }}</td>
                        <td><span
                                class="badge badge-light-{{ $charge->status->value === 'paid' ? 'success' : ($charge->status->value === 'overdue' ? 'danger' : 'warning') }}">{{ $charge->status->label() }}</span>
                        </td>
                </tr>@empty<tr>
                        <td colspan="7" class="text-center text-muted py-10">{{ __('ui.no_generated_charges_found') }}
                        </td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>@if($charges->hasPages())
        <div class="card-body">{{ $charges->links('pagination::bootstrap-4') }}</div>@endif
    </div>
</div>
<div class="modal fade" id="generate-charges-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('admin.generated-charges.store') }}">@csrf<div
                class="modal-header">
                <h3 class="modal-title"><i class="bi bi-lightning-charge text-primary me-2"></i>Auto-Generate Charges
                </h3><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-5">
                    <label class="form-label required" for="generate-property">{{ __('default.property') }}</label>
                    <select name="property_id" id="generate-property" class="form-select form-select-solid" required>
                        <option value="">{{ __('room_owners.select_property') }}</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" @selected(old('property_id') === $property->id)>
                                {{ $property->name }}</option>
                        @endforeach
                    </select>
                    @error('property_id')
                    <div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="mb-5">
                    <label class="form-label required" for="generate-apply-type">{{ __('default.applies_to') }}</label>
                    <select name="apply_type" id="generate-apply-type" class="form-select form-select-solid" required>
                        <option value="">Select apply type</option>
                        @foreach(\App\Enums\ChargeAppliesToEnum::cases() as $applyType)
                            <option value="{{ $applyType->value }}" @selected(old('apply_type') === $applyType->value)>
                                {{ $applyType->label() }}</option>
                        @endforeach
                    </select>
                    @error('apply_type')
                    <div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="mb-5"><label class="form-label required">Billing Period</label><input type="month"
                        name="billing_month" value="{{ old('billing_month', now()->format('Y-m')) }}"
                        class="form-control form-control-solid" required></div>
                <div id="charge-target-building" class="mb-5 d-none">
                    <label class="form-label required" for="generate-building">{{ __('default.building') }}</label>
                    <select name="building_id" id="generate-building" class="form-select form-select-solid" disabled>
                        <option value="">{{ __('room_owners.select_building') }}</option>
                        @foreach($buildings as $building)
                            <option value="{{ $building->id }}" data-property-id="{{ $building->property_id }}"
                                @selected(old('building_id') === $building->id)>
                                {{ $building->name }} ({{ $building->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('building_id')
                    <div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                </div>
                <div id="charge-target-unit" class="mb-5 d-none">
                    <label class="form-label required" for="generate-unit">{{ __('default.unit') }}</label>
                    <select name="unit_id" id="generate-unit" class="form-select form-select-solid" disabled>
                        <option value="">{{ __('room_owners.select_unit') }}</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" data-property-id="{{ $unit->property_id }}"
                                data-building-id="{{ $unit->building_id }}" @selected(old('unit_id') === $unit->id)>
                                {{ $unit->code }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit_id')
                    <div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="mb-5">
                    <label class="form-label" for="generate-override-amount">Override Amount</label>
                    <input type="number" name="override_amount" id="generate-override-amount"
                        value="{{ old('override_amount') }}" min="0.01" step="0.01"
                        class="form-control form-control-solid" placeholder="Use default amount">
                    <div class="text-muted fs-7 mt-2">Optional final amount for each generated charge. Leave blank to use the active lease rent for Monthly Rent, or the charge type amount and basis for other charges. The final amount must be greater than zero.</div>
                    @error('override_amount')
                    <div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                </div>
                <label class="form-label required">Charge
                    Types to Generate</label>
                <div id="charge-type-options">
                    @foreach($chargeTypes as $chargeType)<label data-charge-type-option
                        data-property-id="{{ $chargeType->property_id }}"
                        class="form-check form-check-custom form-check-solid d-flex align-items-center border-bottom py-3 d-none"><input
                            class="form-check-input me-3" type="checkbox" name="charge_type_ids[]"
                            value="{{ $chargeType->id }}" @checked(!old('charge_type_ids') || in_array($chargeType->id, old('charge_type_ids', []), true))><span
                            class="form-check-label flex-grow-1"><strong>{{ $chargeType->name }}</strong><span
                                class="d-block text-muted fs-7">{{ $chargeType->category === 'Rent' && $chargeType->frequency === \App\Enums\ChargeFrequencyEnum::MONTHLY ? 'Active lease rent' : formatMoney($chargeType->amount, 2) }} ·
                                {{ $chargeType->frequency->label() }}</span></span><span
                    class="badge badge-light-primary">{{ $chargeType->category }}</span></label>@endforeach
                    <div id="no-matching-charge-types" class="text-muted py-4">Choose an apply type to see matching
                        charge types.</div>
                </div>
                @error('charge_type_ids')
                <div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                <div class="alert alert-warning mt-5 mb-0">Monthly Rent charges use the active lease rent and are assigned to the tenant. Other charges are assigned to unit owners. Existing
                    charges for the same charge type and billing period are skipped.</div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light"
                    data-bs-dismiss="modal">{{ __('default.cancel') }}</button><button type="submit"
                    class="btn btn-primary"><i class="bi bi-lightning-charge"></i> Generate Charges</button></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buildingGroup = document.getElementById('charge-target-building');
            const unitGroup = document.getElementById('charge-target-unit');
            const applyType = document.getElementById('generate-apply-type');
            const property = document.getElementById('generate-property');
            const building = document.getElementById('generate-building');
            const unit = document.getElementById('generate-unit');
            const typeInputs = Array.from(document.querySelectorAll('input[name="charge_type_ids[]"]'));
            const typeOptions = Array.from(document.querySelectorAll('[data-charge-type-option]'));
            const noMatchingTypes = document.getElementById('no-matching-charge-types');

            const refreshUnits = () => {
                Array.from(unit.options).slice(1).forEach(option => {
                    option.hidden = !building.value || option.dataset.buildingId !== building.value;
                });
                if (unit.selectedOptions[0]?.hidden) unit.value = '';
                unit.disabled = unitGroup.classList.contains('d-none') || !building.value;
            };

            const refreshBuildings = () => {
                Array.from(building.options).slice(1).forEach(option => {
                    option.hidden = !property.value || option.dataset.propertyId !== property.value;
                });
                if (building.selectedOptions[0]?.hidden) building.value = '';
                building.disabled = buildingGroup.classList.contains('d-none') || !property.value;
                refreshUnits();
            };

            const refreshTargets = () => {
                const selectedType = applyType.value;
                const needsBuilding = ['building', 'selected_units'].includes(selectedType);
                const needsUnit = selectedType === 'selected_units';

                buildingGroup.classList.toggle('d-none', !needsBuilding);
                unitGroup.classList.toggle('d-none', !needsUnit);
                building.required = needsBuilding;
                unit.required = needsUnit;

                let matchingCount = 0;
                typeOptions.forEach(option => {
                    const matches = Boolean(property.value)
                        && Boolean(selectedType)
                        && (!option.dataset.propertyId || option.dataset.propertyId === property.value);
                    option.classList.toggle('d-none', !matches);
                    option.querySelector('input').disabled = !matches;
                    if (matches) matchingCount++;
                });
                noMatchingTypes.textContent = selectedType
                    ? 'No active charge types are configured for this property.'
                    : 'Choose a property and apply type to see matching charge types.';
                noMatchingTypes.classList.toggle('d-none', matchingCount > 0);
                refreshBuildings();
            };

            applyType.addEventListener('change', refreshTargets);
            property.addEventListener('change', refreshTargets);
            building.addEventListener('change', refreshUnits);
            refreshTargets();

            @if($errors->hasAny(['override_amount', 'billing_month', 'apply_type', 'charge_type_ids', 'property_id', 'building_id', 'unit_id']))
                bootstrap.Modal.getOrCreateInstance(document.getElementById('generate-charges-modal')).show();
            @endif
    });
    </script>
@endpush
