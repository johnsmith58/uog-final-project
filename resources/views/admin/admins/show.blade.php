@extends('layouts.master')
@section('title', __('default.staff'))
@section('breadcrumb', 'Staff')
@section('breadcrumb-info', 'Staff Details')
@section('content')
    <div class="container">

        <div class="row">
            <div class="col-md-9 col-sm-12">
                <x-detail-view :model="$admin" :form-title="__('default.staff_details')" edit-route="admin.admins.edit" :id="$admin->id"
                    :permission="'staff'">
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.basic_information') }}</label>
                    </div>

                    <x-label-text :title="__('default.username')" :value="$admin->username" />
                    <x-label-text :title="__('default.name')" :value="$admin->name" />
                    <x-label-text :title="__('default.date_of_birth')" :value="$admin->dob?->format(config('system.date_format'))" />
                    <x-label-text :title="__('default.gender')" :value="$admin->gender?->label()" />
                    <x-label-text :title="__('default.nationality')" :value="$admin->nationality" />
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

                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.employment_information') }}</label>
                    </div>
                    
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('ui.assigned_properties') }}</label>
                        <div class="col-lg-8 d-flex flex-wrap gap-2">
                            @forelse($admin->assignedProperties as $property)
                                <a href="{{ route('admin.properties.show', $property) }}" class="badge badge-light-primary fs-7">{{ $property->name }}</a>
                            @empty
                                <span class="text-muted">—</span>
                            @endforelse
                        </div>
                    </div>
                    <x-label-text :title="__('default.position')" :value="$admin->position?->name" />
                    <x-label-text :title="__('default.department')" :value="$admin->department?->name" />
                    <x-label-text :title="__('default.employment_type')" :value="$admin->employment_type?->label()" />
                    <x-label-text :title="__('default.employment_status')" :value="$admin->employment_status?->label()" />
                    <x-label-text :title="__('default.joined_date')" :value="$admin->joined_date?->format(config('system.date_format'))" />
                    <x-label-text :title="__('default.end_date')" :value="$admin->end_date?->format(config('system.date_format'))" />
                    <x-label-text :title="__('default.role')" :value="count($admin->roles) > 0 ? $admin->roles[0]->name : null" />

                </x-detail-view>
            </div>
            <div class="col-lg-3">
                <div class="card card-flush">
                    <div class="card-body text-center">
                        <div class="symbol symbol-150px symbol-circle mb-5">
                            <img src="{{ asset($admin->profile_img_src ?? 'backend/media/svg/avatars/blank.svg') }}" alt="{{ $admin->name }} profile photo" class="object-cover" />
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
