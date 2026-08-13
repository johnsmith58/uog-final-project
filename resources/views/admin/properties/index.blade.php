@extends('layouts.master')
@section('title', __('default.property'))
@section('breadcrumb', 'Property')
@section('breadcrumb-info', 'Property List')
@section('content')
    <div class="container">
        <x-property-management-tabs active="properties" />
        <div class="row">
            <div class="col-md-12">
                <x-table-list 
                    :list="$lists"
                    :list-headers="$tbHeaders"
                    route-name="admin.properties"
                    :title="__('default.property_list')"
                    :model-name="'Property'"
                    :permission="'property'"
                    :is-disable-bulk-actions="!auth()->user()->can('delete_property')"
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
                                    <a href="{{ route('admin.properties.show', $item->id) }}" class="underline">{{ $item->code }}</a>
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->address }}</td>
                                <td>{{ $item->created_at->format('d M Y,h:m a') }}</td>
                                {{-- <td>
                                    <div id="status-{{ $item->id }}">
                                        <x-badge :status="$item->is_active" :value="[__('default.active'), __('default.inactive')]" />
                                    </div>
                                </td> --}}
                                {{-- @can('activate_property')
                                    <td>
                                        <x-form.input-switch-with-ajax 
                                            :id="$item->id"
                                            :url="route('admin.common.switch-active', [
                                                'modelName' => 'Property',
                                                'modelId' => $item->id,
                                                'colName' => 'is_active',
                                            ])"
                                            :checked="$item->is_active"
                                            :permission="'property'"
                                        />
                                    </td>
                                @endcan --}}

                                <x-table-action :id="$item->id" route-name="admin.properties" :permission="'property'" />
                            </tr>
                        @endforeach
                    </x-slot>
                </x-table-list>
            </div>
        </div>
    </div>
@endsection
