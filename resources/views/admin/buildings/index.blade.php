@extends('layouts.master')
@section('title', __('default.building'))
@section('breadcrumb', 'Building')
@section('breadcrumb-info', 'Building List')
@section('content')
    <div class="container">
        <x-property-management-tabs active="buildings" />
        <div class="row">
            <div class="col-md-12">
                <x-table-list 
                    :list="$lists"
                    :list-headers="$tbHeaders"
                    route-name="admin.buildings"
                    :title="__('default.building_list')"
                    :model-name="'Building'"
                    :permission="'admin'"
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
                                    <a href="{{ route('admin.buildings.show', $item->id) }}" class="underline">{{ $item->code }}</a>
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->property?->name }}</td>
                                <td>{{ $item->total_floor }}</td>
                                <td>{{ $item->units_per_floor }}</td>
                                <td>{{ $item->created_at->format('d M Y,h:m a') }}</td>

                                <x-table-action :id="$item->id" route-name="admin.buildings" :permission="'admin'" />
                            </tr>
                        @endforeach
                    </x-slot>
                </x-table-list>
            </div>
        </div>
    </div>
@endsection
