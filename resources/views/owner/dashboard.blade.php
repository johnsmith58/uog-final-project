@extends('layouts.master')
@section('title', __('portal.owner_portal'))
@section('breadcrumb', __('portal.owner_portal'))
@section('breadcrumb-info', __('portal.overview'))
@section('content')
@php $currency = config('system.currency', '฿');
$statusStyles = ['pending' => 'warning', 'assigned' => 'secondary', 'in_progress' => 'primary']; @endphp
<div class="container">
    <div class="mb-7">
        <h2 class="mb-2 fs-5 font-semibold">{{ __('portal.welcome_back', ['name' => $owner->name]) }}</h2><span
            class="text-muted">{{ __('portal.portfolio_overview') }}</span>
    </div>
    <div class="row g-2 mb-4">
        <div class="col-md-6 col-xl-3 mb-2">
            <div class="card">
                <div class="card-body">
                    <div class="fw-bold fs-7 text-uppercase">{{ __('portal.units_owned') }}</div>
                    <div class="fs-2 fw-bold">{{ $stats['units'] }}</div>
                    <div class="text-muted fs-7">{{ __('portal.occupied', ['count' => $stats['occupied']]) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-2">
            <div class="card">
                <div class="card-body">
                    <div class="fw-bold fs-7 text-uppercase">{{ __('portal.active_tenants') }}</div>
                    <div class="fs-2 fw-bold text-success">{{ $stats['tenants'] }}</div>
                    <div class="text-muted fs-7">{{ __('portal.current_residents') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-2">
            <div class="card">
                <div class="card-body">
                    <div class="fw-bold fs-7 text-uppercase">{{ __('portal.income_collected') }}</div>
                    <div class="fs-2 fw-bold text-success">{{ formatMoney($stats['income']) }}</div>
                    <div class="text-muted fs-7">{{ __('portal.this_month') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3 mb-2">
            <div class="card">
                <div class="card-body">
                    <div class="fw-bold fs-7 text-uppercase">{{ __('portal.pending_payments') }}</div>
                    <div class="fs-2 fw-bold text-warning">{{ $stats['pending'] }}</div>
                    <div class="text-muted fs-7">
                        {{ __('portal.amount_due', ['amount' => formatMoney($stats['amountDue'])]) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-2">
        <div class="col-xl-6 mb-2">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="card-title">{{ __('portal.units_quick_view') }}</h3>
                </div>
                <div class="card-body">@forelse($ownerships as $ownership)
                    <div class="d-flex justify-content-between align-items-center p-4 mb-3 bg-light rounded">
                        <div>
                            <div class="fw-bold">{{ $ownership->unit?->code }}</div>
                            <div class="text-muted fs-7">{{ $ownership->unit?->building?->name }} ·
                                {{ $ownership->unit?->unit_type?->label() }}
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">
                                {{ __('portal.per_month', ['amount' => formatMoney($ownership->unit?->monthly_price)]) }}
                            </div><span
                                class="badge badge-light-{{ $ownership->unit?->unit_status === \App\Enums\UnitStatusEnum::Occupied ? 'success' : 'primary' }}">{{ $ownership->unit?->unit_status?->label() }}</span>
                        </div>
                </div>@empty<div class="text-muted text-center py-10">{{ __('portal.no_units') }}</div>@endforelse
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-2">
                <div class="card-header">
                    <h3 class="card-title">{{ __('portal.pending_payments') }} ({{ $stats['pending'] }})</h3>
                </div>
                <div class="card-body">@forelse($pendingCharges as $charge)
                    <div class="d-flex justify-content-between border-bottom py-3">
                        <div>
                            <div class="fw-bold">{{ $charge->title }}</div>
                            <div class="text-muted fs-7">{{ $charge->unit?->code }} ·
                                {{ __('portal.due', ['date' => $charge->due_date?->format('d M Y') ?? '—']) }}
                            </div>
                        </div>
                        <div class="text-end fw-bold text-warning">
                            {{ formatMoney($charge->balance_amount) }}
                        </div>
                </div>@empty<div class="text-muted text-center py-5">{{ __('portal.no_pending_payments') }}</div>
                    @endforelse
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('portal.open_maintenance') }}</h3>
                </div>
                <div class="card-body">@forelse($maintenance as $request)
                    <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div>
                            <div class="fw-bold">{{ $request->title }}</div>
                            <div class="text-muted fs-7">{{ $request->unit?->code }}</div>
                        </div><span
                            class="badge badge-light-{{ $statusStyles[$request->status->value] ?? 'secondary' }}">{{ $request->status->label() }}</span>
                </div>@empty<div class="text-muted text-center py-5">{{ __('portal.no_open_maintenance') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-6">
        <div class="card-header">
            <h3 class="card-title"><i
                    class="bi bi-cash-stack text-primary me-2"></i>{{ __('default.submitted_tenant_rent_payments') }}
                <span class="badge badge-light-warning ms-2">{{ $stats['rentPaymentsAwaitingReview'] }}</span></h3>
            <div class="card-toolbar"><a href="{{ route('owner.rent-payments') }}"
                    class="btn btn-sm btn-light-primary">{{ __('default.view_all_and_rent_invoices') }} <i
                        class="bi bi-arrow-right ms-1"></i></a></div>
        </div>
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle mb-0">
                <thead>
                    <tr class="text-muted text-uppercase fs-7">
                        <th class="ps-5">{{ __('default.tenant') }}</th>
                        <th>{{ __('default.property_unit') }}</th>
                        <th>{{ __('default.billing_month') }}</th>
                        <th>{{ __('default.amount') }}</th>
                        <th>{{ __('default.evidence') }}</th>
                        <th class="text-end pe-5">{{ __('default.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tenantRentPayments as $payment)
                    @php($evidence = $payment->evidences->first())
                    <tr>
                        <td class="ps-5">
                            <div class="fw-bold">{{ $payment->user?->name }}</div>
                            <div class="text-muted fs-8">{{ $payment->paid_at?->format('d M Y') }}</div>
                        </td>
                        <td>{{ $payment->charge?->unit?->property?->name }}
                            <div class="fw-bold">Unit {{ $payment->charge?->unit?->code }}</div>
                        </td>
                        <td>{{ $payment->charge?->billing_month?->format('F Y') }}</td>
                        <td class="fw-bold">{{ formatMoney($payment->amount) }}</td>
                        <td>@if($evidence)<a href="{{ $evidence->url }}" target="_blank"
                        class="btn btn-sm btn-light-primary"><i class="bi bi-eye me-1"></i>View</a>@else<span
                                class="text-muted">—</span>@endif</td>
                        <td class="text-end pe-5">
                            <form method="POST" action="{{ route('owner.rent-payments.review') }}"
                                class="d-inline-flex gap-2 dashboard-rent-review-form">
                                @csrf @method('PATCH')
                                <input type="hidden" name="payment_id" value="{{ $payment->id }}"><input type="hidden"
                                    name="status">
                                <button type="button" class="btn btn-sm btn-success dashboard-rent-review-action"
                                    data-status="verify"><i class="bi bi-check-circle me-1"></i>Verify</button>
                                <button type="button" class="btn btn-sm btn-light-danger dashboard-rent-review-action"
                                    data-status="reject"><i class="bi bi-x-circle me-1"></i>Reject</button>
                            </form>
                        </td>
                    </tr>
                    @empty<tr>
                        <td colspan="6" class="text-center text-muted py-10">No tenant rent payments are awaiting
                            review.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.dashboard-rent-review-action').forEach(function (button) {
                button.addEventListener('click', function () {
                    const form = button.closest('.dashboard-rent-review-form');
                    const verify = button.dataset.status === 'verify';
                    Swal.fire({ title: verify ? 'Verify rent payment?' : 'Reject rent payment?', text: verify ? 'This will create a rent invoice.' : 'The tenant will be able to submit new evidence.', icon: verify ? 'question' : 'warning', showCancelButton: true, confirmButtonText: verify ? 'Verify and create invoice' : 'Reject payment', buttonsStyling: false, customClass: { confirmButton: verify ? 'btn btn-success ms-3' : 'btn btn-danger ms-3', cancelButton: 'btn btn-light' } }).then(function (result) {
                        if (!result.isConfirmed) return;
                        form.querySelector('[name="status"]').value = button.dataset.status;
                        form.submit();
                    });
                });
            });
        });
    </script>
@endpush