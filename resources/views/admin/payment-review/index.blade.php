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
                    <div class="fs-2 fw-bold">{{ $summary['rejected_count'] }}</div><span>{{ __('default.returned_to_payer') }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h4 class="text-muted text-uppercase fs-7 mb-0">{{ __('default.all_submitted_payment_evidence') }}</h4>
        <div class="nav nav-pills gap-2">
            <a class="btn btn-sm {{ $selectedStatus ? 'btn-light' : 'btn-primary' }}"
                href="{{ route('admin.payment-review.index') }}">All</a>
            @foreach(\App\Enums\PaymentStatusEnum::cases() as $status)
                <a class="btn btn-sm {{ $selectedStatus === $status->value ? 'btn-primary' : 'btn-light' }}"
                    href="{{ route('admin.payment-review.index', ['status' => $status->value]) }}">{{ $status->label() }}</a>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle gy-5 mb-0">
                <thead class="text-uppercase text-gray-600 fw-semibold bg-white">
                    <tr class="text-nowrap">
                        <th class="ps-7 min-w-225px">{{ __('default.payment') }}</th>
                        <th class="min-w-180px">{{ __('default.property') }} / {{ __('default.unit') }}</th>
                        <th class="min-w-140px">{{ __('default.amount') }}</th>
                        <th class="min-w-150px">{{ __('default.paid_at') }}</th>
                        <th class="min-w-150px">{{ __('default.evidence') }}</th>
                        <th class="min-w-125px">{{ __('default.status') }}</th>
                        <th class="text-end pe-7 min-w-200px">{{ __('default.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        @php($evidence = $payment->evidences->first())
                        <tr>
                            <td class="ps-7">
                                <div class="d-flex align-items-start gap-3">
                                    <span class="symbol symbol-40px">
                                        <span class="symbol-label bg-light-primary">
                                            <i class="bi bi-credit-card text-primary fs-3"></i>
                                        </span>
                                    </span>
                                    <div>
                                        <div class="fw-bold text-gray-900">{{ $payment->charge?->title ?? '—' }}</div>
                                        <div class="text-muted fs-7">{{ $payment->user?->name ?? '—' }}</div>
                                        @if($payment->charge?->chargeType?->category)
                                            <span class="badge badge-light-primary mt-1">{{ $payment->charge->chargeType->category }}</span>
                                        @endif
                                        @if($payment->remark)
                                            <div class="text-muted fst-italic fs-8 mt-1 text-truncate mw-225px"
                                                title="{{ $payment->remark }}">“{{ $payment->remark }}”</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $payment->charge?->unit?->property?->name ?? '—' }}</div>
                                <div class="text-muted fs-7">
                                    {{ __('default.unit') }} {{ $payment->charge?->unit?->code ?? '—' }}
                                    @if($payment->charge?->billing_month)
                                        · {{ $payment->charge->billing_month->format('Y-m') }}
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ formatMoney($payment->amount, 2) }}</div>
                                <div class="text-muted fs-7">{{ $payment->payment_method_type?->label() ?? '—' }}</div>
                            </td>
                            <td>
                                <div>{{ $payment->paid_at?->format('d M Y') ?? '—' }}</div>
                                <div class="text-muted fs-7">{{ $payment->reference_no ?: '—' }}</div>
                            </td>
                            <td>
                                @if($evidence)
                                    <a class="text-primary d-inline-flex align-items-center" target="_blank"
                                        rel="noopener noreferrer" href="{{ $evidence->url }}">
                                        <i class="bi bi-download me-2"></i>
                                        <span class="text-truncate mw-125px">
                                            {{ $evidence->original_name ?? __('default.evidence') }}
                                        </span>
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-light-{{ $payment->status->value === 'verified' ? 'success' : ($payment->status->value === 'rejected' ? 'danger' : 'warning') }}">
                                    {{ $payment->status->label() }}
                                </span>
                                @if($payment->invoice)
                                    <div class="text-success fs-8 mt-2">
                                        <i class="bi bi-receipt me-1"></i>{{ $payment->invoice->invoice_no }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-end pe-7">
                                @if($payment->status === \App\Enums\PaymentStatusEnum::PENDING && $reviewablePaymentIds->contains($payment->id))
                                    @can('update_invoice')
                                        <form method="POST" action="{{ route('admin.payments.update') }}"
                                            class="d-inline-flex flex-wrap justify-content-end gap-2 payment-review-action-form">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                                            <input type="hidden" name="redirect_to" value="payment-review">
                                            <input type="hidden" name="status" value="">
                                            <button type="button" class="btn btn-icon btn-sm btn-light-success payment-review-action"
                                                data-status="verify" title="{{ __('ui.verify_create_invoice') }}">
                                                <i class="bi bi-check2-circle"></i>
                                            </button>
                                            <button type="button" class="btn btn-icon btn-sm btn-light-danger payment-review-action"
                                                data-status="reject" title="{{ __('ui.reject_payment') }}">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    @endcan
                                @elseif($payment->status === \App\Enums\PaymentStatusEnum::PENDING)
                                    <span class="text-muted fs-8 d-inline-flex align-items-center mw-175px text-start">
                                        <i class="bi bi-shield-lock me-2"></i>Awaiting assigned reviewer
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-muted">
                                {{ __('ui.no_payments_waiting') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="card-body d-flex justify-content-end">
                {{ $payments->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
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
