@extends('layouts.master')
@section('title', __('default.staff'))
@section('breadcrumb', 'Staff')
@section('breadcrumb-info', 'Staff List')
@section('content')
    <div class="container md-full-container">
        <div class="row g-2 mb-2">
            <div class="col-md-6 col-xl-3 mb-1"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.total_staff') }}</div><div class="fs-2 fw-bold mt-2">{{ $staffStats['total'] }}</div></div></div></div>
            <div class="col-md-6 col-xl-3 mb-1"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.active') }}</div><div class="fs-2 fw-bold text-success mt-2">{{ $staffStats['active'] }}</div></div></div></div>
            <div class="col-md-6 col-xl-3 mb-1"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.on_leave') }}</div><div class="fs-2 fw-bold text-warning mt-2">{{ $staffStats['on_leave'] }}</div></div></div></div>
            <div class="col-md-6 col-xl-3 mb-1"><div class="card h-100"><div class="card-body"><div class="text-uppercase fw-bold fs-7">{{ __('default.inactive') }}</div><div class="fs-2 fw-bold text-secondary mt-2">{{ $staffStats['inactive'] }}</div></div></div></div>
        </div>

        <x-table-list 
            :list="$lists"
            :list-headers="$tbHeaders"
            route-name="admin.admins"
            :title="__('default.staff_list')"
            :model-name="'User'"
            :permission="'staff'"
            :is-disable-bulk-actions="!auth()->user()->can('delete_staff')"
            :statuses="['1' => 'Unlock', '0' => 'Lock']"
            :disable-export-excel="true"
            :disable-import-excel="true"
        >
            <x-slot name="customFilters">@include('admin.partials.property-list-filter')</x-slot>
            <x-slot name="tbody">
                @foreach ($lists as $item)
                    <tr>
                        <td>
                            <div class="form-check form-check-custom form-check-solid">
                                <input class="form-check-input list-check-input list-check-{{ $item->id }}" name=""
                                    type="checkbox" value="{{ $item->id }}" />
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center">
                                <img class="rounded-full h-12 w-12 object-cover mr-2" src="{{ asset($item->profile_img_src ?? 'backend/media/svg/avatars/blank.svg') }}" alt="">
                                <a href="{{ route('admin.admins.show', $item->id) }}" class="underline">{{ $item->staff_id }}</a>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('admin.admins.show', $item->id) }}" class="underline">{{ $item->name }}</a>
                        </td>
                        <td>{{ $item->email }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse($item->assignedProperties as $property)
                                    <span class="badge badge-light-primary">{{ $property->name }}</span>
                                @empty
                                    <span class="text-muted">—</span>
                                @endforelse
                            </div>
                        </td>
                        <td>{{ count($item->roles) > 0 ? $item->roles[0]->name : null }}</td>
                        <td>{{ $item->created_at->format('d M Y,h:m a') }}</td>
                        <td>
                            <div id="status-{{ $item->id }}">
                                <x-badge :status="$item->is_active" :value="[__('default.unlock'), __('default.lock')]" />
                            </div>
                        </td>
                        @can('update_staff')
                            <td>
                                <x-form.input-switch-with-ajax :id="$item->id" :url="route('admin.common.switch-active', [
                                    'modelName' => 'User',
                                    'modelId' => $item->id,
                                    'colName' => 'is_active',
                                ])" :checked="$item->is_active" :permission="'admin'" />
                            </td>
                        @endcan

                        <x-table-action :id="$item->id" route-name="admin.admins" :permission="'staff'" />
                    </tr>
                @endforeach
            </x-slot>
        </x-table-list>


        <div class="row g-2 mt-5">
            @forelse($roleStats as $role)
                <div class="col-md-6 col-xl-4 mb-2">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-4">
                            <span class="symbol symbol-45px">
                                <span class="symbol-label bg-light-primary text-primary">
                                    <i class="bi bi-shield-check fs-3"></i>
                                </span>
                            </span>
                            <div>
                                <div class="fw-bold fs-5">{{ $role['name'] }}</div>
                                <div class="text-muted fs-7">{{ $role['total'] }} staff · {{ $role['active'] }} active</div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-muted">No staff roles found.</div>
            @endforelse
        </div>
    </div>
@endsection
