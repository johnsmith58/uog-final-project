@extends('layouts.master')
@section('title', __('default.property_owner'))
@section('breadcrumb', 'Landlord')
@section('breadcrumb-info', 'Landlord Details')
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
                                alt="image" class="object-cover">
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
                                <div class="d-flex align-items-center text-gray-800 text-hover-primary me-5 mb-2">
                                    <i class="bi bi-globe fs-4 me-1"></i>
                                    <span>{{ $admin->nationality ?? '---' }}</span>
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
                        @can('update_property_owner')<div>
                            <a href="{{ route('admin.property-owners.edit', $admin->id) }}"
                                class="btn btn-sm btn-light-primary align-self-center flex flex-row">
                                <i class="bi bi-pencil-square fs-4 me-1"></i>
                                <span class="text-nowrap">{{ __('default.edit') }}</span>
                            </a>
                        </div>@endcan
                    </div>
                    <!--end::Title-->
                    <!--end::Info-->
                </div>
                <!--end::Details-->
            </div>
        </div>

        <div>
            <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6 property-management-nav">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#profile_tab_pane">{{ __('default.profile') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#owned_units_tab_pane">{{ __('default.owned_units') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#tenant_info_tab_pane">{{ __('default.tenant_info') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#charges_fees_tab_pane">{{ __('default.charges_and_fees') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#payment_evidence_tab_pane">{{ __('default.payment_evidence') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#payment_history_tab_pane">{{ __('portal.payment_history') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#maintenance_request_tab_pane">{{ __('default.maintenance_requests') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#lease_info_tab_pane">{{ __('default.lease_information') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#rent_invoices_tab_pane">{{ __('ui.rent_invoices') }}</a>
                </li>
            </ul>


            <div class="tab-content rounded-[10px]" style="margin-bottom: 24rem;" id="myTabContent">
                <div class="tab-pane fade show active" id="profile_tab_pane" role="tabpanel">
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
                            <x-label-text :title="__('default.nationality')" :value="$admin->nationality" />
                            <x-label-text :title="__('default.identification_number')"
                                :value="$admin->identification_number" />
                            <x-label-text :title="__('default.property')" :value="$admin->assignedProperty?->name" />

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


                            <div class="row mb-7">
                                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.created_by') }}</label>
                                <div class="col-lg-8 fv-row">
                                    <span class="fw-bold text-gray-800 fs-6">
                                        @if ($admin?->createdByUser)
                                            <a class="underline"
                                                href="{{ route('admin.admins.show', $admin->createdByUser) }}">{{ $admin->createdByUser->username }}</a>
                                        @else
                                            {{ '---' }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="row mb-7">
                                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.updated_by') }}</label>
                                <div class="col-lg-8 fv-row">
                                    <span class="fw-bold text-gray-800 fs-6">
                                        @if ($admin?->updatedByUser)
                                            <a class="underline"
                                                href="{{ route('admin.admins.show', $admin->updatedByUser) }}">{{ $admin->updatedByUser->username }}</a>
                                        @else
                                            {{ '---' }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <x-label-text :title="__('default.created_at')"
                                :value="$admin->created_at?->format(config('system.datetime_format'))" />
                            <x-label-text :title="__('default.updated_at')"
                                :value="$admin->updated_at?->format(config('system.datetime_format'))" />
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
                                                                $bg = "custom-occupied-card";
                                                                break;
                                                            case App\Enums\UnitStatusEnum::Maintenance->value:
                                                                $bg = "custom-maintenance-card";
                                                                break;
                                                            default:
                                                                $bg = "custom-available-card";
                                                        }
                                                    @endphp
                                                    <span class="custom-card {{ $bg }}">{{ $owner->unit->unit_status->label() }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    @endforeach
                </div>
                <div class="tab-pane fade show" id="tenant_info_tab_pane" role="tabpanel">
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
                                            <div>
                                                <span>
                                                    <i class="bi bi-globe mr-1"></i>
                                                    <span class="text-gray-600">{{ $tenantLease->tenant->nationality }}</span>
                                                </span>
                                            </div>
                                            <div class="flex items-center">
                                                <span class="mr-3">
                                                    <i class="bi bi-envelope mr-1"></i>
                                                    <span class="text-gray-600">{{ $tenantLease->tenant->email }}</span>
                                                </span>
                                                <span class="mr-3">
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
                <div class="tab-pane fade show" id="maintenance_request_tab_pane" role="tabpanel">
                    <div class="card bg-white">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('default.existing_requests_for_this_owners_units') }}</h3>
                            <div class="card-toolbar">

                                {{-- <x-form.submit-modal btnTxt="Create Request" title="Submit Maintenance Request">
                                    <div class="row">
                                        <x-form.input-select :is-plain-text="false" :input-title="__('default.unit')"
                                            inputName="unit_id" className="col-6" optionKey="code" :options="$units"
                                            :input-value="null" />

                                        <x-form.input-select :is-plain-text="false" :input-title="__('default.category')"
                                            inputName="maintenance_request_category_id" className="col-6"
                                            :options="$maintenanceRequestCategories" :input-value="null" />
                                    </div>

                                    <x-form.input-select :is-plain-text="true" :input-title="__('default.priority')"
                                        inputName="priority" className="col-12" :options="$priorities"
                                        :input-value="null" />

                                    <x-form.input-text :input-title="__('default.title')" inputName="title"
                                        className="col-12" inputType="text" :input-value="null" />

                                    <x-form.input-textarea :input-title="__('default.description')" inputName="description"
                                        className="col-12" inputType="text" :input-value="null" />
                                </x-submit-modal> --}}
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped gy-7 gs-7">
                                    <thead>
                                        <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                            <th>{{ __('default.unit') }}</th>
                                            <th class="w-200px">{{ __('default.title') }}</th>
                                            <th class="w-300px">{{ __('default.description') }}</th>
                                            <th>{{ __('default.category') }}</th>
                                            <th>{{ __('default.priority') }}</th>
                                            <th>{{ __('default.status') }}</th>
                                            <th>{{ __('default.request_date') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($maintenanceRequests as $maintenanceRequest)
                                            <tr>
                                                <td>{{ $maintenanceRequest->unit->code }}</td>
                                                <td>{{ $maintenanceRequest->title }}</td>
                                                <td>{{ $maintenanceRequest->description }}</td>
                                                <td>{{ $maintenanceRequest->maintenanceRequestCategory?->name }}</td>
                                                <td>
                                                    @php
                                                        switch ($maintenanceRequest->priority?->value) {
                                                            case App\Enums\MaintenanceRequestPriorityEnum::LOW->value:
                                                                $bg = "custom-sky-blue-card";
                                                                break;
                                                            case App\Enums\MaintenanceRequestPriorityEnum::MEDIUM->value:
                                                                $bg = "custom-green-card";
                                                                break;
                                                            case App\Enums\MaintenanceRequestPriorityEnum::HIGH->value:
                                                                $bg = "custom-orange-card";
                                                                break;
                                                            case App\Enums\MaintenanceRequestPriorityEnum::URGENT->value:
                                                                $bg = "custom-red-card";
                                                                break;
                                                            default:
                                                                $bg = "custom-sky-blue-card";
                                                        }
                                                    @endphp
                                                    <span
                                                        class="custom-card {{ $bg }}">{{ $maintenanceRequest->priority?->label() }}</span>
                                                </td>
                                                <td>
                                                    @php
                                                        switch ($maintenanceRequest->status?->value) {
                                                            case App\Enums\MaintenanceRequestStatusEnum::PENDING->value:
                                                                $bg = "custom-orange-card";
                                                                break;
                                                            case App\Enums\MaintenanceRequestStatusEnum::IN_PROGRESS->value:
                                                                $bg = "custom-sky-blue-card";
                                                                break;
                                                            case App\Enums\MaintenanceRequestStatusEnum::COMPLETED->value:
                                                                $bg = "custom-green-card";
                                                                break;
                                                            case App\Enums\MaintenanceRequestStatusEnum::CANCELLED->value:
                                                                $bg = "custom-red-card";
                                                                break;
                                                            default:
                                                                $bg = "custom-sky-blue-card";
                                                        }
                                                    @endphp
                                                    <span
                                                        class="custom-card {{ $bg }}">{{ $maintenanceRequest->status?->label() }}</span>
                                                </td>
                                                <td>{{ $maintenanceRequest->request_date?->format('d M Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show " id="charges_fees_tab_pane" role="tabpanel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-8 gap-3">
                        <form method="GET" action="{{ route('admin.property-owners.show', $admin) }}" class="d-flex gap-2">
                            <select name="charges_month" class="form-select form-select-solid w-150px">@foreach(range(1, 12) as $month)<option value="{{ $month }}" @selected($chargeMonth === $month)>{{ \Carbon\Carbon::create()->month($month)->format('F') }}</option>@endforeach</select>
                            <select name="charges_year" class="form-select form-select-solid w-100px">@foreach(range(now()->year - 3, now()->year + 1) as $year)<option value="{{ $year }}" @selected($chargeYear === $year)>{{ $year }}</option>@endforeach</select>
                            <button class="btn btn-light-primary"><i class="bi bi-arrow-clockwise"></i>{{ __('default.refresh') }}</button>
                        </form>
                    </div>
                    <div class="row g-5 mb-5">
                        <div class="col-md-6 col-xl-3"><div class="card"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.total_charges') }}</div><div class="fs-2 fw-bold mt-2">{{ $chargeStats['total'] }}</div></div></div></div>
                        <div class="col-md-6 col-xl-3"><div class="card bg-light-warning"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('portal.pending_payment') }}</div><div class="fs-2 fw-bold text-warning mt-2">{{ $chargeStats['pending'] }}</div></div></div></div>
                        <div class="col-md-6 col-xl-3"><div class="card bg-light-primary"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('ui.under_review') }}</div><div class="fs-2 fw-bold text-primary mt-2">{{ $chargeStats['under_review'] }}</div></div></div></div>
                        <div class="col-md-6 col-xl-3"><div class="card bg-light-danger"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.amount_due') }}</div><div class="fs-2 fw-bold text-danger mt-2">{{ number_format($chargeStats['amount_due']) }} {{ config('system.currency') }}</div></div></div></div>
                    </div>
                    <div class="card bg-white">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('default.all_charges') }} — {{ \Carbon\Carbon::create()->month($chargeMonth)->format('F') }} {{ $chargeYear }}</h3>

                            <div class="card-toolbar">
                                <span class="text-gray-600 mr-1">Total: </span>
                                <span class="text-gray-800 font-semibold">{{ number_format($chargeStats['amount_due']) }}
                                    {{ config('system.currency') }}</span>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped gy-7 gs-7">
                                    <thead>
                                        <tr class="fw-semibold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                            <th style="min-width: 190px;">No.</th>
                                            <th style="min-width: 150px;">{{ __('default.charge_type') }}</th>
                                            <th style="min-width: 100px;">{{ __('default.unit') }}</th>
                                            <th style="min-width: 100px;">{{ __('default.period') }}</th>
                                            <th style="min-width: 190px;">{{ __('default.amount') }}</th>
                                            <th style="min-width: 100px;">{{ __('default.due_date') }}</th>
                                            <th style="min-width: 110px;">{{ __('default.status') }}</th>
                                            <th style="min-width: 100px;">{{ __('default.payment') }}</th>
                                            <th style="min-width: 170px;">{{ __('default.action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($charges as $charge)
                                            <tr>
                                                <td>{{ $charge->charge_no }}</td>
                                                <td>
                                                    <div class="flex flex-col justify-start">
                                                        <span class="text-gray-800 font-medium">{{ $charge->title }}</span>
                                                        <span class="text-gray-600 text-sm">{{ $charge->chargeType?->name }}</span>
                                                    </div>
                                                </td>
                                                <td>{{ $charge->unit?->code }}</td>
                                                <td>{{ $charge->billing_month?->format("d, M Y") }}</td>
                                                <td>
                                                    <div class="flex flex-col justify-start">
                                                        @if($charge->amount > 0)
                                                            <span class="text-gray-800">Amount: {{ number_format($charge->amount) }} {{ config('system.currency') }}</span>
                                                        @else
                                                            <span class="text-gray-600">Amount: 0 {{ config('system.currency') }}</span>
                                                        @endif

                                                        @if($charge->paid_amount > 0)
                                                            <span class="text-success">Paid: {{ number_format($charge->paid_amount) }} {{ config('system.currency') }}</span>
                                                        @else
                                                            <span class="text-gray-600">Paid: 0 {{ config('system.currency') }}</span>
                                                        @endif
                                                        
                                                        @if($charge->balance_amount > 0)
                                                            <span class="text-danger">Balance: {{ number_format($charge->balance_amount) }} {{ config('system.currency') }}</span>
                                                        @else
                                                            <span class="text-success">Balance: 0 {{ config('system.currency') }}</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>{{ $charge->due_date?->format("d, M Y") }}</td>
                                                <td>
                                                    @php
                                                        switch ($charge->status?->value) {
                                                            case App\Enums\ChargeStatusEnum::PENDING->value:
                                                                $bg = "custom-pending-card";
                                                                break;
                                                            case App\Enums\ChargeStatusEnum::PAID->value:
                                                                $bg = "custom-paid-card";
                                                                break;
                                                            case App\Enums\ChargeStatusEnum::OVERDUE->value:
                                                                $bg = "custom-overdue-card";
                                                                break;
                                                            case App\Enums\ChargeStatusEnum::CANCELLED->value:
                                                                $bg = "custom-cancelled-card";
                                                                break;
                                                            case App\Enums\ChargeStatusEnum::DRAFT->value:
                                                                $bg = "custom-draft-card";
                                                                break;
                                                            default:
                                                                $bg = "custom-pending-card";
                                                        }
                                                    @endphp
                                                    <span class="custom-card {{ $bg }}">{{ $charge->status?->label() }}</span>
                                                </td>
                                                <td>
                                                    @if(count($charge->payments))
                                                        <div class="flex flex-col justify-start">
                                                            <span class="text-gray-800 font-medium">{{ $charge->payments[0]?->payment_method_type?->label() }}</span>
                                                            <span class="text-gray-600 text-sm">{{ $charge->payments[0]?->paid_at?->format(config('system.date_format')) }}</span>
                                                        </div>
                                                    @else
                                                        <span class="text-gray-600">—</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(count($charge->payments))
                                                        @if($charge->payments[0]?->status->value == App\Enums\PaymentStatusEnum::VERIFIED->value)
                                                            <span class="text-success font-medium">{{ $charge->payments[0]?->invoice->invoice_no }}</span>
                                                        @elseif($charge->payments[0]?->status->value == App\Enums\PaymentStatusEnum::PENDING->value)
                                                            @if(count($charge->payments[0]?->evidences))
                                                                <button 
                                                                    data-file-path="{{ asset('storage/'.$charge->payments[0]?->evidences[0]?->file_path) }}"
                                                                    data-remark="{{ $charge->payments[0]?->evidences[0]?->remark }}"
                                                                    data-paid-at="{{ $charge->payments[0]?->paid_at?->format('d, M Y') }}"
                                                                    data-payment-no="{{ $charge->payments[0]?->payment_no }}"
                                                                    data-payment-method="{{ $charge->payments[0]?->payment_method_type?->label() }}"
                                                                    data-reference-no="{{ $charge->payments[0]?->reference_no }}"
                                                                    data-amount="{{ $charge->payments[0]?->amount }} {{ config('system.currency') }}"
                                                                    type="button"
                                                                    class="custom-card custom-view-card btn-evidence-modal mb-3"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#payment-evidence-modal"
                                                                >
                                                                    <div class="flex items-center">
                                                                        <i class="bi bi-eye fs-4 me-1 text-blue-500"></i>
                                                                        <span>View Evidence</span>
                                                                    </div>
                                                                </button>
                                                            @endif
                                                            <div>
                                                                <button class="payment-status-update-btn custom-card custom-verify-card inline-flex items-center" data-status="verify" data-id="{{ $charge->payments[0]?->id }}">
                                                                    <i class="bi bi-check2-circle fs-4 me-1" style="color: #389e0d;"></i>
                                                                    <span>{{ __('default.verify') }}</span>
                                                                </button>
                                                                <button class="payment-status-update-btn custom-card custom-reject-card inline-flex items-center" data-status="reject" data-id="{{ $charge->payments[0]?->id }}">
                                                                    <i class="bi bi-x-circle fs-4 me-1 text-red-500"></i>
                                                                    <span>{{ __('default.reject') }}</span>
                                                                </button>
                                                            </div>
                                                        @else
                                                            <i class="bi bi-x-circle fs-4 me-1 text-red-500"></i>
                                                            <span class="text-red-500">{{ __('default.rejected') }}</span>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="9" class="text-center text-muted py-10">No charges found for this period.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if($charges->hasPages())<div class="card-footer">{{ $charges->links() }}</div>@endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show" id="payment_evidence_tab_pane" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('default.submit_payment_evidence') }}</h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.property-owners.submit-payment', $admin) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-5">
                                    <label class="form-label required">{{ __('default.select_charge_to_pay') }}</label>
                                    <select name="charge_id" class="form-select" required>
                                        <option value="">— Select charge —</option>
                                        @foreach($payableCharges as $charge)<option value="{{ $charge->id }}">{{ $charge->title }} · {{ $charge->unit?->code }} · {{ number_format($charge->balance_amount) }} {{ config('system.currency') }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-5">
                                        <label class="form-label required">{{ __('default.payment_date') }}</label>
                                        <input type="date" name="paid_at" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                                    </div>
                                    <div class="col-md-6 mb-5">
                                        <label class="form-label required">{{ __('default.payment_method') }}</label>
                                        <select name="payment_method_type" class="form-select" required>
                                            @foreach(\App\Enums\PaymentMethodTypeEnum::cases() as $method)
                                                <option value="{{ $method->value }}">{{ $method->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-5">
                                    <label class="form-label">{{ __('default.reference_transaction_no') }}</label>
                                    <input name="reference_no" class="form-control">
                                </div>
                                <div class="mb-5">
                                    <label class="form-label required">{{ __('default.payment_slip_evidence') }}</label>
                                    <input type="file" name="evidence" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                    <div class="form-text">PNG, JPG, or PDF up to 5MB.</div>
                                </div>
                                <div class="mb-5">
                                    <label class="form-label">{{ __('default.note') }}</label>
                                    <textarea name="remark" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="text-end">
                                    <button class="btn btn-primary">{{ __('default.submit_payment_evidence') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade show" id="payment_history_tab_pane" role="tabpanel">
                    <div class="card"><div class="card-header"><h3 class="card-title">{{ __('portal.payment_history') }}</h3></div><div class="table-responsive"><table class="table table-row-bordered gy-7 gs-7"><thead><tr><th>{{ __('ui.invoice_charge') }}</th><th>{{ __('default.amount') }}</th><th>{{ __('ui.method') }}</th><th>{{ __('ui.paid_date') }}</th><th>{{ __('default.verification') }}</th><th>{{ __('default.evidence') }}</th></tr></thead><tbody>@forelse($paymentHistory as $payment)<tr><td>{{ $payment->invoice?->invoice_no ?? $payment->charge?->title }}</td><td>{{ number_format($payment->amount) }} {{ config('system.currency') }}</td><td>{{ $payment->payment_method_type?->label() }}</td><td>{{ $payment->paid_at?->format('d M Y') }}</td><td><span class="badge badge-light-{{ $payment->status->value === 'verified' ? 'success' : ($payment->status->value === 'rejected' ? 'danger' : 'warning') }}">{{ $payment->status->label() }}</span></td><td>@if($payment->evidences->first())<a href="{{ asset('storage/'.$payment->evidences->first()->file_path) }}" target="_blank">{{ __('ui.view') }}</a>@else — @endif</td></tr>@empty<tr><td colspan="6" class="text-center">{{ __('ui.no_payments_found') }}</td></tr>@endforelse</tbody></table></div>@if($paymentHistory->hasPages())<div class="card-footer">{{ $paymentHistory->links() }}</div>@endif</div>
                </div>
                <div class="tab-pane fade show" id="lease_info_tab_pane" role="tabpanel">
                    @forelse($tenantLeases as $lease)<div class="card mb-5"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="fw-bold">{{ $lease->unit?->code }} → {{ $lease->tenant?->name }}</div><div class="text-muted">Lease #{{ str($lease->id)->limit(8, '') }}</div></div><span class="badge badge-light-{{ $lease->lease_status->value === 'active' ? 'success' : 'secondary' }}">{{ $lease->lease_status->label() }}</span></div><div class="row mt-5"><div class="col-md-3">{{ __('default.start_date') }}<br><b>{{ $lease->start_date?->format('d M Y') }}</b></div><div class="col-md-3">{{ __('default.end_date') }}<br><b>{{ $lease->end_date?->format('d M Y') }}</b></div><div class="col-md-3">{{ __('portal.monthly_rent') }}<br><b>{{ number_format($lease->montly_rent_fee) }} {{ config('system.currency') }}</b></div><div class="col-md-3">{{ __('ui.security_deposit') }}<br><b>{{ number_format($lease->security_deposit_fee) }} {{ config('system.currency') }}</b></div></div></div></div>@empty<div class="card"><div class="card-body text-center text-muted">{{ __('ui.no_lease_information_found') }}</div></div>@endforelse
                </div>
                <div class="tab-pane fade show" id="rent_invoices_tab_pane" role="tabpanel">
                    <div class="card"><div class="card-header"><h3 class="card-title">{{ __('ui.rent_invoices') }}</h3><div class="card-toolbar">Total: {{ number_format($rentInvoices->sum('amount')) }} {{ config('system.currency') }}</div></div><div class="table-responsive"><table class="table table-row-bordered gy-7 gs-7"><thead><tr><th>{{ __('default.description') }}</th><th>{{ __('default.unit') }}</th><th>{{ __('default.tenant') }}</th><th>{{ __('default.amount') }}</th><th>{{ __('ui.issued') }}</th><th>{{ __('default.status') }}</th></tr></thead><tbody>@forelse($rentInvoices as $invoice)<tr><td>{{ $invoice->payment?->charge?->title ?? $invoice->invoice_no }}</td><td>{{ $invoice->unit?->code }}</td><td>{{ $invoice->payment?->charge?->user?->name ?? '—' }}</td><td>{{ number_format($invoice->amount) }} {{ config('system.currency') }}</td><td>{{ $invoice->issued_at?->format('d M Y') }}</td><td><span class="badge badge-light-success">Paid</span></td></tr>@empty<tr><td colspan="6" class="text-center">{{ __('default.no_invoices_found') }}</td></tr>@endforelse</tbody></table></div>@if($rentInvoices->hasPages())<div class="card-footer">{{ $rentInvoices->links() }}</div>@endif</div>
                </div>
            </div>
        </div>

        {{-- payment evidence modal --}}
        <div class="modal fade" tabindex="-1" id="payment-evidence-modal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title text-xl font-medium">Payment Evidence</h3>
                    </div>

                    <div class="modal-body">
                        <img class="img-fluid payment_img_src" alt="Payment Evidence" style="width: 100%; margin: 0 auto; max-height: 600px;">
                        <p class="mt-3 mb-3 text-ml font-medium payment_remark"></p>

                        <div class="flex flex-col">
                            <span class="text-md font-weight-bold">Payment Info</span>
                            <span class="text-gray-600">Payment No: <span class="payment_no font-medium">Card</span></span>
                            <span class="text-gray-600">Payment Method: <span class="payment_method font-medium">Card</span></span>
                            <span class="text-gray-600">Reference No: <span class="payment_reference_no font-medium">Card</span></span>
                            <span class="text-gray-600">Amount: <span class="payment_amount font-medium">Card</span></span>
                            <span class="text-gray-600">Paid At: <span class="payment_paid_at font-medium">Card</span></span>
                        </div>
                
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ __('default.close') }}</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- payment evidence modal --}}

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
@push("scripts")
    <script>
        $(document).ready(function() {
            $(".btn-evidence-modal").click(function() {
                var filePath = $(this).data("file-path");
                var remark = $(this).data("remark");
                var paidAt = $(this).data("paid-at");
                var paymentNo = $(this).data("payment-no");
                var paymentMethod = $(this).data("payment-method");
                var referenceNo = $(this).data("reference-no");
                var amount = $(this).data("amount");

                $("#payment-evidence-modal .payment_img_src").attr("src", filePath);
                $("#payment-evidence-modal .payment_remark").text(`Remark: ${remark}`);
                $("#payment-evidence-modal .payment_paid_at").text(paidAt);
                $("#payment-evidence-modal .payment_no").text(paymentNo);
                $("#payment-evidence-modal .payment_method").text(paymentMethod);
                $("#payment-evidence-modal .payment_reference_no").text(referenceNo);
                $("#payment-evidence-modal .payment_amount").text(amount);
            });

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

                        Swal.fire({
                            title: "Processing...",
                            html: "Please wait while we process your request.",
                            didOpen: () => {

                                Swal.showLoading();

                                $.ajax({
                                    url: "{{ route('admin.property-owners.payments-update', $admin->id) }}",
                                    type: 'post',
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
