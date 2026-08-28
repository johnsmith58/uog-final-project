@extends('layouts.master')
@section('title', __('default.payment_review'))
@section('breadcrumb', __('default.charge_types'))
@section('breadcrumb-info', __('default.payment_review'))
@section('content')
@php($currency = config('system.currency', '฿'))
<div class="container">
    {{-- <div class="nav nav-pills mb-7"><a class="btn btn-sm btn-light"
            href="{{ route('admin.charge-types.index') }}">{{ __('default.charge_types') }}</a><a
            class="btn btn-sm btn-light ms-2"
            href="{{ route('admin.generated-charges.index') }}">{{ __('default.generated_charges') }}</a><a
            class="btn btn-sm btn-primary ms-2"
            href="{{ route('admin.payment-review.index') }}">{{ __('default.payment_review') }} <span
                class="badge badge-circle badge-light-warning ms-1">{{ $summary['pending_count'] }}</span></a></div> --}}
    <div class="row g-2 mb-4">
        <div class="col-md-4">
            <div class="card bg-light-warning">
                <div class="card-body">
                    <div class="text-uppercase fw-bold fs-7">{{ __('ui.awaiting_review') }}</div>
                    <div class="fs-2 fw-bold">{{ $summary['pending_count'] }}</div>
                    <span>{{ formatMoney($summary['pending_amount'], 2) }} total</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light-success">
                <div class="card-body">
                    <div class="text-uppercase fw-bold fs-7">{{ __('default.verified') }}</div>
                    <div class="fs-2 fw-bold">{{ $summary['verified_count'] }}</div>
                    <span>{{ __('ui.invoices_created') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light-danger">
                <div class="card-body">
                    <div class="text-uppercase fw-bold fs-7">{{ __('default.rejected') }}</div>
                    <div class="fs-2 fw-bold">{{ $summary['rejected_count'] }}</div><span>Returned to payer</span>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h4 class="text-muted text-uppercase fs-7 mb-0">All Submitted Payment Evidence</h4>
        <div class="nav nav-pills gap-2">
            <a class="btn btn-sm {{ $selectedStatus ? 'btn-light' : 'btn-primary' }}"
                href="{{ route('admin.payment-review.index') }}">All</a>
            @foreach(\App\Enums\PaymentStatusEnum::cases() as $status)
                <a class="btn btn-sm {{ $selectedStatus === $status->value ? 'btn-primary' : 'btn-light' }}"
                    href="{{ route('admin.payment-review.index', ['status' => $status->value]) }}">{{ $status->label() }}</a>
            @endforeach
        </div>
    </div>
    @forelse($payments as $payment)
    @php($evidence = $payment->evidences->first())
    <div class="card mb-4">
        <div class="card-body p-6">
            <div class="d-flex justify-content-between gap-4">
                <div class="d-flex gap-4">
                    <div class="symbol symbol-45px"><span class="symbol-label bg-light"><i
                                class="bi bi-credit-card fs-2"></i></span></div>
                    <div>
                        <div class="d-flex gap-2 align-items-center">
                            <h4 class="mb-0">{{ $payment->charge?->title }}</h4><span
                                class="badge badge-light-primary">{{ $payment->charge?->chargeType?->category }}</span>
                        </div>
                        <div class="text-muted">{{ $payment->user?->name }} ·
                            {{ $payment->charge?->unit?->property?->name }} · Unit {{ $payment->charge?->unit?->code }}
                            · {{ $payment->charge?->billing_month?->format('Y-m') }}
                        </div>
                        <div class="mt-2"><strong>Paid:
                                {{ formatMoney($payment->amount, 2) }}</strong><span
                                class="ms-4">{{ $payment->payment_method_type?->label() }}</span><span
                                class="ms-4">{{ $payment->paid_at?->format('d M Y') }}</span><span
                                class="ms-4">{{ $payment->reference_no }}</span></div>@if($payment->remark)
                                <div class="text-muted fst-italic mt-2">“{{ $payment->remark }}”</div>@endif
                    </div>
                </div>
                <div class="text-end"><span
                        class="badge badge-light-{{ $payment->status->value === 'verified' ? 'success' : ($payment->status->value === 'rejected' ? 'danger' : 'warning') }}">{{ $payment->status->label() }}</span>@if($evidence)<a
                            class="d-block text-primary mt-3" target="_blank" href="{{ $evidence->url }}"><i
                        class="bi bi-download"></i> {{ $evidence->original_name ?? 'View evidence' }}</a>@endif
                </div>
            </div>
            @if($payment->status === \App\Enums\PaymentStatusEnum::PENDING && $reviewablePaymentIds->contains($payment->id))
                @can('update_invoice')
                    <div class="border-top mt-5 pt-4">
                        <form method="POST" action="{{ route('admin.payments.update') }}"
                            class="d-inline-flex flex-wrap gap-2 payment-review-action-form">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                            <input type="hidden" name="redirect_to" value="payment-review">
                            <input type="hidden" name="status" value="">
                            <button type="button" class="btn btn-sm btn-success payment-review-action" data-status="verify">
                                <i class="bi bi-check2-circle"></i> {{ __('ui.verify_create_invoice') }}
                            </button>
                            <button type="button" class="btn btn-sm btn-light-danger payment-review-action"
                                data-status="reject">
                                <i class="bi bi-x-circle"></i> {{ __('ui.reject_payment') }}
                            </button>
                        </form>
                    </div>
                @endcan
            @elseif($payment->status === \App\Enums\PaymentStatusEnum::PENDING)
                <div class="border-top mt-5 pt-4 text-muted"><i class="bi bi-shield-lock me-1"></i>Awaiting review by the
                    assigned landlord or property manager</div>
            @elseif($payment->invoice)
                <div class="border-top mt-5 pt-4 text-success"><i class="bi bi-receipt me-1"></i>Invoice
                    {{ $payment->invoice->invoice_no }} created
                </div>
            @endif
        </div>
    </div>
    @empty <div class="card">
        <div class="card-body text-center py-12 text-muted">{{ __('ui.no_payments_waiting') }}</div>
    </div>@endforelse
    @if($payments->hasPages())
    <div class="d-flex justify-content-end">{{ $payments->links('pagination::bootstrap-4') }}</div>@endif
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.payment-review-action').forEach(function (button) {
                button.addEventListener('click', function () {
                    const form = button.closest('.payment-review-action-form');
                    const status = button.dataset.status;
                    const isVerify = status === 'verify';

                    Swal.fire({
                        title: isVerify ? 'Verify this payment?' : 'Reject this payment?',
                        text: isVerify
                            ? 'The payment will be verified and an invoice will be created.'
                            : 'The payment will be rejected so the payer can submit new evidence.',
                        icon: isVerify ? 'question' : 'warning',
                        showCancelButton: true,
                        buttonsStyling: false,
                        reverseButtons: true,
                        focusCancel: !isVerify,
                        confirmButtonText: isVerify ? 'Yes, verify payment' : 'Yes, reject payment',
                        cancelButtonText: 'Cancel',
                        customClass: {
                            confirmButton: isVerify ? 'btn btn-success ms-3' : 'btn btn-danger ms-3',
                            cancelButton: 'btn btn-light'
                        }
                    }).then(function (result) {
                        if (!result.isConfirmed) {
                            return;
                        }

                        form.querySelector('input[name="status"]').value = status;
                        button.disabled = true;
                        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
                        form.submit();
                    });
                });
            });
        });
    </script>
@endpush