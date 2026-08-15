<div class="ms-3 min-w-200px">
    <select name="property_id" class="form-select form-select-solid" data-control="select2"
        data-placeholder="{{ __('notifications.all_properties') }}" data-allow-clear="true" data-width="220px"
        aria-label="{{ __('ui.filter_by_property') }}" onchange="this.form.submit()">
        <option value=""></option>
        @foreach ($properties as $property)
            <option value="{{ $property->id }}" @selected(request('property_id') === $property->id)>
                {{ $property->name }}
            </option>
        @endforeach
    </select>
</div>
@if (request()->filled('property_id'))
    <a href="{{ url()->current() }}" class="btn btn-sm btn-light ms-3">{{ __('default.clear_filters') }}</a>
@endif
