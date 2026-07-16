<div class="d-flex justify-content-end me-2 items-center ml-4" data-kt-customer-table-toolbar="base">
    <span>{{ __('default.display') }}</span>
    <div class="w-180px d-flex align-items-center mx-3">
        <select name="per_page" class="form-select form-select-sm " aria-label="select" id="per_page">
            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
        </select>
    </div>
    <span>{{ __('default.items') }}</span>
</div>
