<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    Profile Information
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <x-form.input-text :input-title="'Name'" inputName="name" className="col-12" inputType="text"
                        :input-value="isset($data) ? $data->name : null" />

                    <x-form.input-text :input-title="'Email'" :input-active="false" inputName="email" className="col-12" inputType="text"
                        :input-value="isset($data) ? $data->email : null" />
                    
                    <x-form.input-text :input-title="'Old Password'" inputName="oldpassword" className="col-12" 
                        inputType="password" />

                    <x-form.input-text :input-title="'New Password'" inputName="newpassword" className="col-6" 
                        inputType="password" />

                    <x-form.input-text :input-title="'Confirm New Password'" inputName="newpassword_confirmation" className="col-6"
                        inputType="password" />

                </div>
            </div>
        </div>
    </div>
</div>
