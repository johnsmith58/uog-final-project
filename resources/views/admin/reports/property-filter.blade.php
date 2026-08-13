<select name="property_id" class="form-select form-select-solid min-w-200px">
    <option value="">All accessible properties</option>
    @foreach($reportProperties as $property)
        <option value="{{ $property->id }}" @selected($selectedPropertyId === $property->id)>{{ $property->name }}</option>
    @endforeach
</select>
