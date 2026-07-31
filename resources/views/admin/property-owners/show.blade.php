@extends('layouts.master')
@section('title', __('default.property_owner'))
@section('breadcrumb', 'Property Owner')
@section('breadcrumb-info', 'Property Owner Details')
@section('content')
    <div class="container">

        <div class="card mb-5">
            <div class="card-body">
                <!--begin::Details-->
                <div class="d-flex flex-wrap flex-sm-nowrap align-items-center">
                    <!--begin: Pic-->
                    <div class="mr-4" style="width: 115px;">
                        <div class="symbol symbol-100px symbol-circle">
                            <img src="{{ asset($admin->profile_img_src ?? 'backend/media/svg/avatars/blank.svg') }}"
                                alt="image">
                        </div>
                    </div>
                    <!--end::Pic-->

                    <!--begin::Info-->
                    <!--begin::Title-->
                    <div class="d-flex justify-content-between w-100">
                        <!--begin::User-->
                        <div class="d-flex flex-column">
                            <!--begin::Name-->
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">{{ $admin->name }}</span>
                            </div>
                            <!--end::Name-->

                            <!--begin::Info-->
                            <div class="d-flex flex-wrap fw-semibold fs-6">
                                <div class="d-flex align-items-center text-gray-800 text-hover-primary me-5 mb-2">
                                    <i class="bi bi-envelope fs-4 me-1"></i>
                                    <span>{{ $admin->email ?? '---' }}</span>
                                </div>
                                <div class="d-flex align-items-center text-gray-800 text-hover-primary me-5 mb-2">
                                    <i class="bi bi-telephone fs-4 me-1"></i>
                                    <span>{{ $admin->phone_number ?? '---' }}</span>
                                </div>
                                <div class="d-flex align-items-center text-gray-800 text-hover-primary me-5 mb-2">
                                    <i class="bi bi-geo-alt fs-4 me-1"></i>
                                    <span>{{ $admin->residential_address ?? '---' }}</span>
                                </div>
                            </div>
                            <!--end::Info-->
                            <!--begin::Info-->
                            <div class="d-flex flex-wrap fw-semibold fs-6">
                                <div class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                    <span>ID: {{ $admin->staff_id ?? '---' }}</span>
                                </div>
                                <div class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                    <span>Member since:
                                        {{ $admin->created_at?->format(config('system.date_format')) ?? '---' }}</span>
                                </div>
                            </div>
                            <!--end::Info-->
                        </div>
                        <!--end::User-->
                        <div>
                            <a href="{{ route('admin.property-owners.edit', $admin->id) }}"
                                class="btn btn-sm btn-light-primary align-self-center flex flex-row">
                                <i class="bi bi-pencil-square fs-4 me-1"></i>
                                <span>Edit</span>
                            </a>
                        </div>
                    </div>
                    <!--end::Title-->
                    <!--end::Info-->
                </div>
                <!--end::Details-->
            </div>
        </div>

        <div>
            <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#profile_tab_pane">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#owned_units_tab_pane">Owned Units</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#tenant_info_tab_pane">Tenant Info</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#maintenance_tab_pane">Maintenance Fees</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#payment_evidence_tab_pane">Payment Evidence</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#payment_history_tab_pane">Payment History</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#maintenance_request_tab_pane">Maintenance Requests</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#lease_info_tab_pane">Lease Information</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#rent_invoices_tab_pane">Rent Invoices</a>
                </li>
            </ul>


            <div class="tab-content rounded-[10px]" id="myTabContent">
                <div class="tab-pane fade show" id="profile_tab_pane" role="tabpanel">
                    <div class="card bg-white">
                        <div class="card-body">
                            <div class="row mb-7">
                                <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.basic_information') }}</label>
                            </div>

                            <x-label-text :title="__('default.username')" :value="$admin->username" />
                            <x-label-text :title="__('default.name')" :value="$admin->name" />
                            <x-label-text :title="__('default.date_of_birth')"
                                :value="$admin->dob?->format(config('system.date_format'))" />
                            <x-label-text :title="__('default.gender')" :value="$admin->gender?->label()" />
                            <x-label-text :title="__('default.identification_number')"
                                :value="$admin->identification_number" />

                            <div class="row mb-7">
                                <label
                                    class="col-lg-4 fw-bold text-gray-800">{{ __('default.contact_information') }}</label>
                            </div>

                            <x-label-text :title="__('default.phone_number')" :value="$admin->phone_number" />
                            <x-label-text :title="__('default.email')" :value="$admin->email" />
                            <x-label-text :title="__('default.emergency_contact_name')"
                                :value="$admin->emergency_contact_name" />
                            <x-label-text :title="__('default.emergency_contact_phone')"
                                :value="$admin->emergency_contact_phone" />
                            <x-label-text :title="__('default.emergency_contact_phone')"
                                :value="$admin->emergency_contact_phone" />
                            <x-label-text :title="__('default.residential_address')" :value="$admin->residential_address" />
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show" id="owned_units_tab_pane" role="tabpanel">
                    @foreach ($unitOwners as $propertyId => $buildings)
                        <span class="text-[14px] mb-1">Property: {{ $buildings->first()->first()->property->name }}</span>

                        <div class="mb-3 ">
                            @foreach ($buildings as $buildingId => $owners)
                                <span class="text-[10px] block  mb-3">Building: {{ $owners->first()->building->name }}</span>
                                @foreach ($owners as $owner)
                                    <div class="card bg-white mb-5">
                                        <div class="card-body">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center">
                                                    <div class="bg-gray-200 rounded p-3 mr-5">
                                                        <i class="bi bi-door-open" style="font-size: 2rem;"></i>
                                                    </div>
                                                    <div class="flex flex-column">
                                                        <span class="text-[14px] font-semibold">{{ $owner->unit->code }}</span>
                                                        <div class="text-gray-600">
                                                            <span>{{ $owner->building->code }}</span> ·
                                                            <span>Floor {{ $owner->unit->floor }}</span> ·
                                                            <span>{{ $owner->unit->unit_type->label() }}</span> ·
                                                            <span>{{ $owner->unit->area }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex flex-col" style="align-items: end;">
                                                    <span>
                                                        <span class="text-[14px] font-semibold">{{ $owner->unit->monthly_price }}
                                                            {{ config('system.currency') }}</span>
                                                        <span class="text-gray-600 text-sm">/monthly</span>
                                                    </span>
                                                    @if(count($owner->unit->activeLeases))
                                                        <span class="text-gray-600">Tenant:
                                                            {{ $owner->unit->activeLeases[0]->tenant?->name }}</span>
                                                    @endif
                                                </div>
                                                <div>
                                                    @php
                                                        switch ($owner->unit->unit_status->value) {
                                                            case App\Enums\UnitStatusEnum::Occupied->value:
                                                                $bg = "custom-green-card";
                                                                break;
                                                            case App\Enums\UnitStatusEnum::Maintenance->value:
                                                                $bg = "custom-orange-card";
                                                                break;
                                                            default:
                                                                $bg = "custom-sky-blue-card";
                                                        }
                                                    @endphp
                                                    <span
                                                        class="unit-status-card {{ $bg }}">{{ $owner->unit->unit_status->label() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    @endforeach
                </div>
                <div class="tab-pane fade show active" id="tenant_info_tab_pane" role="tabpanel">
                    @foreach ($tenantLeases as $tenantLease)
                        <div class="card bg-white mb-5">
                            <div class="card-body">
                                <div class="flex justify-between">
                                    <div class="flex items-center">
                                        <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                            <span
                                                class="symbol-label fs-3 bg-light-success text-success">{{ substr($tenantLease->tenant->name, 0, 1) }}</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[14px] font-semibold">{{ $tenantLease->tenant->name }}</span>
                                            <div class="flex items-center">
                                                <span class="mr-3">
                                                    <i class="bi bi-envelope mr-1"></i>
                                                    <span class="text-gray-600">{{ $tenantLease->tenant->email }}</span>
                                                </span>
                                                <span>
                                                    <i class="bi bi-telephone mr-1"></i>
                                                    <span class="text-gray-600">{{ $tenantLease->tenant->phone_number }}</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col text-end">
                                        <span class="text-gray-600">Unit: <span
                                                class="text-gray-800 font-medium">{{ $tenantLease->unit->code }}</span> </span>
                                        <span class="text-gray-600">Lease until
                                            {{ $tenantLease->end_date->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <span class="text-gray-600">Emergency: {{ $tenantLease->tenant->emergency_contact_name }}
                                    ({{ $tenantLease->tenant->emergency_contact_phone }})</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="tab-pane fade show p-10" id="maintenance_tab_pane" role="tabpanel">
                    Link 3
                </div>
                <div class="tab-pane fade show p-10" id="payment_evidence_tab_pane" role="tabpanel">
                    Link 3
                </div>
                <div class="tab-pane fade show p-10" id="payment_history_tab_pane" role="tabpanel">
                    Link 3
                </div>
                <div class="tab-pane fade show p-10" id="maintenance_request_tab_pane" role="tabpanel">
                    Link 3
                </div>
                <div class="tab-pane fade show p-10" id="lease_info_tab_pane" role="tabpanel">
                    Link 3
                </div>
                <div class="tab-pane fade show p-10" id="rent_invoices_tab_pane" role="tabpanel">
                    Link 3
                </div>
            </div>
        </div>

        {{-- <div class="row">
            <div class="col-9">
                <x-detail-view :model="$admin" :form-title="__('default.property_owner_detail')"
                    edit-route="admin.property-owners.edit" :id="$admin->id" :permission="'admin'">
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.basic_information') }}</label>
                    </div>

                    <x-label-text :title="__('default.username')" :value="$admin->username" />
                    <x-label-text :title="__('default.name')" :value="$admin->name" />
                    <x-label-text :title="__('default.date_of_birth')"
                        :value="$admin->dob?->format(config('system.date_format'))" />
                    <x-label-text :title="__('default.gender')" :value="$admin->gender?->label()" />
                    <x-label-text :title="__('default.identification_number')" :value="$admin->identification_number" />

                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.contact_information') }}</label>
                    </div>

                    <x-label-text :title="__('default.phone_number')" :value="$admin->phone_number" />
                    <x-label-text :title="__('default.email')" :value="$admin->email" />
                    <x-label-text :title="__('default.emergency_contact_name')" :value="$admin->emergency_contact_name" />
                    <x-label-text :title="__('default.emergency_contact_phone')" :value="$admin->emergency_contact_phone" />
                    <x-label-text :title="__('default.emergency_contact_phone')" :value="$admin->emergency_contact_phone" />
                    <x-label-text :title="__('default.residential_address')" :value="$admin->residential_address" />

                </x-detail-view>
            </div>
            <div class="col-3">
                <div class="card card-flush">
                    <div class="card-body text-center">
                        <img class="rounded-2 h-200px"
                            src="{{ asset($admin->profile_img_src ?? 'backend/media/svg/avatars/blank.svg') }}" alt="">
                    </div>
                </div>
            </div>
        </div> --}}

    </div>
@endsection
@push("style")

    <style>
        .unit-status-card {
            font-size: 11px;
            padding: 2px 7px;
            border-radius: 25px;
        }
    </style>
@endpush