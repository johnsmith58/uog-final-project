@extends('layouts.master')
@section('title', 'Profile')
@section('breadcrumb', 'Profile')
@section('breadcrumb-info', 'Profile Detail')
@section('content')
    <div class="container">
        <x-flash-common-errors />
        <x-flash-message />

        <x-detail-view :model="$data" form-title="Profile Details" edit-route="admin.auth.user.edit" :id="$data->id" :allow-skip-permission="true" :permission="'user'">
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">Name</label>
                <div class="col-lg-8">
                    <span class="fw-bold fs-6 text-gray-800">{{ $data->name }}</span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">Email</label>
                <div class="col-lg-8">
                    <span class="fw-bold fs-6 text-gray-800">{{ $data->email }}</span>
                </div>
            </div>
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">Role</label>
                <div class="col-lg-8">
                    <span class="fw-bold fs-6 text-gray-800">
                        @foreach ($data->roles as $item)
                            <a class="underline" href="{{ route('admin.roles.show', $item->id) }}">{{ $item->name }}</a>
                        @endforeach
                    </span>
                </div>
            </div>
        </x-detail-view>


    </div>
@endsection
