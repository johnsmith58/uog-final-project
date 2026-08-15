@extends('layouts.master')

@section('title', __('notifications.new_notification'))
@section('breadcrumb', __('notifications.notifications'))
@section('breadcrumb-info', __('notifications.compose'))

@push('style')
<style>
    .notification-choice { cursor: pointer; border: 1px solid #d9e1ee; transition: .15s ease; }
    .notification-choice:has(input:checked) { border-color: #20b2a6; background: #edfbf8; color: #087a70; }
    .notification-choice input { position: absolute; opacity: 0; }
    .notification-owner-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; max-height: 280px; padding: .25rem; overflow-y: auto; }
    .notification-owner-option { display: flex; align-items: center; gap: .75rem; min-height: 58px; padding: .7rem .85rem; margin: 0; background: #f8fbfe; border: 1px solid #dce7f2; border-radius: .7rem; cursor: pointer; transition: .18s ease; }
    .notification-owner-option:hover { background: #f0f8ff; border-color: #a9d3f8; transform: translateY(-1px); }
    .notification-owner-option:has(input:checked) { background: #eafaf7; border-color: #20b2a6; box-shadow: 0 3px 10px rgba(32, 178, 166, .1); }
    .notification-owner-avatar { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; flex: 0 0 36px; color: #2782d8; font-weight: 700; background: #e5f2ff; border-radius: 50%; }
    .notification-owner-option:has(input:checked) .notification-owner-avatar { color: #fff; background: #20b2a6; }
    .notification-owner-details { min-width: 0; flex: 1 1 auto; }
    .notification-owner-name, .notification-owner-email { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .notification-owner-name { color: #27364b; font-weight: 600; }
    .notification-owner-email { color: #96a4b7; font-size: .75rem; }
    .notification-owner-option .form-check-input { position: static; flex: 0 0 auto; margin: 0; opacity: 1; }
    body.dark-mode .notification-owner-option { background: #122740; border-color: #294a6c; }
    body.dark-mode .notification-owner-name { color: #e4edf7; }
    body.dark-mode .notification-owner-option:has(input:checked) { background: #123d3c; border-color: #20b2a6; }
    @media (max-width: 767.98px) { .notification-owner-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-8">
        <h2 class="text-xl mb-2 font-semibold">{{ __('notifications.new_notification') }}</h2>
        <a class="text-muted" href="{{ route('admin.notifications.index') }}">
            <i class="bi bi-x-lg me-1"></i>{{ __('notifications.close') }}
        </a>
    </div>
    <x-errors />
    <form method="POST" action="{{ route('admin.notifications.store') }}" id="notification-form">@csrf
        <input type="hidden" name="action" id="notification-action" value="send">
        <div class="row g-6">
            <div class="col-xl-8">
                <div class="card mb-6"><div class="card-body p-7"><h5 class="text-uppercase text-muted fs-7 mb-6">{{ __('notifications.message_content') }}</h5><div class="mb-5"><label class="form-label required">{{ __('notifications.title') }}</label><input class="form-control" name="title" value="{{ old('title') }}" placeholder="{{ __('notifications.title_placeholder') }}" maxlength="255"></div><div><label class="form-label required">{{ __('notifications.message_body') }} <span class="text-muted fw-normal ms-2">{{ __('notifications.dynamic_values') }}</span></label><textarea class="form-control" name="body" rows="6" maxlength="5000" placeholder="{{ __('notifications.body_placeholder') }}">{{ old('body') }}</textarea><div class="text-muted fs-7 mt-2"><span id="character-count">0</span> {{ __('notifications.characters') }}</div></div></div></div>
                <div class="card"><div class="card-body p-7"><h5 class="text-uppercase text-muted fs-7 mb-6">{{ __('notifications.recipient_options') }}</h5><div class="row g-3">
                    @foreach([['all_owners','bi-people',__('notifications.all_owners'),$owners->count()],['all_tenants','bi-people',__('notifications.all_tenants'),$tenants->count()],['everyone','bi-people',__('notifications.everyone'),$owners->count()+$tenants->count()],['specific_owner','bi-person',__('notifications.specific_owner'),''],['specific_tenant','bi-person',__('notifications.specific_tenant'),''],['property','bi-buildings',__('notifications.by_property'),'']] as [$value,$icon,$label,$count])
                    <div class="col-md-4 mb-2"><label class="notification-choice rounded p-4 d-flex justify-content-between w-100 h-100"><input type="radio" name="recipient_type" value="{{ $value }}" @checked(old('recipient_type', 'all_owners') === $value)><span><i class="bi {{ $icon }} me-2"></i>{{ $label }}</span><span class="text-muted">{{ $count }}</span></label></div>
                    @endforeach
                </div>
                <div id="specific-owner-panel" class="mt-5 d-none">
                    <label class="form-label mb-3">{{ __('notifications.select_owners') }}</label>
                    <div class="notification-owner-grid">
                        @forelse($owners as $owner)
                            <label class="notification-owner-option" for="notification-owner-{{ $owner->id }}">
                                <span class="notification-owner-avatar">{{ str($owner->name)->substr(0, 1)->upper() }}</span>
                                <span class="notification-owner-details">
                                    <span class="notification-owner-name">{{ $owner->name }}</span>
                                    <span class="notification-owner-email">{{ $owner->email }}</span>
                                </span>
                                <input class="form-check-input" type="checkbox" name="recipient_ids[]"
                                    id="notification-owner-{{ $owner->id }}" value="{{ $owner->id }}"
                                    @checked(in_array($owner->id, old('recipient_ids', [])))>
                            </label>
                        @empty
                            <div class="text-muted p-4">{{ __('ui.no_property_owners_available') }}</div>
                        @endforelse
                    </div>
                </div>
                <div id="specific-tenant-panel" class="mt-5 d-none"><label class="form-label">{{ __('notifications.select_tenants') }}</label><select class="form-select" name="recipient_ids[]" multiple size="5" disabled>@foreach($tenants as $tenant)<option value="{{ $tenant->id }}" @selected(in_array($tenant->id, old('recipient_ids', [])))>{{ $tenant->name }}</option>@endforeach</select></div>
                <div class="bg-light-success rounded text-success p-4 mt-5"><i class="bi bi-people me-2"></i><span id="recipient-summary">{{ __('notifications.recipients_selected', ['count' => $owners->count()]) }}</span></div></div></div>
            </div>
            <div class="col-xl-4">
                <div class="card mb-6"><div class="card-body p-7"><h5 class="text-uppercase text-muted fs-7 mb-6">{{ __('notifications.settings') }}</h5><label class="form-label required">{{ __('notifications.property') }}</label><select class="form-select mb-6" name="property_id" data-control="select2" data-placeholder="{{ __('notifications.select_property') }}" data-width="100%" required><option value=""></option>@foreach($properties as $property)<option value="{{ $property->id }}" @selected(old('property_id') === $property->id)>{{ $property->name }}</option>@endforeach</select><label class="form-label">{{ __('notifications.priority') }}</label><div class="d-grid gap-2 mb-6">@foreach([['info','bi-info-circle',__('notifications.info')],['reminder','bi-clock',__('notifications.reminder')],['warning','bi-exclamation-triangle',__('notifications.warning')],['urgent','bi-bell',__('notifications.urgent')]] as [$value,$icon,$label])<label class="notification-choice rounded p-3"><input type="radio" name="priority" value="{{ $value }}" @checked(old('priority','info') === $value)><i class="bi {{ $icon }} me-2"></i>{{ $label }}</label>@endforeach</div><label class="form-label">{{ __('notifications.delivery_channel') }}</label><div class="d-grid gap-2">@foreach([['in_app','bi-phone',__('notifications.in_app_only')],['email','bi-envelope',__('notifications.email_only')],['both','bi-bell',__('notifications.in_app_email')]] as [$value,$icon,$label])<label class="notification-choice rounded p-3"><input type="radio" name="channel" value="{{ $value }}" @checked(old('channel','in_app') === $value)><i class="bi {{ $icon }} me-2"></i>{{ $label }}</label>@endforeach</div></div></div>
                <div class="card mb-6"><div class="card-body p-7"><h5 class="text-uppercase text-muted fs-7 mb-6">{{ __('notifications.send_time') }}</h5><div class="d-grid gap-2"><label class="notification-choice rounded p-3"><input type="radio" name="send_time" value="now" @checked(old('send_time','now') === 'now')><i class="bi bi-send me-2"></i>{{ __('notifications.send_immediately') }}</label><label class="notification-choice rounded p-3"><input type="radio" name="send_time" value="later" @checked(old('send_time') === 'later')><i class="bi bi-clock me-2"></i>{{ __('notifications.schedule_later') }}</label></div><div id="schedule-panel" class="mt-4 d-none"><label class="form-label">{{ __('notifications.delivery_datetime') }}</label><input class="form-control" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"></div></div></div>
                <button class="btn btn-primary w-100 mb-3" type="submit" onclick="document.getElementById('notification-action').value='send'"><i class="bi bi-send"></i> {{ __('notifications.send_notification') }}</button>
                <button class="btn btn-light w-100" type="submit" onclick="document.getElementById('notification-action').value='draft'">{{ __('notifications.save_draft') }}</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const counts = @json(['all_owners' => $owners->count(), 'all_tenants' => $tenants->count(), 'everyone' => $owners->count() + $tenants->count()]);
    const body = document.querySelector('[name="body"]');
    const update = () => {
        document.getElementById('character-count').textContent = body.value.length;
        const type = document.querySelector('[name="recipient_type"]:checked')?.value;
        ['specific_owner','specific_tenant'].forEach(key => {
            const panel = document.getElementById(key.replaceAll('_','-') + '-panel');
            const active = type === key;
            panel.classList.toggle('d-none', !active);
            panel.querySelectorAll('select, input').forEach(input => input.disabled = !active);
        });
        let selected;
        if (type === 'specific_owner') {
            selected = document.querySelectorAll('#specific-owner-panel input[name="recipient_ids[]"]:checked').length;
        } else if (type === 'specific_tenant') {
            selected = document.querySelectorAll('#specific-tenant-panel option:checked').length;
        } else {
            selected = counts[type] ?? 'Property';
        }
        document.getElementById('recipient-summary').textContent = `${selected} recipient${selected === 1 ? '' : 's'} selected`;
        document.getElementById('schedule-panel').classList.toggle('d-none', document.querySelector('[name="send_time"]:checked')?.value !== 'later');
    };
    document.getElementById('notification-form').addEventListener('input', update);
    document.getElementById('notification-form').addEventListener('change', update);
    update();
});
</script>
@endpush
