@extends('layouts.master')

@section('title', __('default.financial_report'))
@section('breadcrumb', 'Reports')
@section('breadcrumb-info', __('default.financial_report'))

@section('content')
@php
    $currency = config('system.currency', '฿');
        $statusStyles = ['paid' => 'success', 'overdue' => 'danger', 'cancelled' => 'secondary', 'partially_paid' => 'info'];
@endphp
<div class="container">
    @include('admin.reports.navigation', ['active' => 'financial'])
    <div class="d-none">
        <div class="col-md-6 col-xl-2">
            <div class="card h-100 bg-primary text-white">
                <div class="card-body"><i class="bi bi-currency-dollar fs-3"></i>
                    <h4 class="mt-3 mb-1">Financial</h4><span class="fs-7">Revenue, invoices & payments</span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-2">
            <a href="{{ route('admin.reports.occupancy.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none">
                <div class="card-body"><i class="bi bi-house text-primary fs-3"></i>
                    <h5 class="mt-3 text-gray-900">Occupancy</h5><span class="text-muted fs-7">Unit & building occupancy</span>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-2">
            <a href="{{ route('admin.reports.lease.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none">
                <div class="card-body"><i class="bi bi-file-earmark-text text-primary fs-3"></i>
                    <h5 class="mt-3 text-gray-900">Lease</h5><span class="text-muted fs-7">Lease status & expiry</span>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-2">
            <a href="{{ route('admin.reports.maintenance.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none">
                <div class="card-body"><i class="bi bi-tools text-primary fs-3"></i>
                    <h5 class="mt-3 text-gray-900">Maintenance</h5><span class="text-muted fs-7">Requests by status</span>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-2">
            <a href="{{ route('admin.reports.tenants.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none">
                <div class="card-body"><i class="bi bi-people text-primary fs-3"></i>
                    <h5 class="mt-3 text-gray-900">Tenants</h5><span class="text-muted fs-7">Tenant demographics & rent</span>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-2">
            <a href="{{ route('admin.reports.owner-portfolio.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none">
                <div class="card-body"><i class="bi bi-building text-primary fs-3"></i>
                    <h5 class="mt-3 text-gray-900">Owner Portfolio</h5><span class="text-muted fs-7">Owner-wise unit & revenue</span>
                </div>
            </a>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-6 gap-3">
        <h3 class="mb-0">{{ __('default.financial_report') }}</h3>
        <form method="GET" action="{{ route('admin.reports.financial.index', request()->only('property_id', 'start_date', 'end_date')) }}"
            class="d-flex flex-wrap align-items-center gap-2">@include('admin.reports.property-filter')<input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                class="form-control form-control-solid"><input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="form-control form-control-solid"><button class="btn btn-light-primary"><i
                    class="bi bi-arrow-clockwise"></i>{{ __('default.refresh') }}</button></form>
    </div>

    <div class="row g-5 mb-7">
        <div class="col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted fs-7">{{ __('default.total_billed') }}</div>
                    <div class="fs-2 fw-bold mt-2">{{ $currency }}{{ number_format($summary['total_billed'], 2) }}</div>
                    <div class="text-muted fs-7">All charges this month</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted fs-7">{{ __('default.collected') }}</div>
                    <div class="fs-2 fw-bold text-success mt-2">
                        {{ $currency }}{{ number_format($summary['collected'], 2) }}</div>
                    <div class="text-muted fs-7">
                        {{ $summary['total_billed'] ? round(($summary['collected'] / $summary['total_billed']) * 100) : 0 }}%
                        collection rate</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted fs-7">{{ __('default.pending') }}</div>
                    <div class="fs-2 fw-bold text-warning mt-2">
                        {{ $currency }}{{ number_format($summary['pending'], 2) }}</div>
                    <div class="text-muted fs-7">Outstanding balance</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted fs-7">{{ __('default.overdue') }}</div>
                    <div class="fs-2 fw-bold text-danger mt-2">
                        {{ $currency }}{{ number_format($summary['overdue'], 2) }}</div>
                    <div class="text-muted fs-7">Past-due balance</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-5 mb-7">
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">{{ __('default.monthly_revenue_trend') }} ({{ $month->year }})</h3>
                </div>
                <div class="card-body"><div style="height: 280px"><canvas id="monthly-revenue-chart"></canvas></div></div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">{{ __('default.revenue_by_type') }}</h3>
                </div>
                <div class="card-body"><div style="height: 280px"><canvas id="revenue-by-type-chart"></canvas></div></div>
            </div>
        </div>
    </div>

    <div class="card mb-7">
        <div class="card-header">
            <h3 class="card-title">{{ __('default.revenue_by_property') }}</h3>
        </div>
        <div class="card-body"><div style="height: 250px"><canvas id="revenue-by-property-chart"></canvas></div></div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('default.invoice_detail_report') }}</h3>
        </div>
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle gy-4 mb-0">
                <thead class="text-uppercase text-gray-600 fw-semibold bg-light">
                    <tr>
                        <th class="ps-5">Invoice ID</th>
                        <th>Description</th>
                        <th>Unit</th>
                        <th>{{ __('default.type') }}</th>
                        <th>{{ __('default.amount') }}</th>
                        <th>{{ __('default.due_date') }}</th>
                        <th>{{ __('default.status') }}</th>
                        <th>Paid Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoiceRows as $charge)@php($payment = $charge->payments->firstWhere('status', App\Enums\PaymentStatusEnum::VERIFIED))@php($invoice = $payment?->invoice)
                    <tr>
                        <td class="ps-5 fw-bold">{{ $invoice?->invoice_no ?? $charge->charge_no }}</td>
                        <td>{{ $charge->title }}</td>
                        <td>{{ $charge->unit?->code }}</td>
                        <td><span class="badge badge-light-primary">{{ $charge->chargeType?->name }}</span></td>
                        <td class="fw-bold">{{ $currency }}{{ number_format($charge->amount, 2) }}</td>
                        <td>{{ $charge->due_date?->format('d M Y') }}</td>
                        <td><span
                                class="badge badge-light-{{ $statusStyles[$charge->status->value] ?? 'warning' }}">{{ $charge->status->label() }}</span>
                        </td>
                        <td>{{ $payment?->paid_at?->format('d M Y') ?? '—' }}</td>
                    </tr>@empty<tr>
                        <td colspan="8" class="text-center py-10 text-muted">No charges found for this month.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>@if($invoiceRows->hasPages())
        <div class="card-body">{{ $invoiceRows->links('pagination::bootstrap-4') }}</div>@endif
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
    <script>
        const currency = @json($currency);
        const money = (value) => `${currency}${Number(value).toLocaleString(undefined, { maximumFractionDigits: 2 })}`;
        const trend = @json($monthlyTrend->values());
        const byType = @json($revenueByType);
        const byProperty = @json($revenueByProperty);
        const colors = ['#3699FF', '#7239EA', '#50CD89', '#F6C000', '#F1416C', '#009EF7'];

        new Chart(document.getElementById('monthly-revenue-chart'), {
            type: 'line',
            data: {
                labels: trend.map(item => item.label),
                datasets: [{
                    label: 'Billed Revenue',
                    data: trend.map(item => item.billed),
                    borderColor: '#009EF7',
                    backgroundColor: 'rgba(0, 158, 247, .12)',
                    fill: true,
                    tension: .35,
                    pointRadius: 3,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { tooltip: { callbacks: { label: context => money(context.raw) } } },
                scales: { y: { beginAtZero: true, ticks: { callback: value => money(value) } } },
            },
        });

        new Chart(document.getElementById('revenue-by-type-chart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(byType),
                datasets: [{ data: Object.values(byType), backgroundColor: colors, borderWidth: 3, borderColor: '#fff' }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: context => `${context.label}: ${money(context.raw)}` } } },
            },
        });

        new Chart(document.getElementById('revenue-by-property-chart'), {
            type: 'bar',
            data: {
                labels: Object.keys(byProperty),
                datasets: [
                    { label: 'Billed', data: Object.values(byProperty).map(item => item.billed), backgroundColor: '#E1E9F5' },
                    { label: 'Collected', data: Object.values(byProperty).map(item => item.collected), backgroundColor: '#009EF7' },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { tooltip: { callbacks: { label: context => `${context.dataset.label}: ${money(context.raw)}` } } },
                scales: { y: { beginAtZero: true, ticks: { callback: value => money(value) } } },
            },
        });
    </script>
@endpush
