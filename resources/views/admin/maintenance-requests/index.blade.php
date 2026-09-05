@extends('layouts.master')

@section('title', __('default.maintenance_requests'))
@section('breadcrumb', __('default.maintenance_requests'))
@section('breadcrumb-info', __('default.maintenance_requests'))

@section('content')
@php
    $statusStyles = [
        'pending' => ['icon' => 'bi-hourglass-split', 'class' => 'text-warning'],
        'assigned' => ['icon' => 'bi-person-check', 'class' => 'text-primary'],
        'in_progress' => ['icon' => 'bi-tools', 'class' => 'text-info'],
        'completed' => ['icon' => 'bi-check-circle', 'class' => 'text-success'],
        'cancelled' => ['icon' => 'bi-x-circle', 'class' => 'text-danger'],
    ];
@endphp

<div class="container">

    <div class="row g-2 mb-2 mt-3">
        @foreach (App\Enums\MaintenanceRequestStatusEnum::cases() as $status)
        @php($style = $statusStyles[$status->value])
        <div class="col-md-6 col-xl">
            <a href="{{ route('admin.maintenance-requests.index', ['status' => $status->value, 'property_id' => $selectedPropertyId]) }}"
                class="card h-100 border-0 text-decoration-none">
                <div class="card-body py-6">
                    <div class="text-uppercase fw-bold fs-6">{{ $status->label() }}</div>
                    <div class="fs-1 fw-bold mt-3 {{ $style['class'] }}">{{ $counts[$status->value] }}</div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-body" style="padding: 1rem !important;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="nav nav-pills gap-2">
                    <a class="btn btn-sm {{ $selectedStatus ? 'btn-light' : 'btn-primary' }}"
                        href="{{ route('admin.maintenance-requests.index', ['per_page' => $perPage, 'property_id' => $selectedPropertyId]) }}">{{ __('default.all') }}</a>
                    @foreach (App\Enums\MaintenanceRequestStatusEnum::cases() as $status)
                        <a class="btn btn-sm {{ $selectedStatus === $status->value ? 'btn-primary' : 'btn-light' }}"
                            href="{{ route('admin.maintenance-requests.index', ['status' => $status->value, 'per_page' => $perPage, 'property_id' => $selectedPropertyId]) }}">{{ $status->label() }}</a>
                    @endforeach
                </div>
                <form method="GET" action="{{ route('admin.maintenance-requests.index') }}"
                    class="d-flex align-items-center gap-2">
                    @if ($selectedStatus)
                        <input type="hidden" name="status" value="{{ $selectedStatus }}">
                    @endif
                    <select name="property_id" class="form-select form-select-sm form-select-solid min-w-200px"
                        data-control="select2" data-placeholder="{{ __('ui.all_properties') }}"
                        data-width="220px" onchange="this.form.submit()">
                        <option value="">{{ __('ui.all_properties') }}</option>
                        @foreach($properties as $property)
                            <option value="{{ $property->id }}" @selected($selectedPropertyId === $property->id)>
                        {{ $property->name }}</option>@endforeach
                    </select>
                    <label for="maintenance-request-per-page" class="text-muted fs-7">{{ __('ui.per_page') }}</label>
                    <select id="maintenance-request-per-page" name="per_page"
                        class="form-select form-select-sm form-select-solid w-100px" onchange="this.form.submit()">
                        @foreach ([10, 25, 50] as $option)
                            <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle gy-5 mb-0">
                <thead class="text-uppercase text-gray-600 fw-semibold bg-white">
                    <tr  class="text-nowrap">
                        <th class="ps-7 min-w-250px">{{ __('default.request') }}</th>
                        <th class="min-w-150px">{{ __('default.property') }} / {{ __('default.unit') }}</th>
                        <th>{{ __('default.category') }}</th>
                        <th>{{ __('default.submitted_by') }}</th>
                        <th>{{ __('default.assigned_to') }}</th>
                        <th>{{ __('default.priority') }}</th>
                        <th>{{ __('default.status') }}</th>
                        @can('update_maintenance_request')
                            <th class="text-end pe-7">{{ __('default.action') }}</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $maintenanceRequest)
                        @php($style = $statusStyles[$maintenanceRequest->status->value])
                        <tr>
                            <td class="ps-7">
                                <div class="d-flex align-items-start gap-3">
                                    <i class="bi {{ $style['icon'] }} fs-3 {{ $style['class'] }} mt-1"></i>
                                    <div>
                                        <div class="fw-bold text-gray-900">{{ $maintenanceRequest->title }}</div>
                                        <div class="text-muted fs-7 text-truncate mw-300px"
                                            title="{{ $maintenanceRequest->description }}">
                                            {{ $maintenanceRequest->description }}
                                        </div>
                                        @if ($maintenanceRequest->remark)
                                            <div class="text-info fs-8 mt-1 text-truncate mw-300px"
                                                title="{{ $maintenanceRequest->remark }}">
                                                <i class="bi bi-chat-left-text me-1"></i>{{ __('default.admin_note') }}:
                                                {{ $maintenanceRequest->remark }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $maintenanceRequest->unit?->property?->name ?? '—' }}</div>
                                <div class="text-muted fs-7">{{ $maintenanceRequest->unit?->code ?? '—' }}</div>
                            </td>
                            <td>{{ $maintenanceRequest->maintenanceRequestCategory?->name ?? '—' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $maintenanceRequest->requestUser?->name ?? '—' }}</div>
                                <div class="text-muted fs-7">{{ $maintenanceRequest->request_date?->format('d M Y') ?? '—' }}</div>
                            </td>
                            <td>
                                @if ($maintenanceRequest->assignedUser)
                                    <span class="fw-semibold">{{ $maintenanceRequest->assignedUser->name }}</span>
                                @else
                                    <span class="text-muted">{{ __('ui.not_assigned') }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-light-{{ in_array($maintenanceRequest->priority?->value, ['urgent', 'high'], true) ? 'danger' : 'warning' }}">
                                    {{ $maintenanceRequest->priority?->label() ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-light-{{ str_replace('text-', '', $style['class']) }}">
                                    {{ $maintenanceRequest->status->label() }}
                                </span>
                            </td>
                            @can('update_maintenance_request')
                                <td class="text-end pe-7">
                                    <button type="button" class="btn btn-icon btn-sm btn-light-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#maintenance-request-modal-{{ $maintenanceRequest->id }}"
                                        title="{{ __('default.update_request') }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-12">
                                {{ __('ui.no_maintenance_requests_found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @can('update_maintenance_request')
        @foreach ($requests as $maintenanceRequest)
        <div class="modal fade" id="maintenance-request-modal-{{ $maintenanceRequest->id }}" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" method="POST"
                    action="{{ route('admin.maintenance-requests.update', ['maintenanceRequest' => $maintenanceRequest, 'status' => $selectedStatus, 'per_page' => $perPage]) }}">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h3 class="modal-title">{{ __('default.update_request') }}</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="{{ __('default.close') }}"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-5">
                            <label class="form-label required">{{ __('default.assign_staff') }}</label>
                            <select name="assigned_user_id" class="form-select form-select-solid" data-control="select2"
                                data-dropdown-parent="#maintenance-request-modal-{{ $maintenanceRequest->id }}">
                                <option value="">{{ __('ui.not_assigned') }}</option>
                                @foreach ($staffMembers as $staff)
                                    <option value="{{ $staff->id }}"
                                        @selected($maintenanceRequest->assigned_user_id === $staff->id)>
                                        {{ $staff->name }} ({{ $staff->staff_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-5">
                            <label class="form-label required">{{ __('default.status') }}</label>
                            <select name="status" class="form-select form-select-solid" data-control="select2">
                                @foreach (App\Enums\MaintenanceRequestStatusEnum::cases() as $status)
                                    <option value="{{ $status->value }}" @selected($maintenanceRequest->status === $status)>
                                        {{ $status->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">{{ __('default.admin_note') }}</label>
                            <textarea name="remark" class="form-control form-control-solid" rows="4"
                                placeholder="Add an internal update or completion note">{{ $maintenanceRequest->remark }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">{{ __('default.cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('default.save_changes') }}</button>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
    @endcan

    @if ($requests->hasPages())
        <div class="d-flex flex-wrap justify-content-between align-items-center mt-7 gap-3">
            <span class="text-muted fs-7">Showing {{ $requests->firstItem() }}–{{ $requests->lastItem() }} {{ __('default.of') }}
                {{ $requests->total() }} requests</span>
            {{ $requests->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
