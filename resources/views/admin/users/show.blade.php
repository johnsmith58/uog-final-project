@extends('layouts.master')
@section('title', 'Patient')
@section('breadcrumb', 'Patient')
@section('breadcrumb-info', 'Patient Details')
@section('content')
    <div class="container">
        <x-flash-common-errors />
        <x-flash-message />

        @if ($user->deleted_at)
            <p class="alert alert-warning"><strong>Notice:</strong> This user has been deleted and is no longer active.</p>
            <p class="alert alert-warning">
                <span class="block"><strong>Deleted Option:</strong>:
                    {{ App\Enums\DeleteAccountOptionEnum::from($user->del_options['option'])->getLabel() }}</span>
                <span><strong>Deleted Reason:</strong>: {{ $user->del_options['reason'] }}</span>
            </p>
        @endif

        <x-detail-view :model="$user" form-title="Patient Details" edit-route="admin.users.edit" :id="$user->id"
            :permission="'user'">

            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.profile_image') }}</label>
                <div class="col-lg-8">
                    @if (isset($user->profile_img_src))
                        <div class="w-[125px] h-[125px] rounded-full bg-slate-100 border-2 border-slate-300 mb-5">
                            <img class="w-full h-full rounded-full" src="{{ asset($user->profile_img_src) }}"
                                alt="image">
                        </div>
                        <span class="fw-bold fs-6 text-gray-800">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#kt_modal_1">
                                <i class="fa-solid fa-eye"></i>
                                <span class="ml-3">Click to View</span>
                            </button>
                        </span>
                    @else
                        <div
                            class="w-[125px] h-[125px] rounded-full border-2 bg-red-400 border-red-700 !text-center p-6 mb-5">
                            <span class="block text-8xl text-red-700">{{ $user->name[0] }}</span>
                        </div>
                        <span class="fw-bold fs-6 text-gray-800">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#kt_modal_1">
                                <i class="fa-solid fa-eye"></i>
                                <span class="ml-3">Click to View</span>
                            </button>
                        </span>
                    @endif
                </div>
            </div>

            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">User Name</label>
                <div class="col-lg-8">
                    <span class="fw-bold fs-6 text-gray-800">{{ $user->name ?? '--' }}</span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.phone_number') }}</label>
                <div class="col-lg-8 fv-row">
                    <span class="fw-bold text-gray-800 fs-6 flex flex-row items-center">
                        {{ $user->phone_number ?? '--' }}
                        <x-verify-badge :is-verify="$user->phone_number_verified_at" />
                    </span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">Email Address</label>
                <div class="col-lg-8 fv-row">
                    <span class="fw-bold text-gray-800 fs-6 flex flex-row items-center">
                        {{ $user->email ?? '--' }}
                        <x-verify-badge :is-verify="$user->email_verified_at" />
                    </span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.date_of_birth') }}</label>
                <div class="col-lg-8 fv-row">
                    <span class="fw-bold text-gray-800 fs-6">{{ $user->dob?->format('d M Y') ?? '--' }}</span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.gender') }}</label>
                <div class="col-lg-8 fv-row">
                    <span class="fw-bold text-gray-800 fs-6">{{ $user->gender->name ?? '--' }}</span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.identification_number') }}</label>
                <div class="col-lg-8 fv-row">
                    <span class="fw-bold text-gray-800 fs-6">{{ $user->identification_number ?? '--' }}</span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.status') }}</label>
                <div class="col-lg-8 fv-row">
                    <x-badge :status="$user->is_active" :value="['unlock', 'lock']" />
                </div>
            </div>

            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">Device Type [Mobile]</label>
                <div class="col-lg-8 fv-row">
                    <span class="fw-bold text-gray-800 fs-6">{{ Str::upper($user->device_type ?? '--') }}</span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">App Version [Mobile]</label>
                <div class="col-lg-8 fv-row">
                    <span class="fw-bold text-gray-800 fs-6">{{ $user->app_version ?? '--' }}</span>
                </div>
            </div>

        </x-detail-view>

    </div>
    <div class="container">
        <div class="card shadow-sm mb-xl-5">
            <div class="card-header">
                <h3 class="card-title">Member List</h3>
            </div>
            <div class="card-body py-0">
                <div class="table-responsive">
                    <table class="table table-row-dashed table-row-gray-300 gy-7">
                        <thead>
                            <tr class="fw-bolder fs-6 text-gray-800">
                                <th>{{ __('default.name') }}</th>
                                <th>Relationship Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user->members as $item)
                                <tr>
                                    <td>
                                        <a class="underline text-blue-500" href="{{ route('admin.users.show', $item->member_id) }}">{{ $item->member->name }}</a>
                                    </td>
                                    <td>{{ $item->relationship_type->getLabel() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card mb-xl-5">
            <div class="card-header cursor-pointer">
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">User Attachment</h3>
                </div>

                <div class="justify-content-end pt-5">
                    <form action="{{ route('admin.get-user-attachment-data') }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="patient_id" value="{{ $user->plato_id }}">
                        <button class="btn btn-primary pull-data-btn">
                            <i class="bi bi-cloud-download"></i> Pull Data
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-body">
                <ul class="nav nav-tabs">
                    @foreach ($categories as $index => $category)
                        <li class="nav-item">
                            <a class="nav-link @if ($index == 0) active @endif"
                                id="tab-{{ $index }}" data-bs-toggle="tab" href="#category-{{ $index }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content mt-3">
                    @foreach ($categories as $index => $category)
                        <div class="tab-pane fade @if ($index == 0) show active @endif"
                            id="category-{{ $index }}">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    @if ($category->attachments->isEmpty())
                                        <p class="text-muted">No attachments available.</p>
                                    @else
                                        <ul class="list-group">
                                            @foreach ($category->attachments as $attachment)
                                                <span class="text-decoration-none rounded-md">
                                                    <li
                                                        class="list-group-item d-flex align-items-center justify-content-between rounded-md mb-2">
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ asset('backend/media/svg/files/pdf.svg') }}"
                                                                alt="PDF" width="30" class="me-3">
                                                            <div>
                                                                <h6 class="mb-0">{{ urldecode($attachment->file_name) }}
                                                                </h6>
                                                                <small class="text-muted">
                                                                    Uploaded on
                                                                    {{ \Carbon\Carbon::parse($attachment->created_at)->format('d M Y') }}
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <a href="{{ $attachment->file_src }}" target="_blank"
                                                            class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </li>
                                                </span>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card mb-xl-5">
            <div class="card-header cursor-pointer">
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">{{ __('default.invoices') }}</h3>
                </div>

                <div class="justify-content-end pt-5">
                    <form action="{{ route('admin.get-user-invoice-data') }}" method="POST" style="display: inline;">
                        @csrf
                        <input type="hidden" name="patient_id" value="{{ $user->plato_id }}">
                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                        <button class="btn btn-primary pull-data-btn">
                            <i class="bi bi-cloud-download"></i> Pull Data
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3">
                        @foreach ($invoices as $invoice)
                            <div class="invoice-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm rounded
                                        @if ($loop->first) border-start border-4 border-muted bg-light @endif"
                                data-invoice-id="{{ $invoice->id }}" style="cursor: pointer;">
                                <div>
                                    <div class="text-muted">
                                        <i
                                            class="bi bi-calendar3 text-muted me-1"></i>{{ \Carbon\Carbon::parse($invoice->date)->format('d M Y') }}
                                    </div>
                                    <div class="fw-semibold text-muted">
                                        {{ $invoice->practitioner->name }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="text-muted">
                                        <span>${{ number_format($invoice->total, 2) }}</span>
                                        #{{ $invoice->invoice_plato_number_prefix }}{{ $invoice->invoice_plato_number }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="col-lg-9">
                        <div class="card card-stretch card-bordered mb-5">
                            <div class="card-header">
                                <h3 class="card-title">Invoice Inventories</h3>
                            </div>
                            <div class="card-body">
                                @foreach ($invoices as $invoice)
                                    <div class="invoice-inventory" id="inventory-{{ $invoice->id }}"
                                        style="@if (!$loop->first) display: none; @endif">
                                        @if ($invoice->inventories->count())
                                            <div class="table-responsive">
                                                <div class="mb-3 text-decoration-underline" style="cursor: pointer;">
                                                    {{ \Carbon\Carbon::parse($invoice->date)->format('d M Y') }} -
                                                    <span>{{ $invoice->practitioner->name }}</span>
                                                </div>
                                                <div
                                                    style="margin-bottom: 5px; font-weight: bold; font-size: 15px; cursor:pointer;">
                                                    <a href="{{ route('admin.invoices.show', $invoice->id) }}">
                                                        Invoice NO:
                                                        {{ $invoice->invoice_plato_number_prefix }}{{ $invoice->invoice_plato_number }}
                                                    </a>
                                                </div>
                                                <table class="table table-bordered align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>ID</th>
                                                            <th>{{ __('default.name') }}</th>
                                                            <th>{{ __('default.description') }}</th>
                                                            <th>Qty</th>
                                                            <th>Price</th>
                                                            <th>Disc</th>
                                                            <th>Subtotal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $subtotal = 0;
                                                        @endphp
                                                        @foreach ($invoice->inventories as $item)
                                                            @php
                                                                $qty = $item->qty ?? 1;
                                                                $price = $item->price ?? 0;
                                                                $discount = $item->discount ?? 0;
                                                                $lineTotal = $qty * $price * (1 - $discount / 100);
                                                                $subtotal += $lineTotal;
                                                            @endphp
                                                            <tr style="border-bottom: 1px solid #dee2e6 !important;">
                                                                <td>
                                                                    {{ $item->given_id ?? '--' }}
                                                                </td>
                                                                <td>{{ $item->name ?? '--' }}</td>
                                                                <td>{{ $item->dosage == '' ? '--' : $item->dosage }}</td>
                                                                <td>{{ $qty }}</td>
                                                                <td>${{ number_format($item->unit_price, 2) }}</td>
                                                                <td>{{ number_format($item->discount, 2) }}%</td>
                                                                <td>${{ number_format($item->sub_total, 2) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                    <tfoot>
                                                        <tr style="border-bottom: 1px solid #dee2e6 !important;">
                                                            <td colspan="6" class="text-end"><strong>Subtotal</strong>
                                                            </td>
                                                            <td colspan="2">
                                                                <strong>${{ number_format($invoice->sub_total, 2) }}</strong>
                                                            </td>
                                                        </tr>
                                                        <tr style="border-bottom: 1px solid #dee2e6 !important;">
                                                            <td colspan="6" class="text-end"><strong>{{ __('ui.total') }}</strong>
                                                            </td>
                                                            <td colspan="2">
                                                                <strong>
                                                                    ${{ number_format($invoice->total, 2) }}
                                                                </strong>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        @else
                                            <div class="text-muted">No inventory items available.</div>
                                        @endif
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="kt_modal_1">
        <div class="modal-dialog  !max-w-[500px]">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview</h5>

                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="{{ __('default.close') }}">
                        <span class="svg-icon svg-icon-2x"></span>
                    </div>
                    <!--end::Close-->
                </div>

                <div class="modal-body">
                    <p class="text-gray-800 text-2xl mb-5 font-bold">{{ $user->name }}</p>

                    <p class="text-gray-800 text-md border-b-2 mb-2">{{ __('default.profile_image') }}</p>
                    <div class="w-full h-full rounded-md bg-slate-100 border-2 border-slate-300">
                        <img class="w-full h-full rounded-md"
                            src="{{ $user->profile_img_src ? asset($user->profile_img_src) : asset('backend/media/svg/avatars/placeholder.webp') }}"
                            alt="image">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('default.close') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const invoiceItems = document.querySelectorAll('.invoice-item');
        const allInventories = document.querySelectorAll('.invoice-inventory');

        invoiceItems.forEach(item => {
            item.addEventListener('click', function() {
                const selectedId = this.dataset.invoiceId;

                invoiceItems.forEach(el => el.classList.remove('border-start', 'border-4',
                    'border-muted', 'bg-light'));

                this.classList.add('border-start', 'border-4', 'border-muted', 'bg-light');

                allInventories.forEach(inv => inv.style.display = 'none');

                const targetInventory = document.getElementById('inventory-' + selectedId);
                if (targetInventory) {
                    targetInventory.style.display = 'block';
                }
            });
        });
    });
</script>
