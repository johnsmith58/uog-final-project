@extends('layouts.master')
@section('title', 'Admin')
@section('breadcrumb', 'Admin')
@section('breadcrumb-info', 'Admin Details')
@section('content')
    <div class="container">

        <x-detail-view :model="$admin" form-title="Admin Details" edit-route="admin.admins.edit" :id="$admin->id" :permission="'admin'">
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">Admin Name</label>
                <div class="col-lg-8">
                    <span class="fw-bold fs-6 text-gray-800">{{ $admin->name }}</span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">Email</label>
                <div class="col-lg-8">
                    <span class="fw-bold fs-6 text-gray-800">{{ $admin->email }}</span>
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
@endsection
