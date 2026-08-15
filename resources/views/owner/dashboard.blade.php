@extends('layouts.master')
@section('title', __('portal.owner_portal'))
@section('breadcrumb', __('portal.owner_portal'))
@section('breadcrumb-info', __('portal.overview'))
@section('content')
    @php $currency = config('system.currency', '฿');
    $statusStyles = ['pending' => 'warning', 'assigned' => 'secondary', 'in_progress' => 'primary']; @endphp
    <div class="container">
        <div class="mb-7">
            <h2>{{ __('portal.welcome_back', ['name' => $owner->name]) }}</h2><span
                class="text-muted">{{ __('portal.portfolio_overview') }}</span>
        </div>
        <div class="row g-2 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted fs-7 text-uppercase">{{ __('portal.units_owned') }}</div>
                        <div class="fs-2 fw-bold">{{ $stats['units'] }}</div>
                        <div class="text-muted fs-7">{{ __('portal.occupied', ['count' => $stats['occupied']]) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted fs-7 text-uppercase">{{ __('portal.active_tenants') }}</div>
                        <div class="fs-2 fw-bold text-success">{{ $stats['tenants'] }}</div>
                        <div class="text-muted fs-7">{{ __('portal.current_residents') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted fs-7 text-uppercase">{{ __('portal.income_collected') }}</div>
                        <div class="fs-2 fw-bold text-success">{{ $currency }}{{ number_format($stats['income']) }}</div>
                        <div class="text-muted fs-7">{{ __('portal.this_month') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted fs-7 text-uppercase">{{ __('portal.pending_payments') }}</div>
                        <div class="fs-2 fw-bold text-warning">{{ $stats['pending'] }}</div>
                        <div class="text-muted fs-7">
                            {{ __('portal.amount_due', ['amount' => $currency . number_format($stats['amountDue'])]) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-2">
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('portal.units_quick_view') }}</h3>
                    </div>
                    <div class="card-body">@forelse($ownerships as $ownership)
                        <div class="d-flex justify-content-between align-items-center p-4 mb-3 bg-light rounded">
                            <div>
                                <div class="fw-bold">{{ $ownership->unit?->code }}</div>
                                <div class="text-muted fs-7">{{ $ownership->unit?->building?->name }} ·
                                    {{ $ownership->unit?->unit_type?->label() }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">
                                    {{ __('portal.per_month', ['amount' => $currency . number_format($ownership->unit?->monthly_price)]) }}
                                </div><span
                                    class="badge badge-light-{{ $ownership->unit?->unit_status === \App\Enums\UnitStatusEnum::Occupied ? 'success' : 'primary' }}">{{ $ownership->unit?->unit_status?->label() }}</span>
                            </div>
                    </div>@empty<div class="text-muted text-center py-10">{{ __('portal.no_units') }}</div>@endforelse
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card mb-2">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('portal.pending_payments') }} ({{ $stats['pending'] }})</h3>
                    </div>
                    <div class="card-body">@forelse($pendingCharges as $charge)
                        <div class="d-flex justify-content-between border-bottom py-3">
                            <div>
                                <div class="fw-bold">{{ $charge->title }}</div>
                                <div class="text-muted fs-7">{{ $charge->unit?->code }} ·
                                    {{ __('portal.due', ['date' => $charge->due_date?->format('d M Y') ?? '—']) }}</div>
                            </div>
                            <div class="text-end fw-bold text-warning">
                                {{ $currency }}{{ number_format($charge->balance_amount) }}</div>
                    </div>@empty<div class="text-muted text-center py-5">{{ __('portal.no_pending_payments') }}</div>
                        @endforelse
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('portal.open_maintenance') }}</h3>
                    </div>
                    <div class="card-body">@forelse($maintenance as $request)
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <div>
                                <div class="fw-bold">{{ $request->title }}</div>
                                <div class="text-muted fs-7">{{ $request->unit?->code }}</div>
                            </div><span
                                class="badge badge-light-{{ $statusStyles[$request->status->value] ?? 'secondary' }}">{{ $request->status->label() }}</span>
                    </div>@empty<div class="text-muted text-center py-5">{{ __('portal.no_open_maintenance') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection