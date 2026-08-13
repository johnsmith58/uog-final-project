@extends('layouts.master')

@section('title', __('default.occupancy_report'))
@section('breadcrumb', 'Reports')
@section('breadcrumb-info', __('default.occupancy_report'))

@section('content')
    @php
        $rate = $totalUnits ? round(($occupied / $totalUnits) * 100) : 0;
    @endphp
    <div class="container">
        <div class="row g-4 mb-7">
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.financial.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-currency-dollar text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Financial</h5><span class="text-muted fs-7">Revenue, invoices & payments</span></div></a></div>
            <div class="col-md-6 col-xl-2"><div class="card h-100 bg-primary text-white"><div class="card-body"><i class="bi bi-house-check fs-3"></i><h5 class="mt-3">Occupancy</h5><span class="fs-7">Unit & building occupancy rates</span></div></div></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.lease.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-file-earmark-text text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Lease</h5><span class="text-muted fs-7">Lease status & expiry pipeline</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.maintenance.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-tools text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Maintenance</h5><span class="text-muted fs-7">Requests by status & category</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.tenants.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-people text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Tenants</h5><span class="text-muted fs-7">Tenant demographics & rent</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.owner-portfolio.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-building text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Owner Portfolio</h5><span class="text-muted fs-7">Owner-wise unit & revenue data</span></div></a></div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-6 gap-3"><h3 class="mb-0">{{ __('default.occupancy_report') }}</h3><form method="GET" action="{{ route('admin.reports.occupancy.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="d-flex flex-wrap gap-2">@include('admin.reports.property-filter')<input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="form-control form-control-solid"><input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="form-control form-control-solid"><button class="btn btn-light-primary"><i class="bi bi-arrow-clockwise"></i>{{ __('default.refresh') }}</button></form></div>

        <div class="row g-5 mb-7">
            <div class="col-md-6 col-xl-3"><div class="card"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.total_units') }}</div><div class="fs-2 fw-bold mt-2">{{ $totalUnits }}</div><div class="text-muted fs-7">{{ $buildings->count() }} buildings</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.occupancy_rate') }}</div><div class="fs-2 fw-bold text-primary mt-2">{{ $rate }}%</div><div class="text-muted fs-7">{{ $occupied }} occupied</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.vacant_units') }}</div><div class="fs-2 fw-bold text-info mt-2">{{ $available }}</div><div class="text-muted fs-7">Ready to lease</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.under_maintenance') }}</div><div class="fs-2 fw-bold text-warning mt-2">{{ $maintenance }}</div><div class="text-muted fs-7">Unavailable</div></div></div></div>
        </div>

        <div class="row g-5 mb-7"><div class="col-xl-4"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.units_by_status') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="units-by-status-chart"></canvas></div></div></div></div><div class="col-xl-8"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.occupancy_rate_trend') }} ({{ $month->year }})</h3></div><div class="card-body"><div style="height:250px"><canvas id="occupancy-trend-chart"></canvas></div></div></div></div></div>

        <div class="card mb-7"><div class="card-header"><h3 class="card-title">{{ __('default.occupancy_by_unit_type') }}</h3></div><div class="card-body"><div style="height:260px"><canvas id="occupancy-by-type-chart"></canvas></div></div></div>

        <div class="card"><div class="card-header"><h3 class="card-title">{{ __('default.occupancy_by_building') }}</h3></div><div class="table-responsive"><table class="table table-row-bordered align-middle gy-4 mb-0"><thead class="text-uppercase text-gray-600 fw-semibold bg-light"><tr><th class="ps-5">Building</th><th>Property</th><th>Total Units</th><th>Occupied</th><th>Available</th><th>{{ __('default.occupancy_rate') }}</th></tr></thead><tbody>@forelse($buildings as $building)<tr><td class="ps-5 fw-bold">{{ $building['building'] }}</td><td>{{ $building['property'] }}</td><td>{{ $building['total'] }}</td><td class="text-success">{{ $building['occupied'] }}</td><td class="text-info">{{ $building['available'] }}</td><td><div class="d-flex align-items-center gap-3"><div class="progress flex-grow-1 h-8px"><div class="progress-bar bg-primary" style="width:{{ $building['rate'] }}%"></div></div><span class="fw-bold text-{{ $building['rate'] >= 80 ? 'success' : ($building['rate'] >= 60 ? 'warning' : 'danger') }}">{{ $building['rate'] }}%</span><span class="badge badge-light-{{ $building['rate'] >= 80 ? 'success' : ($building['rate'] >= 60 ? 'warning' : 'danger') }}">{{ $building['rate'] >= 80 ? 'Healthy' : ($building['rate'] >= 60 ? 'Moderate' : 'Low') }}</span></div></td></tr>@empty<tr><td colspan="6" class="text-center py-10 text-muted">No units found.</td></tr>@endforelse</tbody></table></div></div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
    <script>
        const statusData = @json($statusData);
        const trendData = @json($occupancyTrend->values());
        const unitTypeData = @json($unitTypeData);
        const commonOptions = { responsive: true, maintainAspectRatio: false };

        new Chart(document.getElementById('units-by-status-chart'), { type: 'doughnut', data: { labels: Object.keys(statusData), datasets: [{ data: Object.values(statusData), backgroundColor: ['#50CD89', '#009EF7', '#F6C000'], borderColor: '#fff', borderWidth: 3 }] }, options: { ...commonOptions, plugins: { legend: { position: 'bottom' } } } });
        new Chart(document.getElementById('occupancy-trend-chart'), { type: 'line', data: { labels: trendData.map(item => item.label), datasets: [{ label: 'Occupancy Rate', data: trendData.map(item => item.rate), borderColor: '#009EF7', backgroundColor: 'rgba(0,158,247,.12)', fill: true, tension: .35 }] }, options: { ...commonOptions, scales: { y: { min: 0, max: 100, ticks: { callback: value => value + '%' } } }, plugins: { tooltip: { callbacks: { label: context => context.raw + '%' } } } } });
        new Chart(document.getElementById('occupancy-by-type-chart'), { type: 'bar', data: { labels: Object.keys(unitTypeData), datasets: [{ label: 'Total', data: Object.values(unitTypeData).map(item => item.total), backgroundColor: '#E1E9F5' }, { label: 'Occupied', data: Object.values(unitTypeData).map(item => item.occupied), backgroundColor: '#009EF7' }] }, options: { ...commonOptions, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
    </script>
@endpush
