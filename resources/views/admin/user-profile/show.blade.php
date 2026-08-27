@extends('layouts.master')
@section('title', 'Profile')
@section('breadcrumb', 'Profile')
@section('breadcrumb-info', 'Profile Details')
@section('content')
    @php($isPortalUser = $data->hasAnyRole([\App\Models\Role::$tenant, \App\Models\Role::$propertyOwner]))
    <div class="container">

        <div class="row g-5">
            <div class="col-lg-9 mb-3">
                <x-detail-view :model="$data" form-title="Profile Details" edit-route="profile.edit" :id="$data->id"
                    :allow-skip-permission="true" :permission="'user'">
                    <div class="row mb-7"><label class="col-lg-4 fw-bold text-gray-800">{{ __('default.basic_information') }}</label></div>
                    <x-label-text :title="__('default.name')" :value="$data->name" />
                    <x-label-text :title="__('default.email')" :value="$data->email" />
                    <x-label-text :title="__('default.date_of_birth')" :value="$data->dob?->format(config('system.date_format'))" />
                    <x-label-text :title="__('default.gender')" :value="$data->gender?->label()" />
                    <x-label-text :title="__('default.nationality')" :value="$data->nationality" />
                    <x-label-text :title="__('default.identification_number')" :value="$data->identification_number" />

                    <div class="row mb-7 mt-10"><label class="col-lg-4 fw-bold text-gray-800">{{ __('default.contact_information') }}</label></div>
                    <x-label-text :title="__('default.phone_number')" :value="$data->phone_number" />
                    <x-label-text :title="__('default.emergency_contact_name')" :value="$data->emergency_contact_name" />
                    <x-label-text :title="__('default.emergency_contact_phone')" :value="$data->emergency_contact_phone" />
                    <x-label-text :title="__('default.residential_address')" :value="$data->residential_address" />

                    @unless($isPortalUser)
                        <div class="row mb-7 mt-10"><label class="col-lg-4 fw-bold text-gray-800">{{ __('default.employment_information') }}</label></div>
                        <x-label-text :title="__('default.position')" :value="$data->position?->name" />
                        <x-label-text :title="__('default.department')" :value="$data->department?->name" />
                        <x-label-text :title="__('default.employment_type')" :value="$data->employment_type?->label()" />
                        <x-label-text :title="__('default.employment_status')" :value="$data->employment_status?->label()" />
                        <x-label-text :title="__('default.joined_date')" :value="$data->joined_date?->format(config('system.date_format'))" />
                        <x-label-text :title="__('default.end_date')" :value="$data->end_date?->format(config('system.date_format'))" />
                    @endunless
                    <x-label-text :title="__('default.role')" :value="$data->roles->pluck('name')->join(', ')" />
                </x-detail-view>
            </div>

            <div class="col-lg-3">
                <div class="card card-flush">
                    <div class="card-body text-center">
                        <div class="symbol symbol-150px symbol-circle mb-5">
                            <img src="{{ asset($data->profile_img_src ?? 'backend/media/svg/avatars/blank.svg') }}" alt="{{ $data->name }} profile photo" class="object-cover" />
                        </div>
                        <div class="fw-bold fs-4 text-gray-900">{{ $data->name }}</div>
                        <div class="text-muted mt-1">{{ $isPortalUser ? $data->roles->pluck('name')->join(', ') : ($data->position?->name ?? 'Staff member') }}</div>
                        @if(!$isPortalUser && $data->employment_status)
                            <span class="badge badge-light-primary mt-4">{{ $data->employment_status->label() }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
