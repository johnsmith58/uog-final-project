@extends('layouts.master')
@section('title', __('portal.tenant_portal'))
@section('breadcrumb', __('portal.tenant_portal'))
@section('breadcrumb-info', __('portal.overview'))
@section('content')
    @php $currency = config('system.currency', '฿');
    $days = $lease?->end_date ? now()->diffInDays($lease->end_date, false) : null; @endphp
    <div class="container"><x-tenant-portal-menu />
        <h2 class="mb-6">{{ __('portal.hello', ['name' => $tenant->name]) }}</h2>
        @if($lease)
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-uppercase fs-7">{{ __('portal.your_unit') }}</div>
                            <div class="fs-1 fw-bold">{{ $lease->unit?->code }}</div>
                            <div>{{ $lease->unit?->property?->name }} — {{ $lease->unit?->building?->name }} ·
                                {{ __('portal.floor') }} {{ $lease->unit?->floor }}</div>
                        </div>
                        <div class="text-end">
                            <div class="text-uppercase fs-7">{{ __('portal.monthly_rent') }}</div>
                            <div class="fs-2 fw-bold">{{ $currency }}{{ number_format($lease->montly_rent_fee) }}</div>
                        </div>
                    </div>
                    <div class="row mt-5 border-top pt-4">
                        <div class="col-md-4">{{ __('portal.type') }}<br><b>{{ $lease->unit?->unit_type?->label() }}</b></div>
                        <div class="col-md-4">{{ __('portal.area') }}<br><b>{{ $lease->unit?->area }} m²</b></div>
                        <div class="col-md-4">{{ __('portal.lease_ends') }}<br><b>{{ $lease->end_date?->format('d M Y') }}</b>
                        </div>
                    </div>
                </div>
        </div>@else<div class="alert alert-info">{{ __('portal.no_active_lease') }}</div>@endif
        <div class="row g-2 mb-2">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted text-uppercase fs-7">{{ __('portal.lease_remaining') }}</div>
                        <div class="fs-2 fw-bold {{ $days !== null && $days < 0 ? 'text-danger' : 'text-primary' }}">
                            {{ $days === null ? '—' : ($days < 0 ? __('portal.expired') : __('portal.days', ['count' => $days])) }}
                        </div>
                        <div class="text-muted fs-7">
                            {{ __('portal.until', ['date' => $lease?->end_date?->format('d M Y') ?? '—']) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted text-uppercase fs-7">{{ __('portal.pending_payment') }}</div>
                        <div class="fs-2 fw-bold {{ $pendingCharges->isEmpty() ? 'text-success' : 'text-warning' }}">
                            {{ $pendingCharges->isEmpty() ? __('portal.all_clear') : $currency . number_format($pendingCharges->sum('balance_amount')) }}
                        </div>
                        <div class="text-muted fs-7">
                            {{ __('portal.outstanding_charges', ['count' => $pendingCharges->count()]) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted text-uppercase fs-7">{{ __('portal.open_requests') }}</div>
                        <div class="fs-2 fw-bold text-warning">{{ $openRequests }}</div>
                        <div class="text-muted fs-7">{{ __('portal.maintenance_requests') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('portal.lease_property_contact') }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-muted fs-7">{{ strtoupper(__('portal.unit_owner')) }}</div>
                        <div class="bg-light rounded p-4 mt-2"><b>{{ $owner?->name ?? '—' }}</b><br><span
                                class="text-muted">{{ $owner?->phone_number ?? '—' }}</span></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted fs-7">{{ strtoupper(__('portal.property_management')) }}</div>
                        <div class="bg-light rounded p-4 mt-2"><b>{{ __('portal.management_office') }}</b><br><span
                                class="text-muted">{{ __('portal.office_hours') }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection