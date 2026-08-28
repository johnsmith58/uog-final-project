@extends('layouts.master')

@section('title', __('default.payments'))
@section('breadcrumb', __('default.payments'))
@section('breadcrumb-info', __('default.payments'))

@section('content')
    @php($currency = config('system.currency', '฿'))
    <div class="container">
        <div class="nav nav-pills mb-7">
            <a class="btn btn-sm btn-light" href="{{ route('admin.invoices.index') }}">{{ __('default.invoices') }}</a>
            <a class="btn btn-sm btn-primary ms-2" href="{{ route('admin.payments.index') }}">{{ __('default.payments') }}</a>
        </div>

        <div class="row g-2 mb-4">
            <div class="col-md-6 col-xl-3"><div class="card border-0"><div class="card-body py-5"><div class="text-uppercase text-gray-500 fw-semibold fs-7">{{ __('default.total_billed') }}</div><div class="fs-2 fw-bold mt-2">{{ formatMoney($summary['total_billed'], 2) }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card border-0"><div class="card-body py-5"><div class="text-uppercase text-gray-500 fw-semibold fs-7">{{ __('default.collected') }}</div><div class="fs-2 fw-bold text-success mt-2">{{ formatMoney($summary['collected'], 2) }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card border-0"><div class="card-body py-5"><div class="text-uppercase text-gray-500 fw-semibold fs-7">{{ __('default.pending') }}</div><div class="fs-2 fw-bold text-warning mt-2">{{ formatMoney($summary['pending'], 2) }}</div></div></div></div>
            <div class="col-md-6 col-xl-3"><div class="card border-0"><div class="card-body py-5"><div class="text-uppercase text-gray-500 fw-semibold fs-7">{{ __('default.overdue') }}</div><div class="fs-2 fw-bold text-danger mt-2">{{ formatMoney($summary['overdue'], 2) }}</div></div></div></div>
        </div>

        <div class="card mb-4"><div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="padding: 1rem !important;">
            <div class="nav nav-pills gap-2">
                <a class="btn btn-sm {{ $selectedStatus ? 'btn-light' : 'btn-primary' }}" href="{{ route('admin.payments.index', ['per_page' => $perPage]) }}">{{ __('default.all') }}</a>
                @foreach (App\Enums\PaymentStatusEnum::cases() as $status)
                    <a class="btn btn-sm {{ $selectedStatus === $status->value ? 'btn-primary' : 'btn-light' }}" href="{{ route('admin.payments.index', ['status' => $status->value, 'per_page' => $perPage]) }}">{{ $status->label() }}</a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('admin.payments.index') }}" class="d-flex align-items-center gap-2">
                @if ($selectedStatus)<input type="hidden" name="status" value="{{ $selectedStatus }}">@endif
                <label for="payment-per-page" class="text-muted fs-7">{{ __('ui.per_page') }}</label>
                <select id="payment-per-page" name="per_page" class="form-select form-select-sm form-select-solid w-100px" onchange="this.form.submit()">@foreach ([10, 25, 50] as $option)<option value="{{ $option }}" @selected($perPage === $option)>{{ $option }}</option>@endforeach</select>
            </form>
        </div></div>

        <div class="card"><div class="table-responsive"><table class="table table-row-bordered align-middle gy-5 mb-0">
            <thead class="text-uppercase text-gray-600 fw-semibold bg-white"><tr><th class="ps-7">{{ __('default.invoice_ref') }}</th><th>{{ __('default.amount') }}</th><th>{{ __('default.payment_method') }}</th><th>{{ __('default.paid_at') }}</th><th>{{ __('default.evidence') }}</th><th>{{ __('default.verification') }}</th><th class="text-end pe-7">{{ __('default.action') }}</th></tr></thead>
            <tbody>
                @forelse ($payments as $payment)
                    @php($evidence = $payment->evidences->first())
                    <tr>
                        <td class="ps-7"><div class="fw-bold">{{ $payment->invoice?->invoice_no ?? $payment->payment_no }}</div><div class="text-muted text-truncate mw-175px">{{ $payment->charge?->title ?? '—' }}</div></td>
                        <td class="fw-bold">{{ formatMoney($payment->amount, 2) }}</td>
                        <td>{{ $payment->payment_method_type?->label() }}</td>
                        <td>{{ $payment->paid_at?->format('d M Y') }}</td>
                        <td>@if ($evidence)<a href="{{ $evidence->url }}" target="_blank" class="text-primary"><i class="bi bi-download me-1"></i>{{ $evidence->original_name ?? 'View evidence' }}</a>@else <span class="text-muted">—</span> @endif</td>
                        <td><span class="badge badge-light-{{ $payment->status->value === 'verified' ? 'success' : ($payment->status->value === 'rejected' ? 'danger' : 'warning') }}">{{ $payment->status->label() }}</span></td>
                        <td class="text-end pe-7">
                            @if ($payment->status === App\Enums\PaymentStatusEnum::PENDING && $reviewablePaymentIds->contains($payment->id))
                                <button class="payment-status-update-btn custom-card custom-verify-card inline-flex items-center" data-status="verify" data-id="{{ $payment->id }}">
                                    <i class="bi bi-check2-circle fs-4 me-1" style="color: #389e0d;"></i>
                                    <span>{{ __('default.verify') }}</span>
                                </button>
                                <button class="payment-status-update-btn custom-card custom-reject-card inline-flex items-center" data-status="reject" data-id="{{ $payment->id }}">
                                    <i class="bi bi-x-circle fs-4 me-1 text-red-500"></i>
                                    <span>{{ __('default.reject') }}</span>
                                </button>
                            @elseif($payment->status === App\Enums\PaymentStatusEnum::PENDING)
                                <span class="text-muted fs-7">Assigned reviewer only</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-12">{{ __('ui.no_payments_found') }}</td></tr>
                @endforelse
            </tbody>
        </table></div>
        @if ($payments->hasPages())<div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3"><span class="text-muted fs-7">Showing {{ $payments->firstItem() }}–{{ $payments->lastItem() }} of {{ $payments->total() }} payments</span>{{ $payments->links('pagination::bootstrap-4') }}</div>@endif
        </div>
    </div>
@endsection


@push("scripts")
    <script>
        $(document).ready(function() {

            $(".payment-status-update-btn").on('click', function(){
                var status = $(this).data("status");
                var id = $(this).data("id");

                Swal.fire({
                    html: status == "verify" ? "Are you sure you want to verify this payment?" : "Are you sure you want to reject this payment?",
                    icon: "question",
                    buttonsStyling: false,
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: 'Cancel',
                    customClass: {
                        confirmButton: "btn btn-primary",
                        cancelButton: 'btn btn-danger'
                    }
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        
                        var formData = new FormData();
                        formData.append('payment_id', id);
                        formData.append('status', status);

                        console.log(formData, 'formData')

                        Swal.fire({
                            title: "Processing...",
                            html: "Please wait while we process your request.",
                            didOpen: () => {

                                Swal.showLoading();

                                $.ajax({
                                    url: "{{ route('admin.payments.update') }}",
                                    type: 'patch',
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function (response) {
                                        Swal.hideLoading();
                                        Swal.fire({
                                            title: "Success",
                                            text: response.message,
                                            icon: "success",
                                            buttonsStyling: false,
                                            showCancelButton: false,
                                            customClass: {
                                                confirmButton: "btn btn-primary",
                                                cancelButton: 'btn btn-danger'
                                            }
                                        }).then(() => {
                                            location.reload()
                                        })
                                    },
                                    error: function (xhr) {
                                        Swal.hideLoading();
                                        Swal.fire({
                                            title: "Something Went Wrong",
                                            text: xhr.responseJSON?.message ?? "An unexpected error occurred.",
                                            icon: "error",
                                            buttonsStyling: false,
                                            showCancelButton: false,
                                            customClass: {
                                                confirmButton: "btn btn-primary",
                                                cancelButton: 'btn btn-danger'
                                            }
                                        })
                                    }
                                });
                            },
                        })

                    }
                })
            })
        });
    </script>
@endpush
