<x-form.input-select
    :is-plain-text="false"
    :input-title="''"
    inputName="property_id"
    className="w-100"
    optionKey="name"
    :options="$reportProperties->toArray()"
    :input-value="isset($selectedPropertyId) ? $selectedPropertyId : null"
    :is-required="false"
/>
