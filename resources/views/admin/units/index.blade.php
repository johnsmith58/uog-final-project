@extends('layouts.master')
@section('title', __('default.unit'))
@section('breadcrumb', 'Unit')
@section('breadcrumb-info', 'Unit List')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <x-table-list 
                    :list="$lists"
                    :list-headers="$tbHeaders"
                    route-name="admin.units"
                    :title="__('default.unit_list')"
                    :model-name="'Unit'"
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
                                    <a href="{{ route('admin.units.show', $item->id) }}" class="underline">{{ $item->code }}</a>
                                </td>

                                <td>{{ $item->property?->name }}</td>
                                <td>{{ $item->building?->name }}</td>
                                <td>{{ $item->floor }}</td>
                                <td>{{ $item->unit_type->label() }}</td>
                                <td>{{ $item->area }}</td>
                                <td>{{ $item->unit_status->label() }}</td>
                                <td>{{ $item->created_at->format('d M Y,h:m a') }}</td>

                                <x-table-action :id="$item->id" route-name="admin.units" :permission="'admin'" />
                            </tr>
                        @endforeach
                    </x-slot>
                </x-table-list>
            </div>
        </div>
    </div>
@endsection
