@extends('layouts.master')
@section('title', 'Maintenance Requests')
@section('breadcrumb', 'Owner Portal')
@section('breadcrumb-info', 'Maintenance')
@section('content')
    @php $styles = ['pending' => 'warning', 'assigned' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'cancelled' => 'danger']; @endphp
    <div class="container">



        {{-- <div class="row items-center">
            <div class="col">
                <h2 class="mb-6 fs-5 font-semibold">{{ __('portal.maintenance_requests') }}</h2>
            </div>
            <div class="col">
                <x-owner-property-filter :owner-properties="$ownerProperties" :selected-property-id="$selectedPropertyId" />
            </div>
        </div> --}}

        <div class="d-flex justify-content-between align-items-center mb-6">
            <h2 class="fs-5 font-semibold">{{ __('portal.maintenance_requests') }}</h2>
            <button class="btn btn-light-primary" data-bs-toggle="modal" data-bs-target="#maintenance-modal">
                <i class="bi bi-plus-lg"></i> {{ __("default.new_request") }}
            </button>
        </div>

        <div class="row g-2 mb-2">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold fs-7 text-uppercase">{{ __('default.open') }}</div>
                        <div class="fs-2 fw-bold text-warning">{{ $counts['open'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold fs-7 text-uppercase">{{ __('default.in_progress') }}</div>
                        <div class="fs-2 fw-bold text-primary">{{ $counts['in_progress'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold fs-7 text-uppercase">{{ __('default.completed') }}</div>
                        <div class="fs-2 fw-bold text-success">{{ $counts['completed'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold fs-7 text-uppercase">{{ __('ui.total') }}</div>
                        <div class="fs-2 fw-bold">{{ $counts['total'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @forelse($requests as $request)
            <div class="card mb-2">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="fw-bold">{{ $request->title }}</div>
                            <div class="text-muted fs-7">{{ $request->unit?->code }} ·
                                {{ $request->maintenanceRequestCategory?->name }} ·
                                {{ $request->request_date?->format('d M Y') }}
                            </div>
                        </div><span
                            class="badge badge-light-{{ $styles[$request->status->value] ?? 'secondary' }}">{{ $request->status->label() }}</span>
                    </div>
                    <p class="text-muted mt-3 mb-2">{{ $request->description }}</p>@if($request->remark)
                    <div class="bg-light-success text-success p-3 rounded">Update: {{ $request->remark }}</div>@endif<div
                        class="text-muted fs-7 mt-3">Assigned to: {{ $request->assignedUser?->name ?? 'Unassigned' }}</div>
                </div>
        </div>@empty<div class="card">
            <div class="card-body text-center text-muted py-10">{{ __('ui.no_maintenance_requests_found') }}</div>
        </div>@endforelse
    </div>
    <div class="modal fade" id="maintenance-modal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('owner.maintenance.store', request()->only('property_id')) }}"
                class="modal-content">@csrf<div class="modal-header">
                    <h3 class="modal-title">Submit Maintenance Request</h3><button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-6 mb-4"><label class="form-label required">{{ __('default.unit') }}</label><select
                                name="unit_id" class="form-select" required>@foreach($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->code }}</option>@endforeach
                            </select></div>
                        <div class="col-6 mb-4"><label
                                class="form-label required">{{ __('default.category') }}</label><select
                                name="maintenance_request_category_id" class="form-select"
                                required>@foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach
                            </select></div>
                    </div>
                    <div class="mb-4"><label class="form-label required">{{ __('default.title') }}</label><input
                            name="title" class="form-control" required></div>
                    <div class="mb-4"><label class="form-label">{{ __('default.description') }}</label><textarea
                            name="description" class="form-control" rows="4"></textarea></div>
                    <div><label class="form-label required">{{ __('default.priority') }}</label><select name="priority"
                            class="form-select">@foreach(\App\Enums\MaintenanceRequestPriorityEnum::cases() as $priority)
                            <option value="{{ $priority->value }}">{{ $priority->label() }}</option>@endforeach
                        </select></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">{{ __('default.cancel') }}</button><button class="btn btn-primary">Submit
                        Request</button></div>
            </form>
        </div>
    </div>
@endsection