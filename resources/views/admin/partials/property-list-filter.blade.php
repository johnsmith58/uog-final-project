<select name="property_id" class="form-select form-select-solid ms-3 min-w-200px" onchange="this.form.submit()">
    <option value="">All properties</option>
    @foreach ($properties as $property)
        <option value="{{ $property->id }}" @selected(request('property_id') === $property->id)>{{ $property->name }}</option>
    @endforeach
</select>
@if (request()->filled('property_id'))
    <a href="{{ url()->current() }}" class="btn btn-sm btn-light ms-3">{{ __('default.clear_filters') }}</a>
@endif
