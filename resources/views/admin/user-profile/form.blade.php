<div class="row">
    <div class="col-lg-9">
        <div class="card mb-5">
            <div class="card-header"><h3 class="card-title">{{ __('default.basic_information') }}</h3></div>
            <div class="card-body"><div class="row">
                <x-form.input-text :input-title="__('default.name')" inputName="name" className="col-md-6" inputType="text" :input-value="$data->name" />
                <x-form.input-text :input-title="__('default.email')" :input-active="false" inputName="email" className="col-md-6" inputType="email" :input-value="$data->email" />
                <x-form.input-date :input-title="__('default.date_of_birth')" inputName="dob" className="col-md-6" inputType="text" :input-value="$data->dob" :minYear="1899" :is-required="false" />
                <x-form.input-select :is-plain-text="true" :input-title="__('default.gender')" inputName="gender" className="col-md-6" :options="$genders" :input-value="$data->gender?->value" />
                <x-form.input-text :input-title="__('default.nationality')" inputName="nationality" className="col-md-6" inputType="text" :input-value="$data->nationality" :is-required="false" />
                <x-form.input-text :input-title="__('default.identity_card_number')" inputName="identification_number" className="col-md-6" inputType="text" :input-value="$data->identification_number" :is-required="false" />
            </div></div>
        </div>

        <div class="card mb-5">
            <div class="card-header"><h3 class="card-title">{{ __('default.contact_information') }}</h3></div>
            <div class="card-body"><div class="row">
                <x-form.input-text :input-title="__('default.phone_number')" inputName="phone_number" className="col-md-6" inputType="text" :input-value="$data->phone_number" :is-required="false" />
                <x-form.input-text :input-title="__('default.emergency_contact_name')" inputName="emergency_contact_name" className="col-md-6" inputType="text" :input-value="$data->emergency_contact_name" :is-required="false" />
                <x-form.input-text :input-title="__('default.emergency_contact_phone')" inputName="emergency_contact_phone" className="col-md-6" inputType="text" :input-value="$data->emergency_contact_phone" :is-required="false" />
                <x-form.input-text :input-title="__('default.residential_address')" inputName="residential_address" className="col-md-12" inputType="text" :input-value="$data->residential_address" :is-required="false" />
            </div></div>
        </div>

        <div class="card mb-5">
            <div class="card-header"><h3 class="card-title">Change Password</h3></div>
            <div class="card-body">
                <div class="alert alert-light-info">Leave these fields blank to keep your current password.</div>
                <div class="row">
                    <x-form.input-text input-title="Current Password" inputName="oldpassword" className="col-md-12" inputType="password" :is-required="false" />
                    <x-form.input-text input-title="New Password" inputName="newpassword" className="col-md-6" inputType="password" :is-required="false" />
                    <x-form.input-text input-title="Confirm New Password" inputName="newpassword_confirmation" className="col-md-6" inputType="password" :is-required="false" />
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="card mb-5">
            <div class="card-header"><h3 class="card-title">{{ __('ui.profile_photo') }}</h3></div>
            <div class="card-body">
                <x-form.image-profile :input-title="__('default.profile_image')" inputName="profile_img_src" className="col-12" inputType="text" :input-value="$data->profile_img_src" :is-landscape="true" />
                <div class="text-muted fs-7 mt-4">Accepted formats: JPG, PNG or GIF. Maximum size: 2 MB.</div>
            </div>
        </div>
    </div>
</div>
