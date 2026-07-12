@extends('layouts.master')
@section('title', 'Dashboard')
@section('breadcrumb', 'Patient')
@section('breadcrumb-info', 'Patient List')
@section('content')
    <div class="container">

        <x-flash-common-errors />
        <x-flash-message />

        <x-table-list :list="$users" :list-headers="$tbHeaders" route-name="admin.users" title="Patient List" :model-name="'User'" :permission="'user'" :permission="'admin'" :statuses="['1' => 'Unlock', '0' => 'Lock']">
            <x-slot name="tbody">
                @foreach ($users as $item)
                    <tr>
                        <td>
                            <div class="form-check form-check-custom form-check-solid">
                                <input class="form-check-input list-check-input list-check-{{ $item->id }}" name=""
                                    type="checkbox" value="{{ $item->id }}" />
                            </div>
                        </td>
                        <td>
                            <div class="flex flex-row items-center">
                                @if (isset($item->profile_img_src))
                                    <div
                                        class="min-w-[40px] min-h-[40px] rounded-full bg-slate-100 border-2 border-slate-300 overflow-hidden">
                                        <img class="w-[40px] h-[40px]" src="{{ asset($item->profile_img_src) }}"
                                            alt="image">
                                    </div>
                                @else
                                    <div
                                        class="min-w-[40px] min-h-[40px] rounded-full border-2 bg-red-400 border-red-700 !text-center p-1">
                                        <span class="block text-3xl text-red-700">{{ $item->name[0] }}</span>
                                    </div>
                                @endif
                                <a href="{{ route('admin.users.show', $item->id) }}"
                                    class="ml-2 underline">{{ $item->name ?? '--' }}</a>
                            </div>
                        </td>
                        <td>
                            <span class="flex flex-row items-center">
                                {{ $item->phone_number }}
                                <x-verify-badge :is-verify="$item->phone_number_verified_at" />
                            </span>
                        </td>
                        <td>
                            <span class="flex flex-row items-center">
                                {{ $item->email }}
                                <x-verify-badge :is-verify="$item->email_verified_at" />
                            </span>
                        </td>
                        <td>{{ $item->dob?->format('d M Y') ?? '--'}}</td>
                        <td>{{ $item->gender->name ?? '--'}}</td>
                        <td>{{ $item->created_at->format('d M Y,h:m a') ?? '--'}}</td>
                        <td>
                            <div id="status-{{ $item->id }}">
                                <x-badge :status="$item->is_active" :value="['unlock', 'lock']" />
                            </div>
                        </td>
                        @can('activate_user')
                            <td>
                                <x-form.input-switch-with-ajax :id="$item->id" :url="route('admin.common.switch-active', [
                                    'modelName' => 'User',
                                    'modelId' => $item->id,
                                    'colName' => 'is_active',
                                ])" :checked="$item->is_active"
                                    :permission="'user'" />
                            </td>
                        @endcan
                        <x-table-action :id="$item->id" route-name="admin.users" :permission="'user'" />
                    </tr>
                @endforeach
            </x-slot>
        </x-table-list>
    </div>
@endsection
