@props([
    'title',
    'subtitle',
    'icon',
    'route',
    'startDate',
    'endDate',
    'reportProperties',
    'selectedPropertyId' => null,
])

<div class="report-toolbar mb-7">
    <div class="report-toolbar-title">
        <span class="report-toolbar-icon"><i class="bi {{ $icon }}"></i></span>
        <div>
            <h2>{{ $title }}</h2>
            <p>{{ $subtitle }}</p>
        </div>
    </div>

    <form method="GET" action="{{ $route }}" class="report-toolbar-filter">
        <div class="report-filter-property">
            <x-form.input-select
                :is-plain-text="false"
                :input-title="''"
                inputName="property_id"
                className="w-100"
                optionKey="name"
                :options="$reportProperties->toArray()"
                :input-value="$selectedPropertyId"
                :is-required="false"
            />
        </div>

        <x-form.input-date
            :input-title="''"
            inputName="start_date"
            className="report-filter-date-wrapper"
            inputType="text"
            :input-value="$startDate"
            format="YYYY-MM-DD"
        />
        <x-form.input-date
            :input-title="''"
            inputName="end_date"
            className="report-filter-date-wrapper"
            inputType="text"
            :input-value="$endDate"
            format="YYYY-MM-DD"
        />

        <button type="submit" class="btn btn-primary report-filter-button">
            <i class="bi bi-arrow-clockwise"></i><span>{{ __('default.refresh') }}</span>
        </button>
    </form>
</div>
