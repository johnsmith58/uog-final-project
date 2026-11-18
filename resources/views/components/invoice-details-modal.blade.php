@props(['invoice'])

@php($charge = $invoice->payment?->charge)

<div class="modal fade" id="invoice-modal-{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h3 class="modal-title">{{ __('default.invoice_details') }} — {{ $invoice->invoice_no }}</h3><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('default.close') }}"></button></div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="border rounded p-5 h-100">
                        <h4 class="mb-4">{{ __('default.invoice_details') }}</h4>
                        <div class="mb-3">
                            <span class="text-muted d-block">{{ __('default.invoice') }}</span>
                            <strong>{{ $invoice->invoice_no }}</strong>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted d-block">{{ __('default.tenant') }}/{{ __('default.property_owner') }}</span>
                            <strong>{{ $invoice->user?->name ?? '—' }}</strong>
                        </div>
                        <div>
                            <span class="text-muted d-block">{{ __('default.unit') }}</span>
                            <strong>{{ $invoice->unit?->code ?? '—' }}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-6"><div class="border rounded p-5 h-100"><h4 class="mb-4">{{ __('default.charge_details') }}</h4><div class="mb-3"><span class="text-muted d-block">{{ __('default.type') }}</span><strong>{{ $charge?->chargeType?->name ?? '—' }}</strong></div><div class="mb-3"><span class="text-muted d-block">{{ __('default.due_date') }}</span><strong>{{ $charge?->due_date?->format('d M Y') ?? '—' }}</strong></div><div><span class="text-muted d-block">{{ __('default.amount') }}</span><strong>{{ formatMoney($invoice->amount, 2) }}</strong></div></div></div>
                <div class="col-12" style="margin-top: 1rem !important;"><div class="border rounded p-5"><h4 class="mb-4">{{ __('default.payment_details') }}</h4><div class="row"><div class="col-md-4"><span class="text-muted d-block">{{ __('default.payment_method') }}</span><strong>{{ $invoice->payment?->payment_method_type?->label() ?? '—' }}</strong></div><div class="col-md-4"><span class="text-muted d-block">{{ __('default.reference_no') }}</span><strong>{{ $invoice->payment?->reference_no ?? '—' }}</strong></div><div class="col-md-4"><span class="text-muted d-block">{{ __('default.paid_at') }}</span><strong>{{ $invoice->payment?->paid_at?->format(config('system.datetime_format')) ?? '—' }}</strong></div></div>@if ($invoice->remark)<div class="alert alert-info mt-5 mb-0"><strong>{{ __('default.remark') }}:</strong> {{ $invoice->remark }}</div>@endif</div></div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('default.close') }}</button></div>
    </div></div>
</div>
