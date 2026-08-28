<div class="d-flex align-items-center flex-nowrap gap-3 ms-3">
    <select name="property_id" class="form-select form-select-solid" data-control="select2"
        data-placeholder="{{ __('notifications.all_properties') }}" data-allow-clear="true" data-width="200px"
        onchange="this.form.submit()">
        <option value=""></option>
        @foreach ($properties as $property)
            <option value="{{ $property->id }}" @selected(request('property_id') === $property->id)>{{ $property->name }}</option>
        @endforeach
    </select>

    <select name="building_id" class="form-select form-select-solid" data-control="select2"
        data-placeholder="All Buildings" data-allow-clear="true" data-width="200px" onchange="this.form.submit()">
        <option value=""></option>
        @foreach ($buildings as $building)
            <option value="{{ $building->id }}" @selected(request('building_id') === $building->id)>
                {{ $building->name }}{{ request()->filled('property_id') ? '' : ' — '.($building->property?->name ?? '') }}
            </option>
        @endforeach
    </select>

    <select name="unit_type" class="form-select form-select-solid" data-control="select2"
        data-placeholder="All Unit Types" data-allow-clear="true" data-width="180px" onchange="this.form.submit()">
        <option value=""></option>
        @foreach ($unitTypes as $unitType)
            <option value="{{ $unitType->value }}" @selected(request('unit_type') === $unitType->value)>{{ $unitType->label() }}</option>
        @endforeach
    </select>

    <select name="unit_status" class="form-select form-select-solid" data-control="select2"
        data-placeholder="All Unit Statuses" data-allow-clear="true" data-width="190px" onchange="this.form.submit()">
        <option value=""></option>
        @foreach ($unitStatuses as $unitStatus)
            <option value="{{ $unitStatus->value }}" @selected(request('unit_status') === $unitStatus->value)>{{ $unitStatus->label() }}</option>
        @endforeach
    </select>

    @if (request()->filled('property_id') || request()->filled('building_id') || request()->filled('unit_type') || request()->filled('unit_status'))
        <a href="{{ url()->current() }}" class="btn btn-sm btn-light flex-shrink-0">{{ __('default.clear_filters') }}</a>
    @endif
</div>
