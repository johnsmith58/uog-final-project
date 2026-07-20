@extends('layouts.master')
@section('title', __('default.role'))
@section('breadcrumb', 'Role')
@section('breadcrumb-info', 'Role List')
@section('content')
    <div class="container">

        <x-flash-common-errors />
        <x-flash-message />

        <x-table-list
            :list="$lists"
            :list-headers="$tbHeaders"
            route-name="admin.roles"
            :title="__('default.role_list')"
            :model-name="'Role'"
            :relations="['users']"
            :permission="'role'"
            :disable-filter-status="false"
            :disable-date-filter="false"
            :disable-export-excel="false"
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
                            <a href="{{ route('admin.roles.show', $item->id) }}" class="underline">{{ $item->name }}</a>
                        </td>
                        <td>{{ $item->created_at->format('d M Y,h:m a') }}</td>
                        <x-table-action :id="$item->id" route-name="admin.roles" :permission="'role'"/>
                    </tr>
                @endforeach
            </x-slot>
        </x-table-list>
    </div>
@endsection
