@extends('layouts.master')

@section('title', __('notifications.notifications'))
@section('breadcrumb', __('notifications.notifications'))
@section('breadcrumb-info', __('notifications.communication_centre'))

@section('content')
@php
    $priorityStyles = ['info' => ['info', 'bi-info-circle'], 'reminder' => ['primary', 'bi-clock'], 'warning' => ['warning', 'bi-exclamation-triangle'], 'urgent' => ['danger', 'bi-bell']];
    $statusStyles = ['sent' => 'success', 'scheduled' => 'primary', 'draft' => 'secondary'];
@endphp
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-4 mb-7">
        <div class="nav nav-pills bg-white rounded p-2">
            <a class="btn btn-sm btn-primary"
                href="{{ route('admin.notifications.index') }}">{{ __('notifications.all_notifications') }} <span
                    class="badge badge-circle badge-light ms-2">{{ $stats['sent'] + $stats['scheduled'] + $stats['draft'] }}</span></a>
            @can('create_notification')<a class="btn btn-sm btn-light ms-2"
            href="{{ route('admin.notifications.create') }}">{{ __('notifications.compose') }}</a>@endcan
        </div>
        @can('create_notification')<a class="btn btn-primary" href="{{ route('admin.notifications.create') }}"><i
        class="bi bi-plus-lg"></i> {{ __('notifications.new_notification') }}</a>@endcan
    </div>

    <div class="row g-2 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-success h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted fs-7">{{ __('notifications.total_sent') }}</div>
                    <div class="fs-2x fw-bold text-success">{{ $stats['sent'] }}</div>
                    <div class="text-muted">
                        {{ __('notifications.recipients_reached', ['count' => $stats['recipients']]) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-primary h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted fs-7">{{ __('notifications.scheduled') }}</div>
                    <div class="fs-2x fw-bold text-primary">{{ $stats['scheduled'] }}</div>
                    <div class="text-muted">{{ __('notifications.upcoming_deliveries') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-secondary h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted fs-7">{{ __('notifications.drafts') }}</div>
                    <div class="fs-2x fw-bold">{{ $stats['draft'] }}</div>
                    <div class="text-muted">{{ __('notifications.ready_to_send') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-info h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted fs-7">{{ __('notifications.average_read_rate') }}</div>
                    <div class="fs-2x fw-bold text-info">{{ $stats['readRate'] }}%</div>
                    <div class="text-muted">{{ __('notifications.reads', ['count' => $stats['reads']]) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between gap-4 mb-5">
        <div class="nav nav-pills bg-white rounded p-2">
            <a class="btn btn-sm {{ request('status') ? 'btn-light' : 'btn-primary' }}"
                href="{{ route('admin.notifications.index', request()->only('property_id')) }}">{{ __('notifications.all') }}</a>
            @foreach(['sent' => __('notifications.sent'), 'scheduled' => __('notifications.scheduled'), 'draft' => __('notifications.draft')] as $value => $label)
                <a class="btn btn-sm {{ request('status') === $value ? 'btn-primary' : 'btn-light' }} ms-1"
                    href="{{ route('admin.notifications.index', ['status' => $value, 'property_id' => request('property_id')]) }}">{{ $label }}
                    ({{ $stats[$value] }})</a>
            @endforeach
        </div>
        <form class="d-flex flex-wrap gap-2"><select name="property_id" class="form-select min-w-200px"
                data-control="select2" data-placeholder="{{ __('notifications.all_properties') }}" data-width="220px"
                onchange="this.form.submit()">
                <option value="">{{ __('notifications.all_properties') }}</option>@foreach($properties as $property)
                    <option value="{{ $property->id }}" @selected(request('property_id') === $property->id)>
                {{ $property->name }}</option>@endforeach
            </select>
            <div class="input-group w-100 w-md-350px"><span class="input-group-text bg-white border-end-0"><i
                        class="bi bi-search"></i></span><input class="form-control border-start-0" name="search"
                    value="{{ request('search') }}" placeholder="{{ __('notifications.search') }}"></div>
        </form>
    </div>

    @forelse($notifications as $notification)
    @php($priority = $notification->priority instanceof \BackedEnum ? $notification->priority->value : $notification->priority)
    @php($status = $notification->status instanceof \BackedEnum ? $notification->status->value : $notification->status)
    @php($channel = $notification->channel instanceof \BackedEnum ? $notification->channel->value : $notification->channel)
    @php([$color, $icon] = $priorityStyles[$priority] ?? $priorityStyles['info'])
    @php($rate = $notification->recipient_count ? round(($notification->read_count / $notification->recipient_count) * 100) : 0)
    <button type="button" class="card border-0 shadow-sm mb-4 w-100 text-start" data-bs-toggle="modal"
        data-bs-target="#notification-{{ $notification->batch_id }}">
        <div class="card-body py-5">
            <div class="d-flex gap-4">
                <span class="symbol symbol-45px"><span class="symbol-label bg-light-{{ $color }}"><i
                            class="bi {{ $icon }} text-{{ $color }} fs-3"></i></span></span>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center flex-wrap gap-2"><span
                            class="fw-bold fs-5 text-gray-900">{{ $notification->title }}</span><span
                            class="badge badge-light-{{ $color }} text-capitalize"><i
                                class="bi {{ $icon }} me-1"></i>{{ $priority }}</span><span
                            class="badge badge-light-{{ $statusStyles[$status] ?? 'secondary' }} text-capitalize">{{ $status }}</span>
                    </div>
                    <div class="text-muted text-truncate mt-1">{{ $notification->body ?: 'No message content.' }}</div>
                    <div class="d-flex flex-wrap gap-5 mt-3 text-muted fs-7"><span><i
                                class="bi bi-people me-1"></i>{{ $notification->recipient_label }}</span><span><i
                                class="bi bi-phone me-1"></i>{{ str_replace('_', ' + ', ucfirst($channel)) }}</span><span>{{ $notification->read_count }}/{{ $notification->recipient_count }}
                            read</span><span>{{ \Carbon\Carbon::parse($notification->send_at)->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>
            @if($status === 'sent')
                <div class="progress h-4px mt-4">
                    <div class="progress-bar bg-success" style="width: {{ $rate }}%"></div>
            </div>@endif
        </div>
    </button>
    <div class="modal fade" id="notification-{{ $notification->batch_id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div><span class="badge badge-light-{{ $color }} text-capitalize me-2">{{ $priority }}</span><span
                            class="badge badge-light-{{ $statusStyles[$status] ?? 'secondary' }} text-capitalize">{{ $status }}</span>
                    </div><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-8">
                    <h3>{{ $notification->title }}</h3>
                    <p class="text-gray-700 fs-6 lh-lg mt-5">{{ $notification->body ?: 'No message content.' }}</p>
                    <div class="row g-2 mt-2">
                        <div class="col-6 mb-2">
                            <div class="bg-light rounded p-4"><span
                                    class="text-muted d-block">{{ __('notifications.recipients') }}</span><strong>{{ $notification->recipient_label }}</strong>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="bg-light rounded p-4"><span
                                    class="text-muted d-block">{{ __('notifications.channel') }}</span><strong>{{ ucfirst(str_replace('_', ' ', $channel)) }}</strong>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="bg-light rounded p-4"><span
                                    class="text-muted d-block">{{ __('notifications.delivery_time') }}</span><strong>{{ \Carbon\Carbon::parse($notification->send_at)->format('d M, H:i') }}</strong>
                            </div>
                        </div>
                    </div>@if($status === 'sent')
                        <div class="bg-light-success rounded border border-success p-5 mt-6">
                            <div class="d-flex justify-content-between">
                                <div><span
                                        class="text-success text-uppercase fw-bold fs-7">{{ __('notifications.delivery_stats') }}</span>
                                    <div class="mt-2">Sent to {{ $notification->recipient_count }} recipients</div>
                                </div>
                                <div class="text-end"><span
                                        class="fs-2 fw-bold text-success">{{ $notification->read_count }}</span>
                                    <div class="text-muted">read · {{ $rate }}%</div>
                                </div>
                            </div>
                            <div class="progress h-6px mt-4">
                                <div class="progress-bar bg-success" style="width: {{ $rate }}%"></div>
                            </div>
                    </div>@endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center py-15"><i class="bi bi-bell fs-3x text-muted"></i>
            <h4 class="mt-4">{{ __('notifications.none_found') }}</h4>
            <p class="text-muted">{{ __('notifications.first_notification') }}</p>
        </div>
    </div>
    @endforelse
    @if($notifications->hasPages())
    <div class="d-flex justify-content-end mt-6">{{ $notifications->links('pagination::bootstrap-4') }}</div>@endif
</div>
@endsection