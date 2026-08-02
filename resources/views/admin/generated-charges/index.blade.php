@extends('layouts.master')
@section('title', __('default.generated_charges'))
@section('breadcrumb', __('default.charge_types'))
@section('breadcrumb-info', __('default.generated_charges'))
@section('content')
@php($currency = config('system.currency', '฿'))
<div class="container">
    <x-flash-common-errors /><x-errors />
    <div class="card mb-7">
        <div class="card-body py-5">
            <div class="text-uppercase fw-bold text-gray-600 fs-7 mb-3">Charge Payment Flow</div>
            <div class="d-flex flex-wrap gap-3"><span class="badge badge-light-primary p-3">1. Charge
                    Types<br><small>Define templates</small></span><span class="badge badge-light-warning p-3">2.
                    Auto-Generate<br><small>Create instances per period</small></span><span
                    class="badge badge-light-info p-3">3. Owner Pays<br><small>Submit payment and
                        evidence</small></span><span class="badge badge-light-success p-3">4. Invoice
                    Created<br><small>Formal record issued</small></span></div>
        </div>
    </div>
    <div class="nav nav-pills mb-7"><a class="btn btn-sm btn-light"
            href="{{ route('admin.charge-types.index') }}">{{ __('default.charge_types') }}</a><a
            class="btn btn-sm btn-primary ms-2"
            href="{{ route('admin.generated-charges.index') }}">{{ __('default.generated_charges') }}</a><a
            class="btn btn-sm btn-light ms-2"
            href="{{ route('admin.payment-review.index') }}">{{ __('default.payment_review') }} <span
                class="badge badge-circle badge-light-warning ms-1">{{ $summary['under_review'] }}</span></a></div>
    <div class="row g-5 mb-7">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body"><span class="text-muted">Total Charges</span>
                    <div class="fs-2 fw-bold">{{ $summary['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-warning">
                <div class="card-body"><span>Pending Payment</span>
                    <div class="fs-2 fw-bold">{{ $summary['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-info">
                <div class="card-body"><span>Under Review</span>
                    <div class="fs-2 fw-bold">{{ $summary['under_review'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card bg-light-success">
                <div class="card-body"><span>Invoice Created</span>
                    <div class="fs-2 fw-bold">{{ $summary['invoiced'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div class="nav nav-pills gap-2"><a class="btn btn-sm {{ $selectedStatus ? 'btn-light' : 'btn-primary' }}"
                href="{{ route('admin.generated-charges.index') }}">{{ __('default.all') }}</a>@foreach ([App\Enums\ChargeStatusEnum::PENDING, App\Enums\ChargeStatusEnum::PAID, App\Enums\ChargeStatusEnum::OVERDUE, App\Enums\ChargeStatusEnum::CANCELLED] as $status)<a
                    class="btn btn-sm {{ $selectedStatus === $status->value ? 'btn-primary' : 'btn-light' }}"
                href="{{ route('admin.generated-charges.index', ['status' => $status->value]) }}">{{ $status->label() }}</a>@endforeach
        </div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generate-charges-modal"><i
                class="bi bi-lightning-charge"></i> Auto-Generate</button>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-row-bordered align-middle gy-4 mb-0">
                <thead class="text-uppercase text-gray-600 fw-semibold bg-light">
                    <tr>
                        <th class="ps-5">Charge</th>
                        <th>Owner</th>
                        <th>Unit</th>
                        <th>Period</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>@forelse($charges as $charge)
                    <tr>
                        <td class="ps-5"><span
                                class="badge badge-light-primary me-2">{{ $charge->chargeType?->category }}</span><strong>{{ $charge->title }}</strong>
                        </td>
                        <td>{{ $charge->user?->name }}</td>
                        <td>{{ $charge->unit?->code }}</td>
                        <td>{{ $charge->billing_month?->format('Y-m') }}</td>
                        <td class="fw-bold">{{ $currency }}{{ number_format($charge->amount, 2) }}</td>
                        <td>{{ $charge->due_date?->format('d M Y') }}</td>
                        <td><span
                                class="badge badge-light-{{ $charge->status->value === 'paid' ? 'success' : ($charge->status->value === 'overdue' ? 'danger' : 'warning') }}">{{ $charge->status->label() }}</span>
                        </td>
                </tr>@empty<tr>
                        <td colspan="7" class="text-center text-muted py-10">No generated charges found.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>@if($charges->hasPages())
        <div class="card-body">{{ $charges->links('pagination::bootstrap-4') }}</div>@endif
    </div>
</div>
<div class="modal fade" id="generate-charges-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('admin.generated-charges.store') }}">@csrf<div
                class="modal-header">
                <h3 class="modal-title"><i class="bi bi-lightning-charge text-primary me-2"></i>Auto-Generate Charges
                </h3><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-5"><label class="form-label required">Billing Period</label><input type="month"
                        name="billing_month" value="{{ old('billing_month', now()->format('Y-m')) }}"
                        class="form-control form-control-solid" required></div><label class="form-label required">Charge
                    Types to Generate</label>@foreach($chargeTypes as $chargeType)<label
                        class="form-check form-check-custom form-check-solid d-flex align-items-center border-bottom py-3"><input
                            class="form-check-input me-3" type="checkbox" name="charge_type_ids[]"
                            value="{{ $chargeType->id }}" checked><span
                            class="form-check-label flex-grow-1"><strong>{{ $chargeType->name }}</strong><span
                                class="d-block text-muted fs-7">{{ $currency }}{{ number_format($chargeType->amount, 2) }} ·
                                {{ $chargeType->frequency->label() }}</span></span><span
                    class="badge badge-light-primary">{{ $chargeType->category }}</span></label>@endforeach<div
                    class="alert alert-warning mt-5 mb-0">Charges are generated for each registered unit owner. Existing
                    charges for the same charge type and billing period are skipped.</div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light"
                    data-bs-dismiss="modal">{{ __('default.cancel') }}</button><button type="submit"
                    class="btn btn-primary"><i class="bi bi-lightning-charge"></i> Generate Charges</button></div>
        </form>
    </div>
</div>
@endsection