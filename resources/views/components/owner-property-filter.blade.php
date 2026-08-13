@if ($ownerProperties->count() > 1)
    <form method="GET" action="{{ url()->current() }}" class="d-flex justify-content-end mb-6">
        <div class="min-w-250px">
            <label for="owner-property-filter" class="form-label text-muted fs-7">Property</label>
            <select id="owner-property-filter" name="property_id" class="form-select form-select-solid" onchange="this.form.submit()">
                <option value="">All properties</option>
                @foreach ($ownerProperties as $property)
                    <option value="{{ $property->id }}" @selected($selectedPropertyId === $property->id)>{{ $property->name }}</option>
                @endforeach
            </select>
        </div>
    </form>
@endif
