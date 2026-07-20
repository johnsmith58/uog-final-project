@extends('layouts.master')
@section('title', __('default.role'))
@section('breadcrumb', 'Role')
@section('breadcrumb-info', 'Role Details')
@section('content')
    <div class="container">
        <x-detail-view :model="$role" form-title="Role Details" edit-route="admin.roles.edit" :id="$role->id"
            :permission="'role'">
            <div class="row mb-7">
                <label class="col-lg-4 fw-semibold text-muted">{{ __('default.role') }}</label>
                <div class="col-lg-8">
                    <span class="fw-bold fs-6 text-gray-800">{{ $role->name }}</span>
                </div>
            </div>
        </x-detail-view>

        <div class="row mb-7">
            <label class="col-lg-4 fw-semibold text-lg mb-3">{{ __('default.permissions') }}</label>
            <div style="grid-template-columns: 1fr 1fr 1fr;" class="d-grid gap-3 column-gap-3">
                @foreach ($groupedPermissions as $type => $permissions)
                    <div class="p-2 card mt-1  shadow-md">
                        <div class="card-header">
                            <h5 class="card-title">{{ ucfirst(str_replace('_', ' ', $type)) }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="flex flex-column flex-wrap">
                                @foreach ($permissions as $key => $permission)
                                    <div class="col-3 form-check form-check-custom form-check-solid mb-3">
                                        <label class="form-check-label" for="permissions[{{ $type . $key }}]">
                                            {{ $permission }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
