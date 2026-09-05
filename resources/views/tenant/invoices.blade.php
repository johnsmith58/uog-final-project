@extends('layouts.master')

@section('title', 'Invoices & Payments')
@section('breadcrumb', 'Tenant Portal')
@section('breadcrumb-info', 'Invoices & Payments')

@section('content')
@php($currency = config('system.currency', '฿'))
<div class="container">
    <x-tenant-portal-menu />

    <h2 class="mb-6 fs-3 fw-bold">{{ __('default.invoices_and_payments') }}</h2>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('default.invoice_history') }}</h3>
            <div class="card-toolbar text-muted">{{ $invoices->total() }} {{ Str::plural('invoice', $invoices->total()) }}</div>
        </div>
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle">
                <thead>
                    <tr class="text-muted fw-semibold fs-7 text-uppercase">
                        <th class="ps-5">{{ __('default.description') }}</th>
                        <th>{{ __('default.month') }}</th>
                        <th>{{ __('default.amount') }}</th>
                        <th>{{ __('default.due_date') }}</th>
                        <th>{{ __('default.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        @php($charge = $invoice->payment?->charge)
                        <tr>
                            <td class="ps-5">{{ $charge?->title ?? $invoice->invoice_no }}</td>
                            <td>{{ $charge?->billing_month?->format('Y-m') ?? $invoice->issued_at?->format('Y-m') ?? '—' }}</td>
                            <td class="fw-bold">{{ formatMoney($invoice->amount) }}</td>
                            <td>{{ $charge?->due_date?->format('d M Y') ?? '—' }}</td>
                            <td><span class="badge badge-light-success">Paid</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-10">{{ __('default.no_invoices_found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
            <div class="card-footer">{{ $invoices->links() }}</div>
        @endif
    </div>
</div>
@endsection
