<div class="row">
    <div class="col-md-9">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.basic_information') }}
                </h3>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <x-form.input-text :input-title="__('default.name')" inputName="name" className="col-6" inputType="text"
                        :input-value="isset($data) ? $data->name : null" />

                    <x-form.input-date :input-title="__('default.date_of_birth')" inputName="dob" className="col-6" inputType="text"
                        :input-value="isset($data) ? $data->dob : null" :minYear="1899" />

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.gender')" inputName="gender" className="col-6"
                        :options="$genders" :input-value="isset($data) ? $data->gender?->value : null" />
                    
                    <x-form.input-text :input-title="__('default.nationality')" inputName="nationality" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->nationality : null" />
                    
                    <x-form.input-text :input-title="__('default.identity_card_number')" inputName="identification_number" className="col-6"
                        inputType="text" :input-value="isset($data) ? $data->identification_number : null" />

                    <x-form.input-select :is-plain-text="false" :input-title="__('default.property')" inputName="assigned_property_id" className="col-12"
                        optionKey="name" :options="$properties" :input-value="isset($data) ? $data->assigned_property_id : null" />

                </div>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.contact_information') }}
                </h3>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <x-form.input-text :input-title="__('default.phone_number')" inputName="phone_number" className="col-6" inputType="number"
                        :input-value="isset($data) ? $data->phone_number : null" :is-required="false" />
                    <x-form.input-text :input-title="__('default.email')" inputName="email" className="col-6" inputType="text"
                        :input-value="isset($data) ? $data->email : null" :is-required="false" />

                    <x-form.input-text :input-title="__('default.emergency_contact_name')" inputName="emergency_contact_name" className="col-6" inputType="text"
                        :input-value="isset($data) ? $data->emergency_contact_name : null" :is-required="false" />
                    <x-form.input-text :input-title="__('default.emergency_contact_phone')" inputName="emergency_contact_phone" className="col-6" inputType="text"
                        :input-value="isset($data) ? $data->emergency_contact_phone : null" :is-required="false" />

                    <x-form.input-text :input-title="__('default.residential_address')" inputName="residential_address" className="col-12" inputType="text"
                        :input-value="isset($data) ? $data->residential_address : null" :is-required="false" />

                </div>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.system_account') }}
                </h3>
            </div>
            
            <div class="card-body">
                <div class="row">

                    <x-form.input-text :input-title="__('default.username')" inputName="username" className="col-12" inputType="text"
                        :input-value="isset($data) ? $data->username : null" />

                    <div class="row">
                        @if(isset($data))
                            <x-form.input-text :input-title="__('default.password')" inputName="password" className="col-6"
                                inputType="password" :is-required="false"/>
                            <x-form.input-text :input-title="__('default.confirm_password')" inputName="password_confirmation" className="col-6"
                                inputType="password" :is-required="false"/>
                        @else
                            <x-form.input-text :input-title="__('default.password')" inputName="password" className="col-6"
                                inputType="password" />
                            <x-form.input-text :input-title="__('default.confirm_password')" inputName="password_confirmation" className="col-6"
                                inputType="password" />
                        @endif
                    </div>

                    <x-form.input-switch :input-title="__('default.account_status')" inputName="is_active" className="col-12"
                        inputType="is_active" :is-checked="isset($data) ? $data->is_active : null" />

                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card mb-5">
            <div class="card-header"><h3 class="card-title">{{ __('ui.profile_photo') }}</h3></div>
            <div class="card-body">
                <x-form.image-profile :input-title="__('default.profile_image')" inputName="profile_img_src" className="col-12" inputType="text" :input-value="isset($data) ? $data->profile_img_src : null" :is-landscape="true" />
                <div class="text-muted fs-7 mt-4">Accepted formats: JPG, PNG or GIF. Maximum size: 2 MB.</div>
            </div>
        </div>
    </div>
</div>
