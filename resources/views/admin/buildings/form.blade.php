<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.building') . ' ' . __('default.information') }}
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <x-form.input-select :is-plain-text="false" :input-title="__('default.property')" inputName="property_id" className="col-12"
                        :options="$properties" :input-value="isset($data) ? $data->property_id : null" />

                    <x-form.input-text :input-title="__('default.code')" inputName="code" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->code : null" />

                    <x-form.input-text :input-title="__('default.name')" inputName="name" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->name : null" />

                    <x-form.input-text :input-title="__('default.total_floor')" inputName="total_floor" className="col-6"
                        inputType="number" :input-value="isset($data) ? $data->total_floor : null" />

                    <x-form.input-text :input-title="__('default.units_per_floor')" inputName="units_per_floor" className="col-6"
                        inputType="number" :input-value="isset($data) ? $data->units_per_floor : null" />
                </div>
            </div>
        </div>
    </div>
</div>
