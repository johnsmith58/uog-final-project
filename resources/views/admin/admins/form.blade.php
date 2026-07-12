<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    Admin Information
                </h3>
            </div>
            <div class="card-body">
                <div class="row">

                    <div>
                        <label class="col-form-label required fw-bold fs-6">Role</label>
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

                    <x-form.input-text :input-title="'Name'" inputName="name" className="col-12" inputType="text"
                        :input-value="isset($data) ? $data->name : null" />

                    <x-form.input-text :input-title="'Email'" inputName="email" className="col-12" inputType="text"
                        :input-value="isset($data) ? $data->email : null" />

                    <div class="row">
                        <x-form.input-text :input-title="'Password'" inputName="password" className="col-6"
                            inputType="password" />
                        <x-form.input-text :input-title="'Confirm Password'" inputName="password_confirmation" className="col-6"
                            inputType="password" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
