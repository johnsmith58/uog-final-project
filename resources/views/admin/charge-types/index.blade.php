@extends('layouts.master')

@section('title', __('default.charge_types'))
@section('breadcrumb', __('default.charge_types'))
@section('breadcrumb-info', __('default.charge_types'))

@section('content')
    <div class="container">

        <div class="nav nav-pills mb-7">
            <a class="btn btn-sm btn-primary"
                href="{{ route('admin.charge-types.index') }}">{{ __('default.charge_types') }}</a>
            <a class="btn btn-sm btn-light ms-2"
                href="{{ route('admin.generated-charges.index') }}">{{ __('default.generated_charges') }}</a>
            <a class="btn btn-sm btn-light ms-2"
                href="{{ route('admin.payment-review.index') }}">{{ __('default.payment_review') }}</a>
        </div>

        <div class="card mb-7">
            <div class="card-body py-5">
                <div class="text-uppercase fw-bold text-gray-600 fs-7 mb-3">Charge Payment Flow</div>
                <div class="d-flex flex-wrap gap-3">
                    <span class="badge badge-light-primary fs-7 p-3">1. Charge Types Define
                        templates</span>
                    <span class="badge badge-light-warning fs-7 p-3">2. Auto-Generate Create charges per
                        period</span>
                    <span class="badge badge-light-info fs-7 p-3">3. Owner Pays Payment and
                        evidence</span>
                    <span class="badge badge-light-success fs-7 p-3">4. Invoice Created Formal record
                        issued</span>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-5">
            <form method="GET" class="d-flex align-items-center gap-2">
                <select name="property_id" class="form-select form-select-solid min-w-200px" data-control="select2"
                    data-placeholder="{{ __('notifications.all_properties') }}" data-width="220px" onchange="this.form.submit()">
                    <option value="">{{ __('notifications.all_properties') }}</option>
                    @foreach ($properties as $property)
                        <option value="{{ $property->id }}" @selected(request('property_id') === $property->id)>
                            {{ $property->name }}
                    </option>@endforeach
                </select>
                <span class="text-muted text-nowrap">{{ $chargeTypes->total() }} configured</span>
            </form>
            <button type="button" class="btn btn-light-primary" data-bs-toggle="modal"
                data-bs-target="#add-charge-type-modal"><i
                    class="bi bi-plus-lg"></i>{{ __('default.add_charge_type') }}</button>
        </div>

        @forelse ($chargeTypes as $chargeType)
            <div class="card mb-4 shadow-sm">
                <div class="card-body d-flex align-items-center gap-4 py-5">
                    <div class="symbol symbol-50px"><span class="symbol-label bg-light-primary"><i
                                class="bi bi-cash-stack text-primary fs-2"></i></span></div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <h4 class="mb-0">{{ $chargeType->name }}</h4><span
                                class="badge badge-light-info">{{ $chargeType->property?->name ?? 'All properties' }}</span><span
                                class="badge badge-light-primary">{{ $chargeType->category }}</span>@if (!$chargeType->is_active)<span
                                class="badge badge-light-secondary">{{ __('default.inactive') }}</span>@endif
                        </div>
                        <div class="text-muted mt-1">{{ $chargeType->description ?: 'No description provided.' }}</div>
                        <div class="d-flex flex-wrap gap-4 mt-3 fs-7">
                            <span><strong>{{ config('system.currency', '฿') }}{{ number_format($chargeType->amount, 2) }}</strong>
                                ·
                                {{ $chargeType->frequency->label() }}</span><span>{{ $chargeType->basis->label() }}</span><span>{{ $chargeType->applies_to->label() }}</span><span>{{ $chargeType->charges_count }}
                                {{ __('default.generated_charges') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center py-12 text-muted">No charge types configured.</div>
            </div>
        @endforelse

        @if ($chargeTypes->hasPages())
        <div class="d-flex justify-content-end mt-6">{{ $chargeTypes->links('pagination::bootstrap-4') }}</div>@endif
    </div>

    <div class="modal fade" id="add-charge-type-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('admin.charge-types.store') }}">
                @csrf
                <div class="modal-header">
                    <h3 class="modal-title">{{ __('default.add_charge_type') }}</h3><button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-12 mb-2">
                            <label class="form-label required">{{ __('default.property') }}</label>
                            <select class="form-select form-select-solid" name="property_id" required
                                data-control="select2">
                                <option value="">{{ __('notifications.select_property') }}</option>
                                @foreach ($properties as $property)
                                    <option value="{{ $property->id }}" @selected(old('property_id') === $property->id)>
                                        {{ $property->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label required">{{ __('default.charge_name') }}</label>
                            <input class="form-control form-control-solid" name="name" value="{{ old('name') }}"
                                placeholder="e.g. Monthly Parking Fee" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label required">{{ __('default.category') }}</label>
                            <select data-control="select2" class="form-select form-select-solid" name="category" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-2"><label
                                class="form-label required">{{ __('default.frequency') }}</label><select
                                class="form-select form-select-solid" name="frequency" data-control="select2"
                                required>@foreach ($frequencies as $frequency)
                                <option value="{{ $frequency->value }}">{{ $frequency->label() }}</option>@endforeach
                            </select></div>
                        <div class="col-md-6 mb-2"><label class="form-label required">{{ __('default.amount') }}
                                ({{ config('system.currency', '฿') }})</label><input type="number" min="0" step="0.01"
                                class="form-control form-control-solid" name="amount" value="{{ old('amount') }}" required>
                        </div>
                        <div class="col-md-6 mb-2"><label class="form-label required">{{ __('default.basis') }}</label><select
                                class="form-select form-select-solid" data-control="select2" name="basis"
                                required>@foreach ($bases as $basis)
                                <option value="{{ $basis->value }}">{{ $basis->label() }}</option>@endforeach
                            </select></div>
                        <div class="col-12 mb-2"><label class="form-label required">{{ __('default.applies_to') }}</label><select
                                class="form-select form-select-solid" name="applies_to" data-control="select2"
                                required>@foreach ($appliesToOptions as $appliesTo)
                                <option value="{{ $appliesTo->value }}">{{ $appliesTo->label() }}</option>@endforeach
                            </select></div>
                        <div class="col-12"><label class="form-label">{{ __('default.description') }}</label><textarea
                                class="form-control form-control-solid" name="description" rows="3"
                                placeholder="Brief description of this charge">{{ old('description') }}</textarea></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">{{ __('default.cancel') }}</button><button class="btn btn-primary"
                        type="submit">{{ __('default.add_charge_type') }}</button></div>
            </form>
        </div>
    </div>
@endsection