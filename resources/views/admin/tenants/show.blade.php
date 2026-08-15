@extends('layouts.master')
@section('title', __('default.tenant'))
@section('breadcrumb', 'Tenant')
@section('breadcrumb-info', 'Tenant Details')
@section('content')
    <div class="container">

        <div class="row">
            <div class="col-9">
                <x-detail-view :model="$admin" :form-title="__('default.tenant_detail')" edit-route="admin.tenants.edit"
                    :id="$admin->id" :permission="'tenant'">
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.basic_information') }}</label>
                    </div>

                    <x-label-text :title="__('default.username')" :value="$admin->username" />
                    <x-label-text :title="__('default.name')" :value="$admin->name" />
                    <x-label-text :title="__('default.date_of_birth')"
                        :value="$admin->dob?->format(config('system.date_format'))" />
                    <x-label-text :title="__('default.gender')" :value="$admin->gender?->label()" />
                    <x-label-text :title="__('default.nationality')" :value="$admin->nationality" />
                    <x-label-text :title="__('default.identification_number')" :value="$admin->identification_number" />
                    <x-label-text :title="__('default.property')" :value="$admin->assignedProperty?->name" />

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
            <div class="col-lg-3">
                <div class="card card-flush">
                    <div class="card-body text-center">
                        <div class="symbol symbol-150px symbol-circle mb-5">
                            <img src="{{ asset($admin->profile_img_src ?? 'backend/media/svg/avatars/blank.svg') }}"
                                alt="{{ $admin->name }} profile photo" class="object-cover" />
                        </div>
                        <div class="fw-bold fs-4 text-gray-900">{{ $admin->name }}</div>
                        <div class="text-muted mt-1">{{ $admin->position?->name ?? 'Staff member' }}</div>
                        @if($admin->employment_status)
                            <span class="badge badge-light-primary mt-4">{{ $admin->employment_status->label() }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection