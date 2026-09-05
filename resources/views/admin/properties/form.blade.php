<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.property') . ' ' . __('default.information') }}
                </h3>
            </div>
            <div class="card-body">
                <div class="row">

                    <x-form.input-text :input-title="__('default.code')" inputName="code" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->code : null" />

                    <x-form.input-text :input-title="__('default.name')" inputName="name" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->name : null" />

                    <x-form.input-text :input-title="__('default.address')" inputName="address" className="col-12"
                        inputType="text" :input-value="isset($data) ? $data->address : null" />

                    <x-form.input-text :input-title="__('default.hotline')" inputName="hotline" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->hotline : null" :is-required="false" />

                    <x-form.input-text :input-title="__('default.email')" inputName="email" className="col-6"
                        inputType="email" :input-value="isset($data) ? $data->email : null" :is-required="false" />

                    <x-form.input-text :input-title="__('default.office')" inputName="office" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->office : null" :is-required="false" />

                    <x-form.input-text :input-title="__('default.hours')" inputName="hours" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->hours : null" :is-required="false" />

                    <x-form.input-switch :input-title="__('default.status')" inputName="is_active"
                        className="col-12" inputType="is_active" :is-checked="isset($data) ? $data->is_active : null" />

                </div>
            </div>
        </div>
    </div>
</div>
