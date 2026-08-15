@extends('layouts.master')

@section('title', __('default.owner_portfolio_report'))
@section('breadcrumb', 'Reports')
@section('breadcrumb-info', __('default.owner_portfolio_report'))

@section('content')
    @php
        $currency = config('system.currency', '฿');
        $averageUnits = $owners->count() ? $ownedUnits->count() / $owners->count() : 0;
        $chargeStatusesWithBalance = [\App\Enums\ChargeStatusEnum::PENDING, \App\Enums\ChargeStatusEnum::OVERDUE, \App\Enums\ChargeStatusEnum::PARTIALLY_PAID];
    @endphp

    <div class="container">
        @include('admin.reports.navigation', ['active' => 'owner-portfolio'])
        <div class="d-none">
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.financial.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-currency-dollar text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Financial</h5><span class="text-muted fs-7">Revenue, invoices & payments</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.occupancy.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-house text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Occupancy</h5><span class="text-muted fs-7">Unit & building occupancy rates</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.lease.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-file-earmark-text text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Lease</h5><span class="text-muted fs-7">Lease status & expiry pipeline</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.maintenance.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-tools text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Maintenance</h5><span class="text-muted fs-7">Requests by status & category</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.tenants.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-people text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Tenants</h5><span class="text-muted fs-7">Tenant demographics & rent</span></div></a></div>
            <div class="col-md-6 col-xl-2"><div class="card h-100 bg-primary text-white"><div class="card-body"><i class="bi bi-buildings fs-3"></i><h5 class="mt-3">Owner Portfolio</h5><span class="fs-7">Owner-wise unit & revenue data</span></div></div></div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-6 gap-3">
            <h3 class="mb-0">{{ __('default.owner_portfolio_report') }}</h3>
            <form method="GET" action="{{ route('admin.reports.owner-portfolio.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="d-flex flex-wrap gap-2">
                @include('admin.reports.property-filter')
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="form-control form-control-solid"><input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="form-control form-control-solid">
                <button class="btn btn-light-primary"><i class="bi bi-arrow-clockwise"></i>{{ __('default.refresh') }}</button>
            </form>
        </div>

        <div class="row g-5 mb-7">
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.total_owners') }}</div><div class="fs-2 fw-bold mt-2">{{ $owners->count() }}</div><div class="text-muted fs-7">Registered owners</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.total_units_owned') }}</div><div class="fs-2 fw-bold text-success mt-2">{{ $ownedUnits->count() }}</div><div class="text-muted fs-7">Owner-registered units</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.unassigned_units') }}</div><div class="fs-2 fw-bold text-warning mt-2">{{ $unassignedUnits }}</div><div class="text-muted fs-7">No owner registered</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.average_units_per_owner') }}</div><div class="fs-2 fw-bold text-primary mt-2">{{ number_format($averageUnits, 1) }}</div><div class="text-muted fs-7">Portfolio size</div></div></div></div>
        </div>

        <div class="row g-5 mb-7">
            <div class="col-xl-6"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.units_per_owner') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="owner-units-chart"></canvas></div></div></div></div>
            <div class="col-xl-6"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.owner_unit_occupancy') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="owner-occupancy-chart"></canvas></div></div></div></div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ __('default.owner_portfolio_summary') }}</h3></div>
            <div class="table-responsive"><table class="table table-row-bordered align-middle gy-4 mb-0"><thead class="text-uppercase text-gray-600 fw-semibold bg-light"><tr><th class="ps-5">Owner</th><th>Contact</th><th>Units</th><th>Occupied</th><th>{{ __('default.active_leases') }}</th><th>{{ __('default.revenue_collected') }}</th><th>{{ __('default.pending_balance') }}</th><th>{{ __('default.joined') }}</th></tr></thead><tbody>
                @forelse($ownerRegister as $owner)
                    @php
                        $units = $owner->unitOwners->pluck('unit')->filter()->unique('id')->values();
                        $activeLeases = $units->flatMap(fn ($unit) => $unit->leases)->where('lease_status', \App\Enums\LeaseStatusEnum::ACTIVE)->count();
                        $revenue = $owner->charges->flatMap(fn ($charge) => $charge->payments)->where('status', \App\Enums\PaymentStatusEnum::VERIFIED)->sum('amount');
                        $pendingBalance = $owner->charges->filter(fn ($charge) => in_array($charge->status, $chargeStatusesWithBalance, true))->sum('balance_amount');
                    @endphp
                    <tr><td class="ps-5"><div class="d-flex align-items-center gap-3"><div class="symbol symbol-35px symbol-circle"><span class="symbol-label bg-light-primary text-primary fw-bold">{{ str($owner->name)->substr(0, 1)->upper() }}</span></div><a class="text-gray-900 fw-bold" href="{{ route('admin.property-owners.show', $owner) }}">{{ $owner->name }}</a></div></td><td>{{ $owner->phone_number ?: '—' }}</td><td>{{ $units->count() }}</td><td class="text-success">{{ $units->where('unit_status', \App\Enums\UnitStatusEnum::Occupied)->count() }}</td><td>{{ $activeLeases }}</td><td class="text-success fw-bold">{{ $currency }}{{ number_format($revenue) }}</td><td class="text-warning fw-bold">{{ $currency }}{{ number_format($pendingBalance) }}</td><td>{{ $owner->created_at?->format('d M Y') ?? '—' }}</td></tr>
                @empty
                    <tr><td colspan="8" class="text-center py-10 text-muted">No property owners found.</td></tr>
                @endforelse
            </tbody></table></div>
            @if($ownerRegister->hasPages())<div class="card-footer">{{ $ownerRegister->links() }}</div>@endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
    <script>
        const unitsPerOwner = @json($unitsPerOwner);
        const occupancyPerOwner = @json($occupancyPerOwner);
        const ownerChartOptions = { responsive: true, maintainAspectRatio: false };

        new Chart(document.getElementById('owner-units-chart'), { type: 'bar', data: { labels: Object.keys(unitsPerOwner), datasets: [{ label: 'Units owned', data: Object.values(unitsPerOwner), backgroundColor: '#7239EA', borderRadius: 5, maxBarThickness: 52 }] }, options: { ...ownerChartOptions, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } } });
        new Chart(document.getElementById('owner-occupancy-chart'), { type: 'bar', data: { labels: Object.keys(occupancyPerOwner), datasets: [{ label: 'Occupied', data: Object.values(occupancyPerOwner).map(item => item.occupied), backgroundColor: '#50CD89', borderRadius: 4 }, { label: 'Total units', data: Object.values(occupancyPerOwner).map(item => item.total), backgroundColor: '#E1E9F5', borderRadius: 4 }] }, options: { ...ownerChartOptions, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
    </script>
@endpush
