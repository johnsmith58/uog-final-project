<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('default.lease_information') }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <x-form.input-select :is-plain-text="false" :input-title="__('default.property')" inputName="property_id"
                        className="col-6" optionKey="name" :options="$properties" :input-value="isset($data) ? $data->unit?->property_id : null" />

                    <x-form.input-select :is-plain-text="false" :input-title="__('default.tenant')" inputName="user_id"
                        className="col-6" optionKey="name" :options="$tenants" :input-value="isset($data) ? $data->user_id : null" />

                    <x-form.input-select :is-plain-text="false" :input-title="__('default.unit')" inputName="unit_id"
                        className="col-6" optionKey="code" :options="$units" :input-value="isset($data) ? $data->unit_id : null" />

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.lease_status')" inputName="lease_status"
                        className="col-6" :options="$leaseStatuses" :input-value="isset($data) ? $data->lease_status->value : null" />

                    <x-form.input-date :input-title="__('default.start_date')" inputName="start_date" className="col-6"
                        :input-value="isset($data) ? $data->start_date : null" :allow-future="true" :max-next-year="10" />

                    <x-form.input-date :input-title="__('default.end_date')" inputName="end_date" className="col-6"
                        :input-value="isset($data) ? $data->end_date : null" :allow-future="true" :max-next-year="10" />

                    <x-form.input-text :input-title="__('default.monthly_rent_fee')" inputName="montly_rent_fee"
                        className="col-6" inputType="number" :input-value="isset($data) ? $data->montly_rent_fee : null" />

                    <x-form.input-text :input-title="__('default.security_deposit_fee')" inputName="security_deposit_fee"
                        className="col-6" inputType="number" :input-value="isset($data) ? $data->security_deposit_fee : null" />

                    <x-form.input-textarea :input-title="__('default.remark')" inputName="remark" className="col-12"
                        :input-value="isset($data) ? $data->remark : null" :is-required="false" />
                </div>
            </div>
        </div>
    </div>
</div>
