<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.unit') . ' ' . __('default.information') }}
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <x-form.input-select :is-plain-text="false" :input-title="__('default.property')" inputName="property_id" className="col-6"
                        :options="$properties" :input-value="isset($data) ? $data->property_id : null" />

                    <x-form.input-select :is-plain-text="false" :input-title="__('default.building')" inputName="building_id" className="col-6"
                        :options="$buildings" :input-value="isset($data) ? $data->building_id : null" />

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.unit_type')" inputName="unit_type" className="col-6"
                        :options="$unitTypes" :input-value="isset($data) ? $data->unit_type->value : null" />

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.unit_status')" inputName="unit_status" className="col-6"
                        :options="$unitStatus" :input-value="isset($data) ? $data->unit_status->value : null" />

                    <x-form.input-text :input-title="__('default.code')" inputName="code" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->code : null" />

                    <x-form.input-text :input-title="__('default.floor')" inputName="floor" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->floor : null" />

                    <x-form.input-text :input-title="__('default.area')" inputName="area" className="col-6"
                        inputType="number" :input-value="isset($data) ? $data->area : null" />
                </div>
            </div>
        </div>
    </div>
</div>
