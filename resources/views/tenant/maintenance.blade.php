@extends('layouts.master')

@section('title', 'Maintenance Requests')
@section('breadcrumb', 'Tenant Portal')
@section('breadcrumb-info', 'Maintenance')

@section('content')
    @php
        $styles = ['pending' => 'warning', 'assigned' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
        $progress = ['pending' => 25, 'assigned' => 50, 'in_progress' => 75, 'completed' => 100, 'cancelled' => 0];
    @endphp
    <div class="container">
        <x-tenant-portal-menu />

        <div class="d-flex justify-content-between align-items-center mb-6">
            <h2 class=" fs-3 fw-bold">{{ __('default.maintenance_requests') }}</h2>
            <button class="btn btn-light-primary" data-bs-toggle="modal" data-bs-target="#maintenance-request-modal">
                <i class="bi bi-plus-lg"></i> {{ __('default.new_request') }}
            </button>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold fs-7 text-uppercase">{{ __('default.open') }}</div>
                        <div class="fs-2 fw-bold text-warning">{{ $counts['open'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold fs-7 text-uppercase">{{ __('default.in_progress') }}</div>
                        <div class="fs-2 fw-bold text-primary">{{ $counts['inProgress'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold fs-7 text-uppercase">{{ __('default.completed') }}</div>
                        <div class="fs-2 fw-bold text-success">{{ $counts['completed'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        @forelse($requests as $maintenanceRequest)
            <div class="card mb-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between gap-4">
                        <div>
                            <div class="fw-bold fs-5">{{ $maintenanceRequest->title }}</div>
                            <div class="text-muted fs-7">{{ $maintenanceRequest->unit?->code }} ·
                                {{ $maintenanceRequest->maintenanceRequestCategory?->name }} ·
                                {{ $maintenanceRequest->request_date?->format('d M Y') }}</div>
                        </div>
                        <span
                            class="badge badge-light-{{ $styles[$maintenanceRequest->status->value] ?? 'secondary' }} align-self-start">{{ $maintenanceRequest->status->label() }}</span>
                    </div>
                    <p class="text-muted mt-4 mb-3">{{ $maintenanceRequest->description }}</p>
                    @if($maintenanceRequest->remark)
                        <div class="alert alert-primary py-3 mb-3">Update from management: {{ $maintenanceRequest->remark }}</div>
                    @endif
                    <div class="row text-muted fs-7 gy-2">
                        <div class="col-md-4"><i class="bi bi-person-gear me-1"></i> Assigned to:
                            {{ $maintenanceRequest->assignedUser?->name ?? 'Unassigned' }}</div>
                        <div class="col-md-4"><i class="bi bi-calendar-event me-1"></i> Preferred schedule:
                            {{ $maintenanceRequest->preferred_schedule?->format('d M Y') ?? 'Not specified' }}</div>
                        <div class="col-md-4">
                            <i class="bi bi-image me-1"></i> Photo:
                            @if($maintenanceRequest->photo_path)
                                <a href="{{ asset('storage/' . $maintenanceRequest->photo_path) }}" target="_blank">View photo</a>
                            @else
                                Not attached
                            @endif
                        </div>
                    </div>
                    <div class="separator my-4"></div>
                    <div class="d-flex justify-content-between text-muted fs-8">
                        <span>Progress</span><span>{{ $maintenanceRequest->status->label() }}</span></div>
                    <div class="progress h-6px mt-2">
                        <div class="progress-bar bg-{{ $styles[$maintenanceRequest->status->value] ?? 'secondary' }}"
                            role="progressbar" style="width: {{ $progress[$maintenanceRequest->status->value] ?? 0 }}%"></div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center text-muted py-10">{{ __('ui.no_maintenance_requests_found') }}</div>
            </div>
        @endforelse

        @if($requests->hasPages())
            <div>{{ $requests->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="maintenance-request-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('tenant.maintenance.store') }}" enctype="multipart/form-data"
                class="modal-content">
                @csrf
                <div class="modal-header">
                    <h3 class="modal-title">Submit Maintenance Request</h3><button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-3">Submitting a request for your leased unit.</div>
                    <div class="row">
                        <div class="col-md-6 mb-4"><label
                                class="form-label required">{{ __('default.unit') }}</label><select name="unit_id"
                                class="form-select" required>@foreach($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->code }}</option>@endforeach
                            </select></div>
                        <div class="col-md-6 mb-4"><label
                                class="form-label required">{{ __('default.category') }}</label><select
                                name="maintenance_request_category_id" class="form-select"
                                required>@foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach
                            </select></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4"><label
                                class="form-label required">{{ __('default.priority') }}</label><select name="priority"
                                class="form-select"
                                required>@foreach(\App\Enums\MaintenanceRequestPriorityEnum::cases() as $priority)
                                <option value="{{ $priority->value }}">{{ $priority->label() }}</option>@endforeach
                            </select></div>
                    </div>
                    <div class="mb-4"><label class="form-label required">{{ __('default.title') }}</label><input
                            name="title" class="form-control" placeholder="e.g. Leaking faucet in bathroom"
                            value="{{ old('title') }}" required></div>
                    <div class="mb-4"><label class="form-label required">{{ __('default.description') }}</label><textarea
                            name="description" class="form-control" rows="4"
                            placeholder="Describe the problem in detail — when it started, how severe it is, etc."
                            required>{{ old('description') }}</textarea></div>
                    <div class="mb-4"><label class="form-label">Photo <span
                                class="text-muted">(optional)</span></label><input type="file" name="photo"
                            class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">JPG, PNG, or WEBP up to 5 MB.</div>
                    </div>
                    <div><label class="form-label">Preferred Schedule</label><input type="date" name="preferred_schedule"
                            class="form-control" value="{{ old('preferred_schedule') }}"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">{{ __('default.cancel') }}</button><button class="btn btn-primary"><i
                            class="bi bi-send"></i> Submit Request</button></div>
            </form>
        </div>
    </div>
@endsection