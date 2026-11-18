@extends('layouts.master')
@section('title', 'Charges & Invoices')
@section('breadcrumb', 'Owner Portal')
@section('breadcrumb-info', 'Charges & Invoices')
@section('content')
    @php $currency = config('system.currency', '฿');
    $payable = ['pending', 'overdue', 'partially_paid']; @endphp
    <div class="container">

        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-start">
                <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif


        <div class="row items-center">
            <div class="col">
                <h2 class="mb-6 fs-5 font-semibold">{{ __('portal.charges_invoices') }}</h2>
            </div>
            <div class="col">
                <x-owner-property-filter :owner-properties="$ownerProperties" :selected-property-id="$selectedPropertyId" />
            </div>
        </div>


        @if($pending->isNotEmpty())

            <div class="alert alert-warning"><b>{{ $pending->count() }} charges pending payment ·
        {{ formatMoney($pending->sum('balance_amount')) }} total</b></div>@endif
        <div class="card mb-6">
            <div class="card-header">
                <h3 class="card-title">{{ __('ui.all_charges') }}</h3>
                <div class="card-toolbar text-muted">{{ $charges->total() }} charges</div>
            </div>
            <div class="table-responsive">
                <table class="table table-row-bordered align-middle">
                    <thead>
                        <tr>
                            <th class="ps-5">{{ __('ui.charge') }}</th>
                            <th>{{ __('default.unit') }}</th>
                            <th>{{ __('default.amount') }}</th>
                            <th>{{ __('default.due_date') }}</th>
                            <th>{{ __('default.status') }}</th>
                            <th>{{ __('default.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($charges as $charge)@php
                            $pendingPayment = $charge->status !== \App\Enums\ChargeStatusEnum::CANCELLED
                                && $charge->payments->contains(fn ($payment) => $payment->status?->value === 'pending');
                            $invoicePayment = $charge->payments->first(fn ($payment) => $payment->invoice !== null);
                        @endphp
                            <tr>
                                <td class="ps-5">
                                    <div class="fw-bold">{{ $charge->title }}</div>
                                    <div class="text-muted fs-7">{{ $charge->chargeType?->category }}</div>
                                </td>
                                <td>{{ $charge->unit?->code }}</td>
                                <td class="fw-bold">{{ formatMoney($charge->balance_amount) }}</td>
                                <td>{{ $charge->due_date?->format('d M Y') }}</td>
                                <td>@if($invoicePayment)<span
                                        class="badge badge-light-success">{{ __('ui.invoice_created') }}</span>@elseif($pendingPayment)<span
                                class="badge badge-light-primary">{{ __('ui.under_review') }}</span>@else<span
                                        class="badge badge-light-{{ $charge->status === \App\Enums\ChargeStatusEnum::CANCELLED ? 'secondary' : (in_array($charge->status->value, $payable) ? 'warning' : 'success') }}">{{ $charge->status->label() }}</span>@endif
                                </td>
                                <td>@if(in_array($charge->status->value, $payable) && !$pendingPayment && !$invoicePayment)<button
                                    class="btn btn-sm btn-light-primary pay-charge" data-id="{{ $charge->id }}"
                                    data-title="{{ $charge->title }}" data-unit="{{ $charge->unit?->code }}"
                                    data-amount="{{ number_format($charge->balance_amount) }}" data-bs-toggle="modal"
                                data-bs-target="#pay-charge-modal"><i class="bi bi-credit-card me-1"></i>{{ __('ui.pay') }}</button>@elseif($invoicePayment)<span
                                        class="text-success me-2">#{{ $invoicePayment->invoice->invoice_no }}</span>
                                    <button type="button" class="btn btn-icon btn-sm btn-light-primary" title="{{ __('default.view_details') }}" aria-label="{{ __('default.view_details') }}" data-bs-toggle="modal" data-bs-target="#invoice-modal-{{ $invoicePayment->invoice->id }}"><i class="bi bi-eye"></i></button>@elseif($pendingPayment)<span
                                        class="text-muted">{{ __('ui.awaiting_review_status') }}</span>@else<span class="text-muted">—</span>@endif</td>
                        </tr>@empty<tr>
                            <td colspan="6" class="text-center text-muted py-10">{{ __('ui.no_charges_found') }}</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>@if($charges->hasPages())
            <div class="card-footer">{{ $charges->links() }}</div>@endif
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Rent & Other Invoices</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-row-bordered">
                    <thead>
                        <tr>
                            <th class="ps-5">{{ __('default.description') }}</th>
                            <th>{{ __('default.unit') }}</th>
                            <th>{{ __('default.amount') }}</th>
                            <th>{{ __('ui.issued') }}</th>
                            <th>{{ __('default.status') }}</th>
                            <th>{{ __('default.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($invoices as $invoice)
                        <tr>
                            <td class="ps-5"><div class="fw-bold">{{ $invoice->invoice_no }}</div><div class="text-muted fs-7">{{ $invoice->payment?->charge?->title }}</div></td>
                            <td>{{ $invoice->unit?->code }}</td>
                            <td class="fw-bold">{{ formatMoney($invoice->amount) }}</td>
                            <td>{{ $invoice->issued_at?->format('d M Y') }}</td>
                            <td><span class="badge badge-light-success">Paid</span></td>
                            <td><button type="button" class="btn btn-icon btn-sm btn-light-primary" title="{{ __('default.view_details') }}" aria-label="{{ __('default.view_details') }}" data-bs-toggle="modal" data-bs-target="#invoice-modal-{{ $invoice->id }}"><i class="bi bi-eye"></i></button></td>
                    </tr>@empty<tr>
                            <td colspan="6" class="text-center text-muted py-10">{{ __('default.no_invoices_found') }}</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>@if($invoices->hasPages())
            <div class="card-footer">{{ $invoices->links() }}</div>@endif
        </div>
    </div>
    @foreach ($modalInvoices as $invoice)
        <x-invoice-details-modal :invoice="$invoice" />
    @endforeach
    <div class="modal fade" id="pay-charge-modal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('owner.charges.payment') }}" enctype="multipart/form-data" class="modal-content">@csrf<input type="hidden" name="charge_id" id="pay-charge-id">
                <div class="modal-header">
                    <h3 class="modal-title fw-bold">Pay Charge</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="bg-light rounded p-4 mb-5">
                        <div class="fw-bold" id="pay-charge-title"></div>
                        <div class="text-muted" id="pay-charge-unit"></div>
                        <div class="fs-3 fw-bold text-primary" id="pay-charge-amount"></div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-4"><label class="form-label required">Payment Date</label><input type="date"
                                name="paid_at" class="form-control" value="{{ now()->format('Y-m-d') }}" required></div>
                        <div class="col-6 mb-4">
                            <label class="form-label required">{{ __('ui.method') }}</label>
                            <select
                                name="payment_method_type"
                                class="form-select" data-control="select2">
                                @foreach(\App\Enums\PaymentMethodTypeEnum::cases() as $method)
                                    <option value="{{ $method->value }}">{{ $method->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-4"><label class="form-label">Reference No.</label><input name="reference_no"
                            class="form-control"></div>
                    <div class="mb-4"><label class="form-label required">Payment Slip</label><input type="file"
                            name="evidence" id="owner-payment-evidence" class="form-control" accept=".jpg,.jpeg,.png,.pdf" data-max-size="1572864" required>
                        <div class="text-muted fs-8 mt-2">JPG, PNG or PDF. Maximum size: 1.5 MB.</div>
                        @error('evidence')<div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                        <div class="text-danger fs-7 mt-2 d-none" id="owner-payment-evidence-error">The payment slip must not be larger than 1.5 MB.</div>
                    </div>
                    <div><label class="form-label">Note</label><textarea name="remark" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">{{ __('default.cancel') }}</button><button class="btn btn-primary">Submit
                        Payment Evidence</button></div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.querySelectorAll('.pay-charge').forEach(button => button.addEventListener('click', () => { document.querySelector('#pay-charge-id').value = button.dataset.id; document.querySelector('#pay-charge-title').textContent = button.dataset.title; document.querySelector('#pay-charge-unit').textContent = 'Unit ' + button.dataset.unit; document.querySelector('#pay-charge-amount').textContent = button.dataset.amount + ' {{ config('system.currency', 'MMK') }}'; }));

        document.getElementById('owner-payment-evidence').addEventListener('change', function () {
            const error = document.getElementById('owner-payment-evidence-error');
            const oversized = this.files.length && this.files[0].size > Number(this.dataset.maxSize);
            error.classList.toggle('d-none', !oversized);
            if (oversized) this.value = '';
        });

        @if($errors->any() && old('charge_id'))
            const failedChargeButton = document.querySelector('.pay-charge[data-id="{{ old('charge_id') }}"]');
            if (failedChargeButton) {
                failedChargeButton.click();
            }
        @endif
    </script>
@endpush
