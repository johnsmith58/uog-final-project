@extends('layouts.master')
@section('title', __('default.dashboard'))
@section('breadcrumb', __('default.admin_dashboard'))
@section('breadcrumb-info', __('default.admin_dashboard'))
@section('content')
    @php
        $currency = config('system.currency', '฿');
        $occupancyRate = $dashboard['totalUnits'] ? round(($dashboard['occupiedUnits'] / $dashboard['totalUnits']) * 100) : 0;
        $maintenanceStyles = ['pending' => 'warning', 'assigned' => 'secondary', 'in_progress' => 'primary'];
        $invoiceStyles = ['verified' => 'success', 'pending' => 'warning', 'rejected' => 'danger'];
    @endphp
    <div class="container">
        <div class="row g-2 mb-2">
            <div class="col-md-6 col-xl-4 mb-2">
                <div class="card h-100">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase font-medium fs-7">{{ __('default.total_units') }}</div>
                            <div class="fs-2 fw-bold mt-2">{{ $dashboard['totalUnits'] }}</div>
                            <div class="text-muted fs-7">{{ $dashboard['occupiedUnits'] }} {{ __('default.occupied') }}</div>
                        </div>
                        <div class="symbol symbol-50px"><span class="symbol-label bg-light-primary"><i class="bi bi-grid-3x3-gap-fill fs-2 text-primary"></i></span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4 mb-2">
                <div class="card h-100">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase font-medium fs-7">{{ __('default.occupancy_rate') }}</div>
                            <div class="fs-2 fw-bold text-primary mt-2">{{ $occupancyRate }}%</div>
                            <div class="text-muted fs-7">{{ $dashboard['availableUnits'] }} {{ __('default.available') }}</div>
                        </div>
                        <div class="symbol symbol-50px"><span class="symbol-label bg-light-info"><i class="bi bi-pie-chart-fill fs-2 text-info"></i></span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4 mb-2">
                <div class="card h-100">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase font-medium fs-7">{{ __('default.revenue_collected') }}</div>
                            <div class="fs-2 fw-bold text-success mt-2">
                                {{ $currency }}{{ number_format($dashboard['revenueCollected']) }}</div>
                            <div class="text-muted fs-7">{{ __('default.this_month') }}</div>
                        </div>
                        <div class="symbol symbol-50px"><span class="symbol-label bg-light-success"><i class="bi bi-cash-stack fs-2 text-success"></i></span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4 mb-2">
                <div class="card h-100">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase font-medium fs-7">{{ __('default.pending_payments') }}</div>
                            <div class="fs-2 fw-bold text-warning mt-2">
                                {{ $currency }}{{ number_format($dashboard['pendingPayments']) }}</div>
                            <div class="text-muted fs-7">{{ $dashboard['overduePayments'] }} {{ __('default.overdue') }}</div>
                        </div>
                        <div class="symbol symbol-50px"><span class="symbol-label bg-light-warning"><i class="bi bi-hourglass-split fs-2 text-warning"></i></span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4 mb-2">
                <div class="card h-100">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase font-medium fs-7">{{ __('default.properties') }}</div>
                            <div class="fs-2 fw-bold mt-2">{{ $dashboard['propertyCount'] }}</div>
                            <div class="text-muted fs-7">{{ $dashboard['buildingCount'] }} {{ __('default.buildings') }}</div>
                        </div>
                        <div class="symbol symbol-50px"><span class="symbol-label bg-light-primary"><i class="bi bi-buildings-fill fs-2 text-primary"></i></span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4 mb-2">
                <div class="card h-100">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase font-medium fs-7">{{ __('default.open_maintenance') }}</div>
                            <div class="fs-2 fw-bold text-danger mt-2">{{ $dashboard['openMaintenanceCount'] }}</div>
                            <div class="text-muted fs-7">{{ $dashboard['urgentMaintenanceCount'] }} {{ __('default.urgent') }}
                            </div>
                        </div>
                        <div class="symbol symbol-50px"><span class="symbol-label bg-light-danger"><i class="bi bi-tools fs-2 text-danger"></i></span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-2 mb-2">
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Open Maintenance Requests</h3>
                        <div class="card-toolbar text-muted">{{ $dashboard['openMaintenanceCount'] }} open</div>
                    </div>
                    <div class="card-body">@forelse($maintenanceRequests as $request)
                        <div class="d-flex justify-content-between align-items-center p-4 mb-3 bg-light rounded">
                            <div>
                                <div class="fw-bold">{{ $request->title }}</div>
                                <div class="text-muted fs-7">{{ $request->unit?->code ?? '—' }} ·
                                    {{ $request->request_date?->format('d M Y') }}</div>
                            </div><span
                                class="badge badge-light-{{ $maintenanceStyles[$request->status->value] ?? 'secondary' }}">{{ $request->status->label() }}</span>
                    </div>@empty<div class="text-center text-muted py-10">{{ __('default.no_open_maintenance_requests') }}</div>@endforelse
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('default.recent_invoices') }}</h3>
                    </div>
                    <div class="card-body">@forelse($recentInvoices as $invoice)
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <div>
                                <div class="fw-bold">{{ $invoice->unit?->code ?? '—' }}</div>
                                <div class="text-muted fs-7">
                                    {{ $invoice->payment?->charge?->title ?? $invoice->invoice_no }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">{{ $currency }}{{ number_format($invoice->amount) }}</div><span
                                    class="badge badge-light-{{ $invoiceStyles[$invoice->payment?->status?->value] ?? 'secondary' }}">{{ $invoice->payment?->status?->label() ?? 'Pending' }}</span>
                            </div>
                    </div>@empty<div class="text-center text-muted py-10">{{ __('default.no_invoices_found') }}</div>@endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('default.property_overview') }}</h3>
            </div>
            <div class="card-body">
                <div class="row g-5 m-0">
                    @forelse($properties as $property)@php $propertyTotal = $property->units->count();
                            $propertyOccupied = $property->units->where('unit_status', \App\Enums\UnitStatusEnum::Occupied)->count();
                        $propertyRate = $propertyTotal ? round($propertyOccupied / $propertyTotal * 100) : 0; @endphp
                        <div class="col-md-6 col-xl-4">
                            <div class="border rounded p-5">
                                <div class="fw-bold fs-5">{{ $property->name }}</div>
                                <div class="text-muted fs-7 mb-4">{{ $propertyOccupied }} occupied · {{ $propertyTotal }} units
                                </div>
                                <div class="d-flex justify-content-between fs-7 mb-2">
                                    <span>{{ __('default.occupancy') }}</span><span>{{ $propertyRate }}%</span></div>
                                <div class="progress h-8px">
                                    <div class="progress-bar bg-success" style="width:{{ $propertyRate }}%"></div>
                                </div>
                            </div>
                    </div>@empty<div class="text-center text-muted">{{ __('default.no_properties_found') }}</div>@endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
