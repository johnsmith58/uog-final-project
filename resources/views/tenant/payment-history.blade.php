@extends('layouts.master')

@section('title', 'Payment History')
@section('breadcrumb', 'Tenant Portal')
@section('breadcrumb-info', 'Payment History')

@section('content')
@php
    $currency = config('system.currency', '฿');
    $styles = ['verified' => 'success', 'pending' => 'warning', 'rejected' => 'danger'];
@endphp
<div class="container">
    <x-tenant-portal-menu />
    <h2 class="mb-6">Payment History</h2>

    <div class="row g-5 mb-6">
        <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted fs-7 text-uppercase">Total Paid</div><div class="fs-2 fw-bold text-success">{{ $currency }}{{ number_format($summary['totalPaid']) }}</div></div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted fs-7 text-uppercase">Payments Made</div><div class="fs-2 fw-bold">{{ $summary['paymentsMade'] }}</div></div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted fs-7 text-uppercase">Verified</div><div class="fs-2 fw-bold text-primary">{{ $summary['verified'] }}</div></div></div></div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle">
                <thead><tr class="text-muted fw-semibold fs-7 text-uppercase"><th class="ps-5">Invoice</th><th>Amount</th><th>Method</th><th>Paid Date</th><th>Evidence</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td class="ps-5">{{ $payment->charge?->title ?? $payment->invoice?->invoice_no }}</td>
                            <td class="fw-bold">{{ $currency }}{{ number_format($payment->amount) }}</td>
                            <td>{{ $payment->payment_method_type?->label() ?? '—' }}</td>
                            <td>{{ $payment->paid_at?->format('d M Y') ?? '—' }}</td>
                            <td>@if($payment->evidences->first())<a href="{{ asset('storage/' . $payment->evidences->first()->file_path) }}" target="_blank"><i class="bi bi-download"></i> {{ $payment->evidences->first()->original_name ?? 'View evidence' }}</a>@else<span class="text-muted">—</span>@endif</td>
                            <td><span class="badge badge-light-{{ $styles[$payment->status->value] ?? 'secondary' }}">{{ $payment->status->label() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-10">No payment history found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())<div class="card-footer">{{ $payments->links() }}</div>@endif
    </div>
</div>
@endsection
