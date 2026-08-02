@extends('layouts.master')
@section('title', __('default.tenant'))
@section('breadcrumb', 'Tenant')
@section('breadcrumb-info', 'Tenant List')
@section('content')
    <div class="container md-full-container">
        <x-table-list 
            :list="$lists"
            :list-headers="$tbHeaders"
            route-name="admin.tenants"
            :title="__('default.tenant_list')"
            :model-name="'User'"
            :permission="'admin'"
            :statuses="['1' => 'Unlock', '0' => 'Lock']"
            :disable-export-excel="true"
            :disable-import-excel="true"
        >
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
                                <a href="{{ route('admin.tenants.show', $item->id) }}" class="underline">{{ $item->staff_id }}</a>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('admin.tenants.show', $item->id) }}" class="underline">{{ $item->name }}</a>
                        </td>
                        <td>
                            @foreach($item->activeRentedUnits as $unit)
                                <div class="flex flex-col mb-2" style="align-items: end;">
                                    <span class="text-gray-500">{{ $unit->code }}</span>
                                    <span class="text-muted">Unit {{ $unit->pivot->end_date }}</span>
                                </div>
                            @endforeach
                        </td>
                        <td>{{ $item->phone_number }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->created_at->format('d M Y,h:m a') }}</td>
                        <td>
                            <div id="status-{{ $item->id }}">
                                <x-badge :status="$item->is_active" :value="[__('default.unlock'), __('default.lock')]" />
                            </div>
                        </td>
                        @can('activate_admin')
                            <td>
                                <x-form.input-switch-with-ajax :id="$item->id" :url="route('admin.common.switch-active', [
                                    'modelName' => 'User',
                                    'modelId' => $item->id,
                                    'colName' => 'is_active',
                                ])" :checked="$item->is_active" :permission="'admin'" />
                            </td>
                        @endcan

                        <x-table-action :id="$item->id" route-name="admin.tenants" :permission="'admin'" />
                    </tr>
                @endforeach
            </x-slot>
        </x-table-list>
    </div>
@endsection