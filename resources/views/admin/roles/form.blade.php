<div class="row">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('default.role') . ' ' . __('default.information') }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <x-form.input-text :input-title="'Role Name'" inputName="name" className="col-12" inputType="text"
                        :input-value="isset($role) ? $role->name : null" />
                </div>

                <div class="mt-5">
                    <div class="flex justify-between">
                        <label class="col-form-label required fw-bold fs-6">{{ __('default.choose_permission') }}</label>
                        <div class="form-check form-check-custom form-check-solid mb-2">
                            <input class="form-check-input" type="checkbox" id="select_all_permissions">
                            <label class="form-check-label" for="select_all_permissions">{{ __('default.select_all') }}</label>
                        </div>
                    </div>
                    <div style="grid-template-columns: 1fr 1fr 1fr;" class="d-grid gap-3 column-gap-3">
                        @foreach ($groupedPermissions as $type => $permissions)
                            <div class="p-2 card mt-1 shadow-md">
                                <div class="card-header">
                                    <h5 class="card-title">{{ ucfirst(str_replace('_', ' ', $type)) }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="flex flex-column flex-wrap">
                                        @foreach ($permissions as $key => $permission)
                                            <div class="col-3 form-check form-check-custom form-check-solid mb-3">
                                                <input class="form-check-input permission-checkbox"
                                                @if (old("permissions.$type$key") == $permission) checked @endif
                                                @if (isset($role)) 
                                                    @foreach ($role->permissions as $item)
                                                        @if ($item->name == $permission) checked @endif
                                                    @endforeach
                                                @endif
                                                type="checkbox"
                                                value="{{ $permission }}"
                                                name="permissions[{{ $type . $key }}]"
                                                id="permissions[{{ $type . $key }}]" />

                                                <label class="form-check-label" for="permissions[{{ $type . $key }}]">
                                                    {{ $permission }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('select_all_permissions');
        const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');

        selectAllCheckbox.addEventListener('change', function() {
            permissionCheckboxes.forEach(function(checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    });
</script>
