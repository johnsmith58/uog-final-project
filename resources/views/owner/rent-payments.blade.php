@extends('layouts.master')
@section('title', 'Tenant Rent Payments')
@section('breadcrumb', 'Owner Portal')
@section('breadcrumb-info', 'Tenant Rent Payments')
@section('content')
<div class="container">
    {{-- <x-owner-portal-menu /> --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-6">
        <div>
            <h2 class="fs-3 fw-bold mb-1">Tenant Rent Payments</h2>
            <div class="text-muted">Review monthly rent evidence submitted for your units.</div>
        </div>
        <x-owner-property-filter :owner-properties="$ownerProperties" :selected-property-id="$selectedPropertyId" />
    </div>
    @if($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}</div>
    @endif
    <div class="row g-3 mb-6">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-uppercase fw-bold fs-7">Awaiting Review</div>
                    <div class="fs-2x fw-bold text-warning">{{ $summary['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-uppercase fw-bold fs-7">Verified</div>
                    <div class="fs-2x fw-bold text-success">{{ $summary['verified'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-uppercase fw-bold fs-7">Rent Invoiced</div>
                    <div class="fs-2x fw-bold text-primary">{{ formatMoney($summary['rent_collected']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-6">
        <div class="card-header">
            <h3 class="card-title">Submitted Payment Evidence</h3>
            <div class="card-toolbar text-muted">{{ $payments->total() }} submissions</div>
        </div>
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle mb-0">
                <thead>
                    <tr class="text-muted text-uppercase fs-7">
                        <th class="ps-5">Tenant & Charge</th>
                        <th>Property / Unit</th>
                        <th>Amount</th>
                        <th>Submitted</th>
                        <th>Evidence</th>
                        <th>Status</th>
                        <th class="text-end pe-5">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    @php($evidence = $payment->evidences->first())
                    <tr>
                        <td class="ps-5">
                            <div class="fw-bold">{{ $payment->user?->name }}</div>
                            <div class="text-muted fs-7">{{ $payment->charge?->title }}</div>
                        </td>
                        <td>
                            <div>{{ $payment->charge?->unit?->property?->name }}</div>
                            <div class="fw-bold">Unit {{ $payment->charge?->unit?->code }}</div>
                        </td>
                        <td class="fw-bold">{{ formatMoney($payment->amount) }}</td>
                        <td>{{ $payment->paid_at?->format('d M Y') }}
                            <div class="text-muted fs-8">{{ $payment->payment_method_type?->label() }}</div>
                        </td>
                        <td>@if($evidence)<a href="{{ $evidence->url }}" target="_blank"
                        class="btn btn-sm btn-light-primary"><i class="bi bi-eye me-1"></i>View</a>@else<span
                                class="text-muted">—</span>@endif</td>
                        <td><span
                                class="badge badge-light-{{ $payment->status->value === 'verified' ? 'success' : ($payment->status->value === 'rejected' ? 'danger' : 'warning') }}">{{ $payment->status->label() }}</span>
                        </td>
                        <td class="text-end pe-5">
                            @if($payment->status === \App\Enums\PaymentStatusEnum::PENDING)
                                <form method="POST"
                                    action="{{ route('owner.rent-payments.review', request()->only('property_id')) }}"
                                    class="d-inline-flex gap-2 rent-review-form">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="payment_id" value="{{ $payment->id }}"><input type="hidden"
                                        name="status">
                                    <button type="button" class="btn btn-sm btn-success rent-review-action"
                                        data-status="verify"><i class="bi bi-check-circle me-1"></i>Verify</button>
                                    <button type="button" class="btn btn-sm btn-light-danger rent-review-action"
                                        data-status="reject"><i class="bi bi-x-circle me-1"></i>Reject</button>
                                </form>
                            @elseif($payment->invoice)<span
                            class="text-success fs-7">{{ $payment->invoice->invoice_no }}</span>@else<span
                                class="text-muted">Reviewed</span>@endif
                        </td>
                    </tr>
                    @empty<tr>
                        <td colspan="7" class="text-center text-muted py-10">No tenant rent evidence submitted yet.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
        <div class="card-footer">{{ $payments->links() }}</div>@endif
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="bi bi-receipt me-2 text-primary"></i>Rent Invoices</h3>
            <div class="card-toolbar text-muted">{{ $rentInvoices->total() }} invoices</div>
        </div>
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle mb-0">
                <thead>
                    <tr class="text-muted text-uppercase fs-7">
                        <th class="ps-5">Invoice</th>
                        <th>Tenant</th>
                        <th>Property / Unit</th>
                        <th>Billing Month</th>
                        <th>Amount</th>
                        <th>Issued</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentInvoices as $invoice)
                        <tr>
                            <td class="ps-5 fw-bold">{{ $invoice->invoice_no }}</td>
                            <td>{{ $invoice->user?->name }}</td>
                            <td>{{ $invoice->unit?->property?->name }}
                                <div class="fw-bold">Unit {{ $invoice->unit?->code }}</div>
                            </td>
                            <td>{{ $invoice->payment?->charge?->billing_month?->format('F Y') }}</td>
                            <td class="fw-bold">{{ formatMoney($invoice->amount) }}</td>
                            <td>{{ $invoice->issued_at?->format('d M Y') }}</td>
                            <td><span class="badge badge-light-primary">{{ $invoice->type?->label() ?? 'Rent' }}</span></td>
                        </tr>
                    @empty<tr>
                        <td colspan="7" class="text-center text-muted py-10">No verified rent invoices yet.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        @if($rentInvoices->hasPages())
        <div class="card-footer">{{ $rentInvoices->links() }}</div>@endif
    </div>
</div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.rent-review-action').forEach(function (button) {
                button.addEventListener('click', function () {
                    const form = button.closest('.rent-review-form');
                    const verify = button.dataset.status === 'verify';
                    Swal.fire({ title: verify ? 'Verify rent payment?' : 'Reject rent payment?', text: verify ? 'Verification will mark the rent charge paid and create a rent invoice.' : 'The tenant can submit new evidence after rejection.', icon: verify ? 'question' : 'warning', showCancelButton: true, confirmButtonText: verify ? 'Verify and create invoice' : 'Reject payment', buttonsStyling: false, customClass: { confirmButton: verify ? 'btn btn-success ms-3' : 'btn btn-danger ms-3', cancelButton: 'btn btn-light' } }).then(function (result) {
                        if (!result.isConfirmed) return;
                        form.querySelector('[name="status"]').value = button.dataset.status;
                        form.submit();
                    });
                });
            });
        });
    </script>
@endpush