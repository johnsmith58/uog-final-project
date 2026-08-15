@extends('layouts.master')
@section('title', 'Payment History')
@section('breadcrumb', 'Owner Portal')
@section('breadcrumb-info', 'Payment History')
@section('content')
    @php $currency = config('system.currency', '฿');
    $styles = ['verified' => 'success', 'pending' => 'warning', 'rejected' => 'danger']; @endphp
    <div class="container">
        <div class="row items-center">
            <div class="col">
                <h2 class="text-xl font-semibold">{{ __('portal.payment_history') }}</h2>
            </div>
            <div class="col">
                <x-owner-property-filter :owner-properties="$ownerProperties" :selected-property-id="$selectedPropertyId" />
            </div>
        </div>

        <div class="card mb-6">
            <div class="card-header">
                <h3 class="card-title">{{ __('ui.charge_payments') }}</h3>
                <div class="card-toolbar text-muted">{{ $payments->total() }} records</div>
            </div>
            <div class="table-responsive">
                <table class="table table-row-bordered align-middle">
                    <thead>
                        <tr>
                            <th class="ps-5">{{ __('ui.charge') }}</th>
                            <th>{{ __('default.amount') }}</th>
                            <th>{{ __('ui.method') }}</th>
                            <th>{{ __('ui.paid_date') }}</th>
                            <th>{{ __('ui.reference') }}</th>
                            <th>{{ __('default.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($payments as $payment)
                        <tr>
                            <td class="ps-5">
                                <div class="fw-bold">{{ $payment->charge?->title }}</div>
                                <div class="text-muted fs-7">{{ $payment->charge?->unit?->code }}</div>
                            </td>
                            <td class="fw-bold">{{ $currency }}{{ number_format($payment->amount) }}</td>
                            <td>{{ $payment->payment_method_type?->label() }}</td>
                            <td>{{ $payment->paid_at?->format('d M Y') }}</td>
                            <td class="font-monospace">{{ $payment->reference_no ?: '—' }}</td>
                            <td><span
                                    class="badge badge-light-{{ $styles[$payment->status->value] ?? 'secondary' }}">{{ $payment->status->label() }}</span>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="6" class="text-center text-muted py-10">No charge payments found.</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>@if($payments->hasPages())
            <div class="card-footer">{{ $payments->links() }}</div>@endif
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('ui.invoice_payments') }}</h3>
                <div class="card-toolbar text-muted">{{ $invoicePayments->total() }} records</div>
            </div>
            <div class="table-responsive">
                <table class="table table-row-bordered align-middle">
                    <thead>
                        <tr>
                            <th class="ps-5">{{ __('default.invoice') }}</th>
                            <th>{{ __('default.amount') }}</th>
                            <th>{{ __('ui.method') }}</th>
                            <th>{{ __('ui.paid_date') }}</th>
                            <th>{{ __('default.evidence') }}</th>
                            <th>{{ __('default.verification') }}</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($invoicePayments as $payment)
                        <tr>
                            <td class="ps-5">{{ $payment->invoice?->invoice_no }}
                                <div class="text-muted fs-7">{{ $payment->charge?->title }}</div>
                            </td>
                            <td class="fw-bold">{{ $currency }}{{ number_format($payment->amount) }}</td>
                            <td>{{ $payment->payment_method_type?->label() }}</td>
                            <td>{{ $payment->paid_at?->format('d M Y') }}</td>
                            <td>@if($payment->evidences->first())<a
                                href="{{ asset('storage/' . $payment->evidences->first()->file_path) }}"
                            target="_blank">{{ __('ui.view_evidence') }}</a>@else — @endif</td>
                            <td><span
                                    class="badge badge-light-{{ $styles[$payment->status->value] ?? 'secondary' }}">{{ $payment->status->label() }}</span>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="6" class="text-center text-muted py-10">No invoice payments found.</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>@if($invoicePayments->hasPages())
            <div class="card-footer">{{ $invoicePayments->links() }}</div>@endif
        </div>
    </div>
@endsection