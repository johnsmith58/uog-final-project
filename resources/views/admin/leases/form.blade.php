<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('default.lease_information') }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-5">
                        <label class="form-label required" for="lease-property">{{ __('default.property') }}</label>
                        <select name="property_id" id="lease-property" class="form-select form-select-solid" required>
                            <option value="">{{ __('room_owners.select_property') }}</option>
                            @foreach ($properties as $property)
                                <option value="{{ $property['id'] }}" @selected(old('property_id', isset($data) ? $data->unit?->property_id : null) === $property['id'])>
                                    {{ $property['name'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')<div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-6 mb-5">
                        <label class="form-label required" for="lease-building">{{ __('default.building') }}</label>
                        <select name="building_id" id="lease-building" class="form-select form-select-solid" required disabled>
                            <option value="">{{ __('room_owners.select_building') }}</option>
                            @foreach ($buildings as $building)
                                <option value="{{ $building['id'] }}" data-property-id="{{ $building['property_id'] }}"
                                    @selected(old('building_id', isset($data) ? $data->unit?->building_id : null) === $building['id'])>
                                    {{ $building['name'] }} ({{ $building['code'] }})
                                </option>
                            @endforeach
                        </select>
                        @error('building_id')<div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label required" for="lease-unit">{{ __('default.unit') }}</label>
                        <select name="unit_id" id="lease-unit" class="form-select form-select-solid" required disabled>
                            <option value="">{{ __('room_owners.select_unit') }}</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit['id'] }}" data-property-id="{{ $unit['property_id'] }}"
                                    data-building-id="{{ $unit['building_id'] }}"
                                    @selected(old('unit_id', isset($data) ? $data->unit_id : null) === $unit['id'])>
                                    {{ $unit['code'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('unit_id')<div class="text-danger fs-7 mt-2">{{ $message }}</div>@enderror
                    </div>

                    <x-form.input-select :is-plain-text="false" :input-title="__('default.tenant')" inputName="user_id"
                        className="col-6" optionKey="name" :options="$tenants" :input-value="isset($data) ? $data->user_id : null" />

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.lease_status')" inputName="lease_status"
                        className="col-6" :options="$leaseStatuses" :input-value="isset($data) ? $data->lease_status->value : null" />

                    <x-form.input-date :input-title="__('default.start_date')" inputName="start_date" className="col-6"
                        :input-value="isset($data) ? $data->start_date : null" :allow-future="true" :max-next-year="10" />

                    <x-form.input-date :input-title="__('default.end_date')" inputName="end_date" className="col-6"
                        :input-value="isset($data) ? $data->end_date : null" :allow-future="true" :max-next-year="10" />

                    <x-form.input-text :input-title="__('default.monthly_rent_fee')" inputName="montly_rent_fee"
                        className="col-6" inputType="number" :input-value="isset($data) ? $data->montly_rent_fee : null" />

                    <x-form.input-text :input-title="__('default.security_deposit_fee')" inputName="security_deposit_fee"
                        className="col-6" inputType="number" :input-value="isset($data) ? $data->security_deposit_fee : null" />

                    <x-form.input-textarea :input-title="__('default.remark')" inputName="remark" className="col-12"
                        :input-value="isset($data) ? $data->remark : null" :is-required="false" />
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const property = document.getElementById('lease-property');
    const building = document.getElementById('lease-building');
    const unit = document.getElementById('lease-unit');

    const filterOptions = (select, attribute, value) => {
        Array.from(select.options).slice(1).forEach(option => {
            option.hidden = !value || option.dataset[attribute] !== value;
        });
    };

    const refreshUnits = () => {
        filterOptions(unit, 'buildingId', building.value);
        if (unit.selectedOptions[0]?.hidden) unit.value = '';
        unit.disabled = !building.value;
    };

    const refreshBuildings = () => {
        filterOptions(building, 'propertyId', property.value);
        if (building.selectedOptions[0]?.hidden) building.value = '';
        building.disabled = !property.value;
        refreshUnits();
    };

    property.addEventListener('change', refreshBuildings);
    building.addEventListener('change', refreshUnits);
    refreshBuildings();
});
</script>
@endpush
