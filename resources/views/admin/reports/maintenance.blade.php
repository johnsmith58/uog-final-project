@extends('layouts.master')

@section('title', __('default.maintenance_report'))
@section('breadcrumb', 'Reports')
@section('breadcrumb-info', __('default.maintenance_report'))

@section('content')
    @php
        $pendingCount = $openRequests->where('status', \App\Enums\MaintenanceRequestStatusEnum::PENDING)->count();
        $inProgressCount = $openRequests->where('status', \App\Enums\MaintenanceRequestStatusEnum::IN_PROGRESS)->count();
        $completedCount = $requests->where('status', \App\Enums\MaintenanceRequestStatusEnum::COMPLETED)->count();
        $urgentCount = $requests->where('priority', \App\Enums\MaintenanceRequestPriorityEnum::URGENT)->count();
        $priorityColors = ['Urgent' => '#F1416C', 'High' => '#F6C000', 'Medium' => '#009EF7', 'Low' => '#6E7D96'];
        $priorityStyles = ['urgent' => 'danger', 'high' => 'warning', 'medium' => 'primary', 'low' => 'secondary'];
        $statusStyles = ['pending' => 'warning', 'assigned' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'cancelled' => 'dark'];
    @endphp

    <div class="container">
        @include('admin.reports.navigation', ['active' => 'maintenance'])
        <div class="d-none">
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.financial.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-currency-dollar text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Financial</h5><span class="text-muted fs-7">Revenue, invoices & payments</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.occupancy.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-house text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Occupancy</h5><span class="text-muted fs-7">Unit & building occupancy rates</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.lease.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-file-earmark-text text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Lease</h5><span class="text-muted fs-7">Lease status & expiry pipeline</span></div></a></div>
            <div class="col-md-6 col-xl-2"><div class="card h-100 bg-primary text-white"><div class="card-body"><i class="bi bi-tools fs-3"></i><h5 class="mt-3">Maintenance</h5><span class="fs-7">Requests by status & category</span></div></div></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.tenants.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-people text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Tenants</h5><span class="text-muted fs-7">Tenant demographics & rent</span></div></a></div>
            <div class="col-md-6 col-xl-2"><a href="{{ route('admin.reports.owner-portfolio.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="card h-100 text-decoration-none"><div class="card-body"><i class="bi bi-building text-primary fs-3"></i><h5 class="mt-3 text-gray-900">Owner Portfolio</h5><span class="text-muted fs-7">Owner-wise unit & revenue data</span></div></a></div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-6 gap-3">
            <h3 class="mb-0">{{ __('default.maintenance_report') }}</h3>
            <form method="GET" action="{{ route('admin.reports.maintenance.index', request()->only('property_id', 'start_date', 'end_date')) }}" class="d-flex flex-wrap gap-2">
                @include('admin.reports.property-filter')
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="form-control form-control-solid" aria-label="Start date">
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" min="{{ $startDate->format('Y-m-d') }}" class="form-control form-control-solid" aria-label="End date">
                <button class="btn btn-light-primary"><i class="bi bi-arrow-clockwise"></i>{{ __('default.refresh') }}</button>
            </form>
        </div>

        <div class="row g-5 mb-7">
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.total_requests') }}</div><div class="fs-2 fw-bold mt-2">{{ $requests->count() }}</div><div class="text-muted fs-7">All time</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.open_requests') }}</div><div class="fs-2 fw-bold text-warning mt-2">{{ $openRequests->count() }}</div><div class="text-muted fs-7">{{ $pendingCount }} pending · {{ $inProgressCount }} in progress</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.completed') }}</div><div class="fs-2 fw-bold text-success mt-2">{{ $completedCount }}</div><div class="text-muted fs-7">Resolved</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-uppercase text-muted fs-7">{{ __('default.urgent') }}</div><div class="fs-2 fw-bold text-danger mt-2">{{ $urgentCount }}</div><div class="text-muted fs-7">Needs immediate action</div></div></div></div>
        </div>

        <div class="row g-5 mb-7">
            <div class="col-xl-4"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.by_priority') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="maintenance-priority-chart"></canvas></div></div></div></div>
            <div class="col-xl-8"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.monthly_requests_vs_completions') }}</h3></div><div class="card-body"><div style="height:250px"><canvas id="maintenance-trend-chart"></canvas></div></div></div></div>
        </div>

        <div class="row g-5 mb-7">
            <div class="col-xl-6"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.requests_by_category') }}</h3></div><div class="card-body"><div style="height:240px"><canvas id="maintenance-category-chart"></canvas></div></div></div></div>
            <div class="col-xl-6"><div class="card h-100"><div class="card-header"><h3 class="card-title">{{ __('default.submitted_by') }}</h3></div><div class="card-body"><div style="height:240px"><canvas id="maintenance-submitter-chart"></canvas></div></div></div></div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ __('default.maintenance_request_log') }}</h3></div>
            <div class="table-responsive"><table class="table table-row-bordered align-middle gy-4 mb-0"><thead class="text-uppercase text-gray-600 fw-semibold bg-light"><tr><th class="ps-5">Unit</th><th>Category</th><th>Title</th><th>Priority</th><th>{{ __('default.submitted_by') }}</th><th>{{ __('default.assigned_to') }}</th><th>Status</th><th>Date</th><th>Completed</th></tr></thead><tbody>
                @forelse($requestLog as $request)
                    @php
                        $submitterType = $request->requestUser?->hasRole(\App\Models\Role::$tenant) ? 'Tenant' : ($request->requestUser?->hasRole(\App\Models\Role::$propertyOwner) ? 'Owner' : '—');
                    @endphp
                    <tr><td class="ps-5 fw-bold">{{ $request->unit?->code ?? '—' }}</td><td>{{ $request->maintenanceRequestCategory?->name ?? 'Other' }}</td><td>{{ str($request->title)->limit(42) }}</td><td>@if($request->priority)<span class="badge badge-light-{{ $priorityStyles[$request->priority->value] }}">{{ $request->priority->label() }}</span>@else — @endif</td><td>{{ $submitterType }}</td><td>{{ $request->assignedUser?->name ?? '—' }}</td><td><span class="badge badge-light-{{ $statusStyles[$request->status->value] ?? 'secondary' }}">{{ $request->status->label() }}</span></td><td>{{ $request->request_date?->format('d M Y') ?? '—' }}</td><td>{{ $request->completed_date?->format('d M Y') ?? '—' }}</td></tr>
                @empty
                    <tr><td colspan="9" class="text-center py-10 text-muted">No maintenance requests found.</td></tr>
                @endforelse
            </tbody></table></div>
            @if($requestLog->hasPages())<div class="card-footer">{{ $requestLog->links() }}</div>@endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0/dist/chart.umd.min.js"></script>
    <script>
        const maintenancePriority = @json($priorityData);
        const maintenanceTrend = @json($monthlyTrend);
        const maintenanceCategories = @json($categoryData);
        const maintenanceSubmitters = @json($submittedBy);
        const chartOptions = { responsive: true, maintainAspectRatio: false };

        new Chart(document.getElementById('maintenance-priority-chart'), { type: 'doughnut', data: { labels: Object.keys(maintenancePriority), datasets: [{ data: Object.values(maintenancePriority), backgroundColor: ['#F1416C', '#F6C000', '#009EF7', '#6E7D96'], borderColor: '#fff', borderWidth: 3 }] }, options: { ...chartOptions, plugins: { legend: { position: 'bottom' } } } });
        new Chart(document.getElementById('maintenance-trend-chart'), { type: 'bar', data: { labels: maintenanceTrend.map(item => item.label), datasets: [{ label: 'Submitted', data: maintenanceTrend.map(item => item.submitted), backgroundColor: '#F6C000', borderRadius: 4 }, { label: 'Completed', data: maintenanceTrend.map(item => item.completed), backgroundColor: '#50CD89', borderRadius: 4 }] }, options: { ...chartOptions, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
        new Chart(document.getElementById('maintenance-category-chart'), { type: 'bar', data: { labels: Object.keys(maintenanceCategories), datasets: [{ label: 'Requests', data: Object.values(maintenanceCategories), backgroundColor: '#009EF7', borderRadius: 4 }] }, options: { ...chartOptions, indexAxis: 'y', scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }, plugins: { legend: { display: false } } } });
        new Chart(document.getElementById('maintenance-submitter-chart'), { type: 'pie', data: { labels: Object.keys(maintenanceSubmitters), datasets: [{ data: Object.values(maintenanceSubmitters), backgroundColor: ['#009EF7', '#7239EA'], borderColor: '#fff', borderWidth: 3 }] }, options: { ...chartOptions, plugins: { legend: { position: 'bottom' } } } });
    </script>
@endpush
