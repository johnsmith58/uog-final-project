@extends('layouts.master')

@section('title', __('default.lease_report'))
@section('breadcrumb', 'Reports')
@section('breadcrumb-info', __('default.lease_report'))

@section('content')
    @php
        $currency = config('system.currency', '฿');
        $expiringSoon = $expiryPipeline['≤ 30 days'];
        $expiringLater = $expiryPipeline['31–60 days'];
        $statusColors = ['Active' => '#50CD89', 'Pending' => '#F6C000', 'Expired' => '#6E7D96', 'Terminated' => '#F1416C'];
        $statusStyles = ['active' => 'success', 'pending' => 'warning', 'expired' => 'secondary', 'terminated' => 'danger'];
    @endphp

    <div class="container">
        @include('admin.reports.navigation', ['active' => 'lease'])
        <div class="d-none">
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.financial.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-currency-dollar text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.financial') }}</h5><span class="text-muted fs-7">{{ __('default.financial_tab_description') }}</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.occupancy.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-house text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.occupancy') }}</h5><span class="text-muted fs-7">{{ __('default.occupancy_tab_description') }}</span></div></a></div>
            <div class="col-md-6 col-xl-2"><div class="card h-100 bg-primary text-white"><div class="card-body"><i class="bi bi-file-earmark-text fs-3"></i><h5 class="mt-3">{{ __('default.lease') }}</h5><span class="fs-7">{{ __('default.lease_tab_description') }}</span></div></div></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.maintenance.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-tools text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.maintenance') }}</h5><span class="text-muted fs-7">{{ __('default.maintenance_tab_description') }}</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.tenants.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-people text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.tenants') }}</h5><span class="text-muted fs-7">{{ __('default.tenants_tab_description') }}</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.owner-portfolio.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-building text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.owner_portfolio') }}</h5><span class="text-muted fs-7">{{ __('default.owner_portfolio_tab_description') }}</span></div></a></div>
        </div>

        <x-report-filter-card :title="__('default.lease_report')" subtitle="Review lease status and the upcoming expiry pipeline"
            icon="bi-file-earmark-text" :route="route('admin.reports.lease.index')" :start-date="$startDate"
            :end-date="$endDate" :report-properties="$reportProperties" :selected-property-id="$selectedPropertyId" />

        <div class="row g-2 mb-4">
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.active_leases') }}</div><div class="fs-2 fw-bold text-success mt-2">{{ $activeLeases->count() }}</div><div class="text-muted fs-7">{{ __('ui.currently_running') }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.expiring_within_30_days') }}</div><div class="fs-2 fw-bold text-danger mt-2">{{ $expiringSoon }}</div><div class="text-muted fs-7">{{ __('ui.needs_immediate_attention') }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.expiring_within_60_days') }}</div><div class="fs-2 fw-bold text-warning mt-2">{{ $expiringLater }}</div><div class="text-muted fs-7">{{ __('ui.plan_renewals') }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.total_deposit_held') }}</div><div class="fs-2 fw-bold text-primary mt-2">{{ $currency }}{{ number_format($activeLeases->sum('security_deposit_fee')) }}</div><div class="text-muted fs-7">{{ __('ui.active_lease_deposits') }}</div></div></div></div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-xl-4"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.lease_status_distribution') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="lease-status-chart"></canvas></div></div></div></div>
            <div class="col-xl-8"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.lease_expiry_pipeline') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="lease-expiry-chart"></canvas></div></div></div></div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ __('default.lease_register') }}</h3><div class="card-toolbar text-muted">{{ $registerLeases->total() }} total leases</div></div>
            <div class="table-responsive">
                <table class="table table-row-bordered align-middle gy-4 mb-0 gy-7 gs-7">
                    <thead class="text-uppercase text-gray-600 fw-semibold bg-light">
                        <tr><th class="ps-5">Lease ID</th><th>{{ __('default.unit') }}</th><th>{{ __('default.tenant') }}</th><th>{{ __('default.start_date') }}</th><th>{{ __('default.end_date') }}</th><th>{{ __('portal.monthly_rent') }}</th><th>Deposit</th><th>{{ __('default.days_left') }}</th><th>{{ __('default.status') }}</th></tr></thead><tbody>
                @forelse($registerLeases as $lease)
                    @php $daysLeft = $lease->end_date ? $asOfDate->diffInDays($lease->end_date, false) : null; @endphp
                    <tr><td class="ps-5"><a href="{{ route('admin.leases.show', $lease) }}">{{ str($lease->id)->limit(8, '') }}</a></td><td class="fw-bold">{{ $lease->unit?->code ?? '—' }}</td><td>{{ $lease->tenant?->name ?? '—' }}</td><td>{{ $lease->start_date?->format('d M Y') ?? '—' }}</td><td class="{{ $daysLeft !== null && $daysLeft < 0 ? 'text-danger fw-bold' : '' }}">{{ $lease->end_date?->format('d M Y') ?? '—' }}</td><td>{{ $currency }}{{ number_format($lease->montly_rent_fee) }}</td><td>{{ $currency }}{{ number_format($lease->security_deposit_fee) }}</td><td>@if($daysLeft === null)—@elseif($daysLeft < 0)<span class="text-danger fw-bold">{{ __('portal.expired') }}</span>@else {{ $daysLeft }} days @endif</td><td><span class="badge badge-light-{{ $statusStyles[$lease->lease_status->value] ?? 'secondary' }}">{{ $lease->lease_status->label() }}</span></td></tr>
                @empty
                    <tr><td colspan="9" class="text-center py-10 text-muted">{{ __('ui.no_leases_found') }}</td></tr>
                @endforelse
            </tbody></table></div>
            @if($registerLeases->hasPages())<div class="card-footer">{{ $registerLeases->links() }}</div>@endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
    <script>
        const leaseStatusData = @json($statusData);
        const leaseExpiryData = @json($expiryPipeline);
        const leaseChartOptions = { responsive: true, maintainAspectRatio: false };
        const statusColors = @json($statusColors);

        new Chart(document.getElementById('lease-status-chart'), { type: 'doughnut', data: { labels: Object.keys(leaseStatusData), datasets: [{ data: Object.values(leaseStatusData), backgroundColor: Object.keys(leaseStatusData).map(label => statusColors[label]), borderColor: '#fff', borderWidth: 3 }] }, options: { ...leaseChartOptions, plugins: { legend: { position: 'bottom' } } } });
        new Chart(document.getElementById('lease-expiry-chart'), { type: 'bar', data: { labels: Object.keys(leaseExpiryData), datasets: [{ label: 'Active leases', data: Object.values(leaseExpiryData), backgroundColor: ['#F1416C', '#F6C000', '#009EF7', '#50CD89'], borderRadius: 5, maxBarThickness: 56 }] }, options: { ...leaseChartOptions, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } } });
    </script>
@endpush
