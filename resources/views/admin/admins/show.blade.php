@extends('layouts.master')
@section('title', 'Staff')
@section('breadcrumb', 'Staff')
@section('breadcrumb-info', 'Staff Details')
@section('content')
    <div class="container">

        <div class="row">
            <div class="col-9">
                <x-detail-view :model="$admin" :form-title="__('default.staff_details')" edit-route="admin.admins.edit" :id="$admin->id"
                    :permission="'admin'">
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.basic_information') }}</label>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.username') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->username }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.name') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->name }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.date_of_birth') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->dob }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.gender') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->gender->name }}</span>
                        </div>
                    </div>
                    <div class="row mb-10">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.identification_number') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->identification_number }}</span>
                        </div>
                    </div>

                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.contact_information') }}</label>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.phone_number') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->phone_number }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.email') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->email }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.emergency_contact_name') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->emergency_contact_name }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.emergency_contact_phone') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->emergency_contact_phone }}</span>
                        </div>
                    </div>
                    <div class="row mb-10">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.residential_address') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->residential_address }}</span>
                        </div>
                    </div>

                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">{{ __('default.employment_information') }}</label>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.position') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->position->name }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.department') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->department->name }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.employment_type') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ ucwords(str_replace('_', ' ', $admin->employment_type->name)) }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.employment_status') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ ucwords(str_replace('_', ' ', $admin->employment_status->name)) }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.joined_date') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->joined_date }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.end_date') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->end_date ?? "---" }}</span>
                        </div>
                    </div>


                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">{{ __('default.role') }}</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">
                                @foreach ($admin->roles as $item)
                                    <a class="underline" href="{{ route('admin.roles.show', $item->id) }}">{{ $item->name }}</a>
                                @endforeach
                            </span>
                        </div>
                    </div>
                </x-detail-view>
            </div>
            <div class="col-3">
                <div class="card card-flush">
                    <div class="card-body text-center">
                        <img class="rounded-2 h-200px" src="{{ asset($admin->profile_img_src ?? 'backend/media/svg/avatars/blank.svg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection