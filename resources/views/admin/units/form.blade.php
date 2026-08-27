<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.unit') . ' ' . __('default.information') }}
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                        
                    <div class="col-6 mb-5">
                        <label class="form-label required" for="unit-property">{{ __('default.property') }}</label>
                        <select name="property_id" id="unit-property" class="form-select form-select-solid" required>
                            <option value="">{{ __('notifications.select_property') }}</option>
                            @foreach ($properties as $property)
                                <option value="{{ $property['id'] }}" @selected(old('property_id', isset($data) ? $data->property_id : null) === $property['id'])>{{ $property['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 mb-5">
                        <label class="form-label required" for="unit-building">{{ __('default.building') }}</label>
                        <select name="building_id" id="unit-building" class="form-select form-select-solid" required disabled>
                            <option value="">{{ __('room_owners.select_building') }}</option>
                            @foreach ($buildings as $building)
                                <option value="{{ $building['id'] }}" data-property-id="{{ $building['property_id'] }}" @selected(old('building_id', isset($data) ? $data->building_id : null) === $building['id'])>
                                    {{ $building['name'] }} ({{ $building['code'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.unit_type')" inputName="unit_type" className="col-6"
                        :options="$unitTypes" :input-value="isset($data) ? $data->unit_type->value : null" />

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.unit_status')" inputName="unit_status" className="col-6"
                        :options="$unitStatus" :input-value="isset($data) ? $data->unit_status->value : null" />

                    <x-form.input-text :input-title="__('default.code')" inputName="code" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->code : null" />

                    <x-form.input-text :input-title="__('default.floor')" inputName="floor" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->floor : null" />

                    <x-form.input-text :input-title="__('default.area')" inputName="area" className="col-6"
                        inputType="number" :input-value="isset($data) ? $data->area : null" />
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const property = document.getElementById('unit-property');
    const building = document.getElementById('unit-building');
    const refreshBuildings = () => {
        Array.from(building.options).slice(1).forEach(option => {
            option.hidden = !property.value || option.dataset.propertyId !== property.value;
        });
        if (building.selectedOptions[0]?.hidden) building.value = '';
        building.disabled = !property.value;
    };
    property.addEventListener('change', refreshBuildings);
    refreshBuildings();
});
</script>
@endpush
