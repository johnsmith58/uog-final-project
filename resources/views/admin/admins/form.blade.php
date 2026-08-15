<div class="row g-5 staff-form-layout" style="margin-top: unset !important;">
    <div class="col-12 col-xl-9">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.basic_information') }}
                </h3>
            </div>
            
            <div class="card-body">
                <div class="row">
                    {{-- <x-form.input-text :input-title="'Staff ID'" inputName="staff_id" className="col-6" inputType="text"
                        :input-value="isset($data) ? $data->staff_id : null" /> --}}

                    <x-form.input-text :input-title="__('default.name')" inputName="name" className="col-12 col-md-6" inputType="text"
                        :input-value="isset($data) ? $data->name : null" />

                    <x-form.input-date :input-title="__('default.date_of_birth')" inputName="dob" className="col-12 col-md-6" inputType="text"
                        :input-value="isset($data) ? $data->dob : null" :minYear="1899" />

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.gender')" inputName="gender" className="col-12 col-md-6"
                        :options="$genders" :input-value="isset($data) ? $data->gender?->value : null" />
                    
                    <x-form.input-text :input-title="__('default.nationality')" inputName="nationality" className="col-12 col-md-6"
                        inputType="text" :input-value="isset($data) ? $data->nationality : null" />
                    
                    <x-form.input-text :input-title="__('default.identity_card_number')" inputName="identification_number" className="col-12 col-md-6"
                        inputType="text" :input-value="isset($data) ? $data->identification_number : null" />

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
                    <x-form.input-text :input-title="__('default.phone_number')" inputName="phone_number" className="col-12 col-md-6" inputType="text"
                        :input-value="isset($data) ? $data->phone_number : null" :is-required="false" />
                    <x-form.input-text :input-title="__('default.email')" inputName="email" className="col-12 col-md-6" inputType="email"
                        :input-value="isset($data) ? $data->email : null" :is-required="false" />

                    <x-form.input-text :input-title="__('default.emergency_contact_name')" inputName="emergency_contact_name" className="col-12 col-md-6" inputType="text"
                        :input-value="isset($data) ? $data->emergency_contact_name : null" :is-required="false" />
                    <x-form.input-text :input-title="__('default.emergency_contact_phone')" inputName="emergency_contact_phone" className="col-12 col-md-6" inputType="text"
                        :input-value="isset($data) ? $data->emergency_contact_phone : null" :is-required="false" />

                    <x-form.input-text :input-title="__('default.residential_address')" inputName="residential_address" className="col-12" inputType="text"
                        :input-value="isset($data) ? $data->residential_address : null" :is-required="false" />

                </div>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.employment_information') }}
                </h3>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <x-form.input-select :is-plain-text="false" :input-title="__('default.position')" inputName="position_id" className="col-12 col-md-6"
                        :options="$positions" :input-value="isset($data) ? $data->position_id : null" />
                    <x-form.input-select :is-plain-text="false" :input-title="__('default.department')" inputName="department_id" className="col-12 col-md-6"
                        :options="$departments" :input-value="isset($data) ? $data->department_id : null" />

                    <x-form.input-select :is-plain-text="true" :input-title="__('default.employment_type')" inputName="employment_type" className="col-12 col-md-6"
                        :options="$employeeTypes" :input-value="isset($data) ? $data->employment_type?->value : null" />
                    <x-form.input-select :is-plain-text="true" :input-title="__('default.employment_status')" inputName="employment_status" className="col-12 col-md-6"
                        :options="$employeeStatus" :input-value="isset($data) ? $data->employment_status?->value : null" />

                    <x-form.input-date :input-title="__('default.joined_date')" inputName="joined_date" className="col-12 col-md-6" inputType="text"
                        :input-value="isset($data) ? $data->joined_date : null" />
                    <x-form.input-date :input-title="__('default.end_date')" inputName="end_date" className="col-12 col-md-6" inputType="text"
                        :input-value="isset($data) ? $data->end_date : null" :is-required="false" />

                </div>
            </div>
        </div>
        <div class="card mb-3" id="system-account-card">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('default.system_account') }}
                </h3>
            </div>
            
            <div class="card-body">
                <div class="alert alert-light-info py-3 mb-5">{{ __('ui.staff_login_role_notice') }}</div>
                <div class="row">

                    <x-form.input-text :input-title="__('default.username')" inputName="username" className="col-12" inputType="text"
                        :input-value="isset($data) ? $data->username : null" />

                    <div class="row g-0">
                        @if(isset($data))
                            <x-form.input-text :input-title="__('default.password')" inputName="password" className="col-12 col-md-6"
                                inputType="password" :is-required="false"/>
                            <x-form.input-text :input-title="__('default.confirm_password')" inputName="password_confirmation" className="col-12 col-md-6"
                                inputType="password" :is-required="false"/>
                        @else
                            <x-form.input-text :input-title="__('default.password')" inputName="password" className="col-12 col-md-6"
                                inputType="password" />
                            <x-form.input-text :input-title="__('default.confirm_password')" inputName="password_confirmation" className="col-12 col-md-6"
                                inputType="password" />
                        @endif
                    </div>

                    <x-form.input-switch :input-title="__('default.account_status')" inputName="is_active" className="col-12"
                        inputType="is_active" :is-checked="isset($data) ? $data->is_active : null" />

                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-3 staff-form-sidebar">
        <div class="card mb-5">
            <div class="card-header"><h3 class="card-title">{{ __('ui.profile_photo') }}</h3></div>
            <div class="card-body">
                <x-form.image-profile :input-title="__('default.profile_image')" inputName="profile_img_src" className="col-12" inputType="text" :input-value="isset($data) ? $data->profile_img_src : null" :is-landscape="true" />
                <div class="text-muted fs-7 mt-4">{{ __('ui.accepted_image_formats') }}</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div>
                    <label class="col-form-label required fw-bold fs-6">{{ __('default.role') }}</label>
                    @foreach ($roles as $role)
                        <div class="col-12 mb-3">
                            <span class="form-check form-check-custom form-check-solid">
                                <input class="form-check-input" type="radio" name="role_id"
                                    {{ old('role_id', isset($data) ? (count($data->roles) > 0 ? $data->roles[0]->id : null) : null) == $role->id ? 'checked' : '' }}
                                    value="{{ $role->id }}" data-role-name="{{ $role->name }}"
                                    id="role_{{ $role->id }}" />
                                <label class="form-check-label"
                                    for="role_{{ $role->id }}">{{ ucfirst($role->name) }}</label>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="card mt-3 d-none" id="assigned-properties-card">
            <div class="card-header align-items-center">
                <div>
                    <h3 class="card-title mb-1">{{ __('ui.assigned_properties') }}</h3>
                    <div class="text-muted fs-7">{{ __('ui.choose_staff_properties') }}</div>
                </div>
                <span class="badge badge-light-primary" id="assigned-properties-count">{{ __('ui.selected_count', ['count' => 0]) }}</span>
            </div>
            <div class="card-body">
                @php($selectedProperties = (array) old('property_ids', isset($data) ? $data->assignedProperties->pluck('id')->all() : []))
                <div class="assigned-property-grid">
                    @forelse($properties as $property)
                        <label class="assigned-property-option" for="property_{{ $property->id }}">
                            <span class="assigned-property-icon"><i class="bi bi-building"></i></span>
                            <span class="assigned-property-name">{{ $property->name }}</span>
                            <input class="form-check-input" type="checkbox" name="property_ids[]"
                                id="property_{{ $property->id }}" value="{{ $property->id }}"
                                @checked(in_array($property->id, $selectedProperties, true))>
                        </label>
                    @empty
                        <div class="assigned-property-empty">
                            <i class="bi bi-buildings"></i>
                            <span>{{ __('ui.no_properties_to_assign') }}</span>
                        </div>
                    @endforelse
                </div>
                @error('property_ids')
                    <div class="text-danger fs-7 mt-3">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const loginRoles = @json(\App\Models\Role::loginRoles());
    const accountCard = document.getElementById('system-account-card');
    const accountInputs = accountCard.querySelectorAll('input');
    const isCreate = @json(($formMode ?? 'create') === 'create');
    const propertyRoles = @json($roles->where('name', '!=', \App\Models\Role::$systemAdmin)->pluck('name')->values());
    const propertiesCard = document.getElementById('assigned-properties-card');
    const propertyInputs = propertiesCard.querySelectorAll('input[name="property_ids[]"]');
    const propertyCount = document.getElementById('assigned-properties-count');

    function updateAssignedPropertyCount() {
        const selectedCount = propertiesCard.querySelectorAll('input[name="property_ids[]"]:checked').length;
        propertyCount.textContent = @json(__('ui.selected_count', ['count' => '__COUNT__'])).replace('__COUNT__', selectedCount);
    }

    function updateSystemAccountVisibility() {
        const selectedRole = document.querySelector('input[name="role_id"]:checked');
        const canLogin = selectedRole && loginRoles.includes(selectedRole.dataset.roleName);
        const needsProperties = selectedRole && propertyRoles.includes(selectedRole.dataset.roleName);

        accountCard.classList.toggle('d-none', !canLogin);
        accountInputs.forEach(function (input) {
            input.disabled = !canLogin;
        });

        const username = accountCard.querySelector('input[name="username"]');
        const password = accountCard.querySelector('input[name="password"]');
        if (username) username.required = Boolean(canLogin);
        if (password) password.required = Boolean(canLogin && isCreate);
        propertiesCard.classList.toggle('d-none', !needsProperties);
        propertyInputs.forEach(input => input.disabled = !needsProperties);
    }

    document.querySelectorAll('input[name="role_id"]').forEach(function (input) {
        input.addEventListener('change', updateSystemAccountVisibility);
    });
    propertyInputs.forEach(input => input.addEventListener('change', updateAssignedPropertyCount));
    updateAssignedPropertyCount();
    updateSystemAccountVisibility();
});
</script>
@endpush
