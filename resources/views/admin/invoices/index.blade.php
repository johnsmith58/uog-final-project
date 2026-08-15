@extends('layouts.master')

@section('title', __('default.invoices'))
@section('breadcrumb', __('default.invoices'))
@section('breadcrumb-info', __('default.invoices'))

@section('content')
    @php
        $statusStyles = [
            'pending' => 'warning',
            'paid' => 'success',
            'overdue' => 'danger',
            'cancelled' => 'secondary',
            'partially_paid' => 'info',
        ];
        $currency = config('system.currency', '฿');
    @endphp

    <div class="container">
        <div class="nav nav-pills mb-7">
            <a class="btn btn-sm btn-primary" href="{{ route('admin.invoices.index') }}">{{ __('default.invoices') }}</a>
            <a class="btn btn-sm btn-light ms-2" href="{{ route('admin.payments.index') }}">{{ __('default.payments') }}</a>
        </div>

        <div class="row g-2 mb-4">
            <div class="col-md-6 col-xl-3"><div class="card h-100 border-0"><div class="card-body py-6"><div class="text-uppercase text-gray-500 fw-semibold fs-6">{{ __('default.total_billed') }}</div><div class="fs-2x fw-bold mt-3">{{ $currency }} {{ number_format($summary['total_billed']) }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100 border-0"><div class="card-body py-6"><div class="text-uppercase text-gray-500 fw-semibold fs-6">{{ __('default.collected') }}</div><div class="fs-2x fw-bold text-success mt-3">{{ $currency }} {{ number_format($summary['collected']) }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100 border-0"><div class="card-body py-6"><div class="text-uppercase text-gray-500 fw-semibold fs-6">{{ __('default.pending') }}</div><div class="fs-2x fw-bold text-warning mt-3">{{ $currency }} {{ number_format($summary['pending']) }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card h-100 border-0"><div class="card-body py-6"><div class="text-uppercase text-gray-500 fw-semibold fs-6">{{ __('default.overdue') }}</div><div class="fs-2x fw-bold text-danger mt-3">{{ $currency }} {{ number_format($summary['overdue']) }}</div></div></div></div>
        </div>

        <div class="card mb-4">
            <div class="card-body" style="padding: 1rem;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="nav nav-pills gap-2">
                        <a class="btn btn-sm {{ $selectedStatus ? 'btn-light' : 'btn-primary' }}" href="{{ route('admin.invoices.index', ['per_page' => $perPage, 'property_id' => $selectedPropertyId]) }}">{{ __('default.all') }}</a>
                        @foreach ($statuses as $status)
                            <a class="btn btn-sm {{ $selectedStatus === $status->value ? 'btn-primary' : 'btn-light' }}" href="{{ route('admin.invoices.index', ['status' => $status->value, 'per_page' => $perPage, 'property_id' => $selectedPropertyId]) }}">{{ $status->label() }}</a>
                        @endforeach
                    </div>
                    <form method="GET" action="{{ route('admin.invoices.index') }}" class="d-flex align-items-center gap-2">
                        @if ($selectedStatus)<input type="hidden" name="status" value="{{ $selectedStatus }}">@endif
                        <select name="property_id" class="form-select form-select-sm form-select-solid min-w-200px"
                            data-control="select2" data-placeholder="{{ __('notifications.all_properties') }}" data-width="220px"
                            onchange="this.form.submit()"><option value="">{{ __('notifications.all_properties') }}</option>@foreach($properties as $property)<option value="{{ $property->id }}" @selected($selectedPropertyId === $property->id)>{{ $property->name }}</option>@endforeach</select>
                        <label for="invoice-per-page" class="text-muted fs-7">{{ __('ui.per_page') }}</label>
                        <select id="invoice-per-page" name="per_page" class="form-select form-select-sm form-select-solid w-100px" onchange="this.form.submit()">
                            @foreach ([10, 25, 50] as $option)<option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>@endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-row-bordered align-middle gy-5 mb-0">
                    <thead class="text-uppercase text-gray-600 fw-semibold bg-white">
                        <tr>
                            <th class="ps-7">{{ __('default.invoice') }}</th>
                            <th>{{ __('default.type') }}</th>
                            <th>{{ __('default.property') }}</th>
                            <th>{{ __('default.unit') }}</th>
                            <th>{{ __('default.tenant') }}/{{ __('default.property_owner') }}</th>
                            <th>{{ __('default.amount') }}</th>
                            <th>{{ __('default.due_date') }}</th>
                            <th>{{ __('default.status') }}</th>
                            <th class="text-end pe-7">{{ __('default.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                            @php
                                $charge = $invoice->payment?->charge;
                                $status = $charge?->status;
                                $badgeStyle = $statusStyles[$status?->value] ?? 'secondary';
                            @endphp
                            <tr>
                                <td class="ps-7"><div class="fw-bold text-gray-900">{{ $invoice->invoice_no }}</div><div class="text-muted">{{ $invoice->issued_at?->format('Y-m-d') }}</div></td>
                                <td><span class="badge badge-light-primary">{{ $charge?->chargeType?->name ?? '—' }}</span></td>
                                <td>{{ $invoice->unit?->property?->name ?? '—' }}</td>
                                <td class="fw-bold">{{ $invoice->unit?->code ?? '—' }}</td>
                                <td>{{ $invoice->user?->name ?? '—' }}</td>
                                <td class="fw-bold">{{ $currency }}{{ number_format($invoice->amount, 2) }}</td>
                                <td>{{ $charge?->due_date?->format('d M Y') ?? '—' }}</td>
                                <td><span class="badge badge-light-{{ $badgeStyle }}">{{ $status?->label() ?? '—' }}</span></td>
                                <td class="text-end pe-7"><button type="button" class="btn btn-icon btn-sm btn-light-primary" title="{{ __('default.view_details') }}" data-bs-toggle="modal" data-bs-target="#invoice-modal-{{ $invoice->id }}"><i class="bi bi-eye"></i></button></td>
                            </tr>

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
                                            <div class="col-md-6"><div class="border rounded p-5 h-100"><h4 class="mb-4">{{ __('default.charge_details') }}</h4><div class="mb-3"><span class="text-muted d-block">{{ __('default.type') }}</span><strong>{{ $charge?->chargeType?->name ?? '—' }}</strong></div><div class="mb-3"><span class="text-muted d-block">{{ __('default.due_date') }}</span><strong>{{ $charge?->due_date?->format('d M Y') ?? '—' }}</strong></div><div><span class="text-muted d-block">{{ __('default.amount') }}</span><strong>{{ $currency }}{{ number_format($invoice->amount, 2) }}</strong></div></div></div>
                                            <div class="col-12" style="margin-top: 1rem !important;"><div class="border rounded p-5"><h4 class="mb-4">{{ __('default.payment_details') }}</h4><div class="row"><div class="col-md-4"><span class="text-muted d-block">{{ __('default.payment_method') }}</span><strong>{{ $invoice->payment?->payment_method_type?->label() ?? '—' }}</strong></div><div class="col-md-4"><span class="text-muted d-block">{{ __('default.reference_no') }}</span><strong>{{ $invoice->payment?->reference_no ?? '—' }}</strong></div><div class="col-md-4"><span class="text-muted d-block">{{ __('default.paid_at') }}</span><strong>{{ $invoice->payment?->paid_at?->format(config('system.datetime_format')) ?? '—' }}</strong></div></div>@if ($invoice->remark)<div class="alert alert-info mt-5 mb-0"><strong>{{ __('default.remark') }}:</strong> {{ $invoice->remark }}</div>@endif</div></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('default.close') }}</button></div>
                                </div></div>
                            </div>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-12">{{ __('default.no_invoices_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($invoices->hasPages())<div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3"><span class="text-muted fs-7">Showing {{ $invoices->firstItem() }}–{{ $invoices->lastItem() }} of {{ $invoices->total() }} invoices</span>{{ $invoices->links('pagination::bootstrap-4') }}</div>@endif
        </div>
    </div>
@endsection
