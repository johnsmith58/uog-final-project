@extends('layouts.master')
@section('title', __('portal.tenant_portal'))
@section('breadcrumb', __('portal.tenant_portal'))
@section('breadcrumb-info', __('portal.overview'))
@section('content')
    @php $currency = config('system.currency', '฿');
    $days = $lease?->end_date
        ? (int) now()->startOfDay()->diffInDays($lease->end_date->copy()->startOfDay(), false)
        : null; @endphp
    <div class="container"><x-tenant-portal-menu />
        <h2 class="mb-6 fs-3 fw-bold">{{ __('portal.hello', ['name' => $tenant->name]) }}</h2>
        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-start"><i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i><div>{{ $errors->first() }}</div></div>
        @endif
        @if($lease)
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-uppercase fs-7">{{ __('portal.your_unit') }}</div>
                            <div class="fs-1 fw-bold">{{ $lease->unit?->code }}</div>
                            <div>{{ $lease->unit?->property?->name }} — {{ $lease->unit?->building?->name }} ·
                                {{ __('portal.floor') }} {{ $lease->unit?->floor }}</div>
                        </div>
                        <div class="text-end">
                            <div class="text-uppercase fs-7">{{ __('portal.monthly_rent') }}</div>
                            <div class="fs-2 fw-bold">{{ formatMoney($lease->montly_rent_fee) }}</div>
                        </div>
                    </div>
                    <div class="row mt-5 border-top pt-4">
                        <div class="col-md-4">{{ __('portal.type') }}<br><b>{{ $lease->unit?->unit_type?->label() }}</b></div>
                        <div class="col-md-4">{{ __('portal.area') }}<br><b>{{ $lease->unit?->area }} m²</b></div>
                        <div class="col-md-4">{{ __('portal.lease_ends') }}<br><b>{{ $lease->end_date?->format('d M Y') }}</b>
                        </div>
                    </div>
                </div>
        </div>@else<div class="alert alert-info">{{ __('portal.no_active_lease') }}</div>@endif
        <div class="row g-2 mb-2">
            <div class="col-md-4 mb-1">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold text-uppercase fs-7">{{ __('portal.lease_remaining') }}</div>
                        <div class="fs-2 fw-bold {{ $days !== null && $days < 0 ? 'text-danger' : 'text-primary' }}">
                            {{ $days === null ? '—' : ($days < 0 ? __('portal.expired') : __('portal.days', ['count' => $days])) }}
                        </div>
                        <div class="text-muted fs-7">
                            {{ __('portal.until', ['date' => $lease?->end_date?->format('d M Y') ?? '—']) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-1">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold text-uppercase fs-7">{{ __('portal.pending_payment') }}</div>
                        <div class="fs-2 fw-bold {{ $pendingCharges->isEmpty() ? 'text-success' : 'text-warning' }}">
                            {{ $pendingCharges->isEmpty() ? __('portal.all_clear') : formatMoney($pendingCharges->sum('balance_amount')) }}
                        </div>
                        <div class="text-muted fs-7">
                            {{ __('portal.outstanding_charges', ['count' => $pendingCharges->count()]) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-1">
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold text-uppercase fs-7">{{ __('portal.open_requests') }}</div>
                        <div class="fs-2 fw-bold text-warning">{{ $openRequests }}</div>
                        <div class="text-muted fs-7">{{ __('portal.maintenance_requests') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-6">
            <div class="card-header">
                <h3 class="card-title"><i class="bi bi-house-check me-2 text-primary"></i>{{ __('default.monthly_rent_payments') }}</h3>
                <div class="card-toolbar text-muted">Only monthly rent charges for your active lease</div>
            </div>
            <div class="table-responsive">
                <table class="table table-row-bordered align-middle mb-0">
                    <thead><tr class="text-muted text-uppercase fs-7"><th class="ps-5">{{ __('default.billing_month') }}</th><th>{{ __('default.unit') }}</th><th>{{ __('default.amount_due') }}</th><th>{{ __('default.due_date') }}</th><th>{{ __('default.status') }}</th><th class="text-end pe-5">{{ __('default.action') }}</th></tr></thead>
                    <tbody>
                    @forelse($rentCharges as $charge)
                        @php
                            $pendingPayment = $charge->payments->first(fn ($payment) => $payment->status?->value === 'pending');
                            $invoicePayment = $charge->payments->first(fn ($payment) => $payment->invoice !== null);
                            $payable = in_array($charge->status->value, ['pending', 'overdue', 'partially_paid'], true);
                        @endphp
                        <tr>
                            <td class="ps-5"><div class="fw-bold">{{ $charge->billing_month?->format('F Y') }}</div><div class="text-muted fs-8">{{ $charge->charge_no }}</div></td>
                            <td>{{ $charge->unit?->code ?? $lease?->unit?->code }}</td>
                            <td class="fw-bold">{{ formatMoney($charge->balance_amount) }}</td>
                            <td>{{ $charge->due_date?->format('d M Y') }}</td>
                            <td>
                                @if($invoicePayment)<span class="badge badge-light-success">Invoice Created</span>
                                @elseif($pendingPayment)<span class="badge badge-light-warning">Awaiting Review</span>
                                @else<span class="badge badge-light-{{ $charge->status->value === 'overdue' ? 'danger' : 'primary' }}">{{ $charge->status->label() }}</span>@endif
                            </td>
                            <td class="text-end pe-5">
                                @if($payable && !$pendingPayment && !$invoicePayment)
                                    <button type="button" class="btn btn-sm btn-primary tenant-pay-rent"
                                        data-id="{{ $charge->id }}" data-title="{{ $charge->title }}"
                                        data-month="{{ $charge->billing_month?->format('F Y') }}"
                                        data-amount="{{ formatMoney($charge->balance_amount) }}"
                                        data-bs-toggle="modal" data-bs-target="#tenant-rent-payment-modal">
                                        <i class="bi bi-upload me-1"></i>Submit Evidence
                                    </button>
                                @elseif($pendingPayment)<span class="text-muted fs-7">Submitted {{ $pendingPayment->created_at?->format('d M Y') }}</span>
                                @else<span class="text-success fs-7"><i class="bi bi-check-circle me-1"></i>Paid</span>@endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-10">No monthly rent charges found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('portal.lease_property_contact') }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="fw-bold fs-7">{{ strtoupper(__('portal.unit_owner')) }}</div>
                        <div class="bg-light rounded p-4 mt-2"><b>{{ $owner?->name ?? '—' }}</b><br><span
                                class="text-muted">{{ $owner?->phone_number ?? '—' }}</span></div>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-bold fs-7">{{ strtoupper(__('portal.property_management')) }}</div>
                        <div class="bg-light rounded p-4 mt-2"><b>{{ __('portal.management_office') }}</b><br><span
                                class="text-muted">{{ __('portal.office_hours') }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="tenant-rent-payment-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('tenant.rent-payments.store') }}" enctype="multipart/form-data" class="modal-content">
                @csrf
                <input type="hidden" name="charge_id" id="tenant-rent-charge-id" value="{{ old('charge_id') }}">
                <div class="modal-header"><h3 class="modal-title">Submit Monthly Rent Payment</h3><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="bg-light-primary rounded p-4 mb-5"><div class="fw-bold" id="tenant-rent-title"></div><div class="text-muted" id="tenant-rent-month"></div><div class="fs-3 fw-bold text-primary mt-1" id="tenant-rent-amount"></div></div>
                    <div class="row">
                        <div class="col-6 mb-4"><label class="form-label required">Payment Date</label><input type="date" name="paid_at" class="form-control" value="{{ old('paid_at', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required></div>
                        <div class="col-6 mb-4"><label class="form-label required">Payment Method</label><select name="payment_method_type" class="form-select" required>@foreach(\App\Enums\PaymentMethodTypeEnum::cases() as $method)<option value="{{ $method->value }}" @selected(old('payment_method_type') === $method->value)>{{ $method->label() }}</option>@endforeach</select></div>
                    </div>
                    <div class="mb-4"><label class="form-label">Reference No.</label><input name="reference_no" value="{{ old('reference_no') }}" class="form-control" maxlength="255"></div>
                    <div class="mb-4"><label class="form-label required">Payment Evidence</label><input type="file" name="evidence" id="tenant-rent-evidence" class="form-control" accept=".jpg,.jpeg,.png,.pdf" data-max-size="1572864" required><div class="text-muted fs-8 mt-2">JPG, PNG or PDF. Maximum size: 1.5 MB.</div><div class="text-danger fs-7 mt-2 d-none" id="tenant-rent-evidence-size-error">The evidence file must not be larger than 1.5 MB.</div>@error('evidence')<div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror</div>
                    <div><label class="form-label">Note</label><textarea name="remark" class="form-control" maxlength="2000">{{ old('remark') }}</textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Submit for Review</button></div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.tenant-pay-rent');
    const populateModal = function (button) {
        document.getElementById('tenant-rent-charge-id').value = button.dataset.id;
        document.getElementById('tenant-rent-title').textContent = button.dataset.title;
        document.getElementById('tenant-rent-month').textContent = button.dataset.month;
        document.getElementById('tenant-rent-amount').textContent = button.dataset.amount;
    };
    buttons.forEach(button => button.addEventListener('click', () => populateModal(button)));
    document.getElementById('tenant-rent-evidence')?.addEventListener('change', function () {
        const oversized = this.files.length && this.files[0].size > Number(this.dataset.maxSize);
        document.getElementById('tenant-rent-evidence-size-error').classList.toggle('d-none', !oversized);
        if (oversized) this.value = '';
    });
    @if($errors->any() && old('charge_id'))
        const failedButton = document.querySelector('.tenant-pay-rent[data-id="{{ old('charge_id') }}"]');
        if (failedButton) { populateModal(failedButton); bootstrap.Modal.getOrCreateInstance(document.getElementById('tenant-rent-payment-modal')).show(); }
    @endif
});
</script>
@endpush
