<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    Personal Information
                </h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <x-form.input-text :input-title="'User Name'" inputName="name" className="col-6" inputType="text"
                        :input-value="isset($user) ? $user->name : null" />
                    <x-form.input-text :input-title="'Phone Number'" inputName="phone_number" className="col-6" inputType="text"
                        :input-value="isset($user) ? $user->phone_number : null" />
                </div>
                <div class="row">
                    <x-form.input-text :input-title="'Email Address'" inputName="email" className="col-6" inputType="email"
                        :input-value="isset($user) ? $user->email : null" />

                    <x-form.input-date :input-title="'Birthday'" inputName="dob" className="col-6" min-year="1901"
                        :input-value="isset($user) ? $user->dob : null" />
                </div>
                <div class="row">
                    <x-form.input-select :is-plain-text="true" :input-title="'Gender'" inputName="gender" className="col-6"
                        :options="$genders" :input-value="isset($user) ? $user->gender->value : null" />

                    <x-form.input-text :input-title="'Identification Number'" inputName="identification_number" className="col-6"
                        inputType="text" :input-value="isset($user) ? $user->identification_number : null" />
                </div>
                @if ($formMode == 'create')
                    <div class="row">
                        <x-form.input-text :input-title="'Password'" inputName="password" className="col-6"
                            inputType="text" />
                        <x-form.input-text :input-title="'Confirm Password'" inputName="password_confirmation" className="col-6"
                            inputType="text" />
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-4">
        <x-form.input-media-library :input-title="'Profile Image'" inputName="profile_img_src" :input-value="isset($user) ? $user->profile_img_src : null" />
    </div>
</div>
