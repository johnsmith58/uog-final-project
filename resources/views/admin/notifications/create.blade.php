@extends('layouts.master')

@section('title', 'New Notification')
@section('breadcrumb', 'Notifications')
@section('breadcrumb-info', 'Compose')

@push('style')
<style>
    .notification-choice { cursor: pointer; border: 1px solid #d9e1ee; transition: .15s ease; }
    .notification-choice:has(input:checked) { border-color: #20b2a6; background: #edfbf8; color: #087a70; }
    .notification-choice input { position: absolute; opacity: 0; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-6"><h2 class="mb-0">New Notification</h2><a class="text-muted" href="{{ route('admin.notifications.index') }}"><i class="bi bi-x-lg me-1"></i>Close</a></div>
    <x-errors />
    <form method="POST" action="{{ route('admin.notifications.store') }}" id="notification-form">@csrf
        <input type="hidden" name="action" id="notification-action" value="send">
        <div class="row g-6">
            <div class="col-xl-8">
                <div class="card mb-6"><div class="card-body p-7"><h5 class="text-uppercase text-muted fs-7 mb-6">Message content</h5><div class="mb-5"><label class="form-label required">Title</label><input class="form-control" name="title" value="{{ old('title') }}" placeholder="Notification title" maxlength="255"></div><div><label class="form-label required">Message Body <span class="text-muted fw-normal ms-2">Use [placeholder] for dynamic values</span></label><textarea class="form-control" name="body" rows="6" maxlength="5000" placeholder="Write your notification message here. Use placeholders like [owner_name], [unit_number], [due_date], [amount], etc.">{{ old('body') }}</textarea><div class="text-muted fs-7 mt-2"><span id="character-count">0</span> characters</div></div></div></div>
                <div class="card"><div class="card-body p-7"><h5 class="text-uppercase text-muted fs-7 mb-6">Recipients</h5><div class="row g-3">
                    @foreach([['all_owners','bi-people','All Owners',$owners->count()],['all_tenants','bi-people','All Tenants',$tenants->count()],['everyone','bi-people','Everyone',$owners->count()+$tenants->count()],['specific_owner','bi-person','Specific Owner',''],['specific_tenant','bi-person','Specific Tenant',''],['property','bi-buildings','By Property','']] as [$value,$icon,$label,$count])
                    <div class="col-md-4"><label class="notification-choice rounded p-4 d-flex justify-content-between w-100 h-100"><input type="radio" name="recipient_type" value="{{ $value }}" @checked(old('recipient_type', 'all_owners') === $value)><span><i class="bi {{ $icon }} me-2"></i>{{ $label }}</span><span class="text-muted">{{ $count }}</span></label></div>
                    @endforeach
                </div>
                <div id="specific-owner-panel" class="mt-5 d-none"><label class="form-label">Select owners</label><select class="form-select" name="recipient_ids[]" multiple size="5">@foreach($owners as $owner)<option value="{{ $owner->id }}" @selected(in_array($owner->id, old('recipient_ids', [])))>{{ $owner->name }}</option>@endforeach</select></div>
                <div id="specific-tenant-panel" class="mt-5 d-none"><label class="form-label">Select tenants</label><select class="form-select" name="recipient_ids[]" multiple size="5" disabled>@foreach($tenants as $tenant)<option value="{{ $tenant->id }}" @selected(in_array($tenant->id, old('recipient_ids', [])))>{{ $tenant->name }}</option>@endforeach</select></div>
                <div id="property-panel" class="mt-5 d-none"><label class="form-label">Property</label><select class="form-select" name="property_id" disabled><option value="">Select property</option>@foreach($properties as $property)<option value="{{ $property->id }}" @selected(old('property_id') === $property->id)>{{ $property->name }}</option>@endforeach</select></div>
                <div class="bg-light-success rounded text-success p-4 mt-5"><i class="bi bi-people me-2"></i><span id="recipient-summary">{{ $owners->count() }} recipients selected</span></div></div></div>
            </div>
            <div class="col-xl-4">
                <div class="card mb-6"><div class="card-body p-7"><h5 class="text-uppercase text-muted fs-7 mb-6">Settings</h5><label class="form-label">Priority</label><div class="d-grid gap-2 mb-6">@foreach([['info','bi-info-circle','Info'],['reminder','bi-clock','Reminder'],['warning','bi-exclamation-triangle','Warning'],['urgent','bi-bell','Urgent']] as [$value,$icon,$label])<label class="notification-choice rounded p-3"><input type="radio" name="priority" value="{{ $value }}" @checked(old('priority','info') === $value)><i class="bi {{ $icon }} me-2"></i>{{ $label }}</label>@endforeach</div><label class="form-label">Delivery Channel</label><div class="d-grid gap-2">@foreach([['in_app','bi-phone','In-App Only'],['email','bi-envelope','Email Only'],['both','bi-bell','In-App + Email']] as [$value,$icon,$label])<label class="notification-choice rounded p-3"><input type="radio" name="channel" value="{{ $value }}" @checked(old('channel','in_app') === $value)><i class="bi {{ $icon }} me-2"></i>{{ $label }}</label>@endforeach</div></div></div>
                <div class="card mb-6"><div class="card-body p-7"><h5 class="text-uppercase text-muted fs-7 mb-6">Send time</h5><div class="d-grid gap-2"><label class="notification-choice rounded p-3"><input type="radio" name="send_time" value="now" @checked(old('send_time','now') === 'now')><i class="bi bi-send me-2"></i>Send Immediately</label><label class="notification-choice rounded p-3"><input type="radio" name="send_time" value="later" @checked(old('send_time') === 'later')><i class="bi bi-clock me-2"></i>Schedule for Later</label></div><div id="schedule-panel" class="mt-4 d-none"><label class="form-label">Delivery date and time</label><input class="form-control" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"></div></div></div>
                <button class="btn btn-primary w-100 mb-3" type="submit" onclick="document.getElementById('notification-action').value='send'"><i class="bi bi-send"></i> Send Notification</button>
                <button class="btn btn-light w-100" type="submit" onclick="document.getElementById('notification-action').value='draft'">Save as Draft</button>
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
        ['specific_owner','specific_tenant','property'].forEach(key => {
            const panel = document.getElementById(key.replaceAll('_','-') + '-panel');
            const active = type === key;
            panel.classList.toggle('d-none', !active);
            panel.querySelectorAll('select').forEach(input => input.disabled = !active);
        });
        const selected = type === 'specific_owner' || type === 'specific_tenant' ? document.querySelectorAll(`#${type.replaceAll('_','-')}-panel option:checked`).length : (counts[type] ?? 'Property');
        document.getElementById('recipient-summary').textContent = `${selected} recipient${selected === 1 ? '' : 's'} selected`;
        document.getElementById('schedule-panel').classList.toggle('d-none', document.querySelector('[name="send_time"]:checked')?.value !== 'later');
    };
    document.getElementById('notification-form').addEventListener('input', update);
    document.getElementById('notification-form').addEventListener('change', update);
    update();
});
</script>
@endpush
