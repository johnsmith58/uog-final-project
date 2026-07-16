@extends('layouts.master')
@section('title', 'Staff')
@section('breadcrumb', 'Staff')
@section('breadcrumb-info', 'Staff Details')
@section('content')
    <div class="container">

        <div class="row">
            <div class="col-9">
                <x-detail-view :model="$admin" form-title="Staff Details" edit-route="admin.admins.edit" :id="$admin->id"
                    :permission="'admin'">
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">Basic Information</label>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Username</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->username }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Name</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->name }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Date of Birth</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->dob }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Gender</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->gender->name }}</span>
                        </div>
                    </div>
                    <div class="row mb-10">
                        <label class="col-lg-4 fw-semibold text-muted">Identification Number</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->identification_number }}</span>
                        </div>
                    </div>

                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">Contact Information</label>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Phone Number</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->phone_number }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Email</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->email }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Emergency Contact Name</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->emergency_contact_name }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Emergency Contact Phone</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->emergency_contact_phone }}</span>
                        </div>
                    </div>
                    <div class="row mb-10">
                        <label class="col-lg-4 fw-semibold text-muted">Residential Address</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->residential_address }}</span>
                        </div>
                    </div>

                    <div class="row mb-7">
                        <label class="col-lg-4 fw-bold text-gray-800">Employment Information</label>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Position</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->position->name }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Department</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->department->name }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Employment Type</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ ucwords(str_replace('_', ' ', $admin->employment_type->name)) }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Employment Status</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ ucwords(str_replace('_', ' ', $admin->employment_status->name)) }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Joined Date</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->joined_date }}</span>
                        </div>
                    </div>
                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">End Date</label>
                        <div class="col-lg-8">
                            <span class="fw-bold fs-6 text-gray-800">{{ $admin->end_date ?? "---" }}</span>
                        </div>
                    </div>


                    <div class="row mb-7">
                        <label class="col-lg-4 fw-semibold text-muted">Role</label>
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