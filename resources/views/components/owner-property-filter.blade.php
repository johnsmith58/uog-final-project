@if ($ownerProperties->count() > 1)
    <form method="GET" action="{{ url()->current() }}" class="d-flex justify-content-end mb-6">
        <div class="min-w-250px flex items-center">
            <label for="owner-property-filter" class="form-label text-muted mr-3 mb-0">{{ __('default.property') }}</label>
            <select data-control="select2" id="owner-property-filter" name="property_id" class="form-select form-select-solid" onchange="this.form.submit()">
                <option value="">{{ __('notifications.all_properties') }}</option>
                @foreach ($ownerProperties as $property)
                    <option value="{{ $property->id }}" @selected($selectedPropertyId === $property->id)>{{ $property->name }}</option>
                @endforeach
            </select>
        </div>
    </form>
@endif
