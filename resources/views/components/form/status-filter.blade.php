<div class="{{ $className }}">
    <div class="w-full">
        <div class="d-flex justify-content-center w-full">
            <select name="{{ $filterName }}" class="form-select form-select-solid w-full" data-control="select2" data-placeholder="Select an option"
            data-hide-search="true">
                <option value = 'null'  selected>All Status</option>
                @foreach($statuses as $status => $label)
                    <option value="{{ $status }}" {{ $selectedStatus == $status && $selectedStatus !== null ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>
