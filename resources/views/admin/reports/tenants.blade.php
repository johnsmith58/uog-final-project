@extends('layouts.master')

@section('title', __('default.tenants_report'))
@section('breadcrumb', 'Reports')
@section('breadcrumb-info', __('default.tenants_report'))

@section('content')
    @php
        $currency = config('system.currency', '฿');
        $averageRent = $activeLeases->avg('montly_rent_fee') ?? 0;
        $leaseStyles = ['active' => 'success', 'pending' => 'warning', 'expired' => 'secondary', 'terminated' => 'danger'];
        $nationalityColors = ['#009EF7', '#7239EA', '#F6C000', '#50CD89', '#F1416C', '#6E7D96'];
    @endphp

    <div class="container">
        @include('admin.reports.navigation', ['active' => 'tenants'])
        <div class="d-none">
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.financial.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-currency-dollar text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.financial') }}</h5><span class="text-muted fs-7">{{ __('default.financial_tab_description') }}</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.occupancy.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-house text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.occupancy') }}</h5><span class="text-muted fs-7">{{ __('default.occupancy_tab_description') }}</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.lease.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-file-earmark-text text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.lease') }}</h5><span class="text-muted fs-7">{{ __('default.lease_tab_description') }}</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.maintenance.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-tools text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.maintenance') }}</h5><span class="text-muted fs-7">{{ __('default.maintenance_tab_description') }}</span></div></a></div>
            <div class="col-md-6 col-xl-2"><div class="card h-100 bg-primary text-white"><div class="card-body"><i class="bi bi-people fs-3"></i><h5 class="mt-3">{{ __('default.tenants') }}</h5><span class="fs-7">{{ __('default.tenants_tab_description') }}</span></div></div></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.owner-portfolio.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-building text-primary fs-3"></i><h5 class="mt-3 text-gray-900">{{ __('default.owner_portfolio') }}</h5><span class="text-muted fs-7">{{ __('default.owner_portfolio_tab_description') }}</span></div></a></div>
        </div>

        <x-report-filter-card :title="__('default.tenants_report')" subtitle="Explore tenant demographics, leases and rental activity"
            icon="bi-people" :route="route('admin.reports.tenants.index')" :start-date="$startDate"
            :end-date="$endDate" :report-properties="$reportProperties" :selected-property-id="$selectedPropertyId" />

        <div class="row g-2 mb-4">
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.total_tenants') }}</div><div class="fs-2 fw-bold mt-2">{{ $tenants->count() }}</div><div class="text-muted fs-7">{{ __('default.registered') }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.active_tenants') }}</div><div class="fs-2 fw-bold text-success mt-2">{{ $activeTenantCount }}</div><div class="text-muted fs-7">Currently leasing</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.nationalities') }}</div><div class="fs-2 fw-bold text-primary mt-2">{{ $nationalityData->count() }}</div><div class="text-muted fs-7">Diverse resident base</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.average_monthly_rent') }}</div><div class="fs-2 fw-bold text-info mt-2">{{ formatMoney($averageRent) }}</div><div class="text-muted fs-7">Active leases</div></div></div></div>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-xl-4"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.tenants_by_nationality') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="tenant-nationality-chart"></canvas></div></div></div></div>
            <div class="col-xl-8"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.tenant_rent_distribution') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="tenant-rent-chart"></canvas></div></div></div></div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ __('default.tenant_register') }}</h3></div>
            <div class="table-responsive"><table class="table table-row-bordered align-middle gy-4 mb-0 gy-7 gs-7"><thead class="text-uppercase text-gray-600 fw-semibold bg-light"><tr><th class="ps-5">{{ __('default.tenant') }}</th><th>{{ __('default.nationality') }}</th><th>{{ __('default.occupation') }}</th><th>Phone</th><th>{{ __('default.unit') }}</th><th>{{ __('default.lease_status') }}</th><th>{{ __('default.monthly_rent_fee') }}</th><th>{{ __('default.registered') }}</th></tr></thead><tbody>
                @forelse($tenantRegister as $tenant)
                    @php
                        $lease = $tenant->leases->firstWhere('lease_status', \App\Enums\LeaseStatusEnum::ACTIVE) ?? $tenant->leases->sortByDesc('end_date')->first();
                    @endphp
                    <tr><td class="ps-5"><div class="d-flex align-items-center gap-3"><div class="symbol symbol-35px symbol-circle"><span class="symbol-label bg-light-primary text-primary fw-bold">{{ str($tenant->name)->substr(0, 1)->upper() }}</span></div><a class="text-gray-900 fw-bold" href="{{ route('admin.tenants.show', $tenant) }}">{{ $tenant->name }}</a></div></td><td>{{ $tenant->nationality ?: '—' }}</td><td>{{ $tenant->position?->name ?? '—' }}</td><td>{{ $tenant->phone_number ?: '—' }}</td><td class="fw-bold">{{ $lease?->unit?->code ?? '—' }}</td><td>@if($lease)<span class="badge badge-light-{{ $leaseStyles[$lease->lease_status->value] }}">{{ $lease->lease_status->label() }}</span>@else — @endif</td><td class="fw-bold">{{ $lease ? formatMoney($lease->montly_rent_fee) : '—' }}</td><td>{{ ($lease?->start_date ?? $tenant->created_at)?->format('d M Y') ?? '—' }}</td></tr>
                @empty
                    <tr><td colspan="8" class="text-center py-10 text-muted">{{ __('ui.no_tenants_found') }}</td></tr>
                @endforelse
            </tbody></table></div>
            @if($tenantRegister->hasPages())<div class="card-footer">{{ $tenantRegister->links() }}</div>@endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
    <script>
        const tenantNationalities = @json($nationalityData);
        const tenantRents = @json($rentByTenant);
        const tenantChartOptions = { responsive: true, maintainAspectRatio: false };

        new Chart(document.getElementById('tenant-nationality-chart'), { type: 'pie', data: { labels: Object.keys(tenantNationalities), datasets: [{ data: Object.values(tenantNationalities), backgroundColor: @json($nationalityColors), borderColor: '#fff', borderWidth: 3 }] }, options: { ...tenantChartOptions, plugins: { legend: { position: 'bottom' } } } });
        new Chart(document.getElementById('tenant-rent-chart'), { type: 'bar', data: { labels: Object.keys(tenantRents), datasets: [{ label: 'Monthly rent', data: Object.values(tenantRents), backgroundColor: '#009EF7', borderRadius: 5, maxBarThickness: 52 }] }, options: { ...tenantChartOptions, scales: { y: { beginAtZero: true, ticks: { callback: value => value / 1000 + 'k {{ config('system.currency', 'MMK') }}' } } }, plugins: { legend: { display: false } } } });
    </script>
@endpush
