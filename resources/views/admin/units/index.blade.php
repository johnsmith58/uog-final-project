@extends('layouts.master')
@section('title', __('default.unit'))
@section('breadcrumb', 'Unit')
@section('breadcrumb-info', 'Unit List')
@section('content')
    <div class="container">
        <x-property-management-tabs active="units" />
        <div class="row">
            <div class="col-md-12">
                <x-table-list 
                    :list="$lists"
                    :list-headers="$tbHeaders"
                    route-name="admin.units"
                    :title="__('default.unit_list')"
                    :model-name="'Unit'"
                    :permission="'unit'"
                    :is-disable-bulk-actions="!auth()->user()->can('delete_unit')"
                    :disable-export-excel="true"
                    :disable-import-excel="true"
                >
                    <x-slot name="customFilters">@include('admin.units.partials.list-filters')</x-slot>
                    @can('create_unit')
                    <x-slot name="customButton">
                        <x-form.submit-modal btnTxt="{{ __('room_owners.title') }}" title="{{ __('room_owners.title') }}"
                            :form-url="route('admin.units.owners.store')">
                            <div class="row">
                                <x-form.input-select :is-plain-text="false" :input-title="__('default.unit')"
                                    inputName="unit_id" className="col-6" optionKey="code" :options="$units"
                                    :input-value="null" />

                                <x-form.input-select :is-plain-text="false" :input-title="__('default.property_owner')"
                                    inputName="user_id" className="col-6" optionKey="name" :options="$propertyOwners"
                                    :input-value="null" />
                            </div>

                            <x-form.input-date :input-title="__('default.ownership_start_date')" inputName="ownership_date"
                                className="col-12" inputType="text" :input-value="null" />

                            <x-form.input-file :input-title="__('default.ownership_document')" input-name="ownership_document"
                                class-name="col-12" accept=".pdf,.jpg,.jpeg,.png" />

                            <x-form.input-textarea :input-title="__('default.remark')" inputName="remark"
                                className="col-12" inputType="text" :input-value="null" />
                        </x-submit-modal>
                    </x-slot>
                    @endcan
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
                                <td>
                                    @php
                                        switch ($item->unit_status->value) {
                                            case App\Enums\UnitStatusEnum::Occupied->value:
                                                $bg = "custom-occupied-card";
                                                break;
                                            case App\Enums\UnitStatusEnum::Maintenance->value:
                                                $bg = "custom-maintenance-card";
                                                break;
                                            default:
                                                $bg = "custom-available-card";
                                        }
                                    @endphp
                                    <span class="custom-card {{ $bg }}">{{ $item->unit_status->label() }}</span>
                                </td>
                                <td>
                                    @if ($landlord = $item->unitOwners->first()?->propertyOwner)
                                        <a href="{{ route('admin.property-owners.show', $landlord) }}" class="underline">{{ $landlord->name }}</a>
                                    @else
                                        --
                                    @endif
                                </td>
                                <td>{{ $item->created_at->format('d M Y,h:m a') }}</td>
                                <x-table-action :id="$item->id" route-name="admin.units" :permission="'unit'" />
                            </tr>
                        @endforeach
                    </x-slot>
                </x-table-list>
            </div>
        </div>
    </div>
@endsection
