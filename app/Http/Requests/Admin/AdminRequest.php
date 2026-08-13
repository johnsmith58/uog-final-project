<?php

namespace App\Http\Requests\Admin;

use App\Enums\EmploymentStatusEnum;
use App\Enums\EmploymentTypeEnum;
use App\Enums\GenderEnum;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class AdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->isPropertyTenantRoute()) {
            return $this->user()->can($this->isMethod('POST') ? 'create_tenant' : 'update_tenant');
        }

        if ($this->isPropertyOwnerRoute()) {
            return $this->user()->can($this->isMethod('POST') ? 'create_property_owner' : 'update_property_owner');
        }

        if ($this->is('admins*') || $this->is('*/admins*')) {
            return $this->user()->can($this->isMethod('POST') ? 'create_staff' : 'update_staff');
        }

        return $this->user()->hasPermissionTo('create_admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->currentUser();

        $rules = [
            'name' => ['required', 'string', 'min:3', 'max:50'],
            'dob' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', new Enum(GenderEnum::class)],
            'identification_number' => ['nullable', 'string', 'min:5', 'max:20'],
            'phone_number' => ['nullable', 'string', 'regex:/^[0-9\-\+\(\)\s]{7,20}$/'],
            'nationality' => ['nullable', 'string', 'min:3', 'max:50'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'emergency_contact_name' => ['nullable', 'string', 'min:3', 'max:50'],
            'emergency_contact_phone' => ['nullable', 'string', 'regex:/^[0-9\-\+\(\)\s]{7,20}$/'],
            'residential_address' => ['nullable', 'string', 'min:5', 'max:255'],
            'position_id' => ['nullable', 'string', 'exists:positions,id'],
            'department_id' => ['nullable', 'string', 'exists:departments,id'],
            'employment_type' => ['nullable', 'string', new Enum(EmploymentTypeEnum::class)],
            'employment_status' => ['nullable', 'string', new Enum(EmploymentStatusEnum::class)],
            'joined_date' => ['nullable', 'date', 'before_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after:joined_date'],
            'profile_img_src' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'profile_img_src_current' => ['nullable', 'string', 'max:255'],
            'avatar_remove' => ['nullable', 'boolean'],

            'username' => [
                Rule::requiredIf($this->selectedRoleCanLogin()),
                'nullable',
                'string',
                'min:3',
                'max:50',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable'],
            'role_id' => [
                $this->is('property-owners*') ? 'nullable' : 'required',
                'string',
                'exists:roles,id',
            ],
            'property_ids' => ['nullable', 'array'],
            'property_ids.*' => ['uuid', 'exists:properties,id'],
            'assigned_property_id' => [($this->isPropertyTenantRoute() || $this->isPropertyOwnerRoute()) ? 'required' : 'nullable', 'uuid', 'exists:properties,id'],
        ];

        if ($this->isMethod('POST') && $this->selectedRoleCanLogin()) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        if ($this->isPropertyOwnerRoute()) {
            $this->merge([
                'role_id' => Role::where(
                    'name',
                    Role::$propertyOwner
                )->value('id'),
            ]);
        }
        if ($this->isPropertyTenantRoute()) {
            $this->merge([
                'role_id' => Role::where(
                    'name',
                    Role::$tenant
                )->value('id'),
            ]);
        }

        if (! $this->selectedRoleCanLogin()) {
            $this->merge([
                'username' => null,
                'password' => null,
                'password_confirmation' => null,
                'is_active' => false,
            ]);
        }

        if (! $this->selectedRoleNeedsProperties()) {
            $this->merge(['property_ids' => []]);
        }
    }

    private function currentUser(): ?User
    {
        foreach ([
            'admin',
            'property_owner',
            'propertyOwner',
            'tenant',
        ] as $parameter) {
            $user = $this->route($parameter);

            if ($user instanceof User) {
                return $user;
            }

            if ($user) {
                return User::find($user);
            }
        }

        return null;
    }

    private function isPropertyOwnerRoute(): bool
    {
        return $this->is('property-owners*')
            || $this->is('*/property-owners*');
    }

    private function isPropertyTenantRoute(): bool
    {
        return $this->is('tenants*')
            || $this->is('*/tenants*');
    }

    private function selectedRoleCanLogin(): bool
    {
        $roleId = $this->input('role_id');

        return $roleId && Role::query()
            ->whereKey($roleId)
            ->whereIn('name', Role::loginRoles())
            ->exists();
    }

    private function selectedRoleNeedsProperties(): bool
    {
        return Role::query()
            ->whereKey($this->input('role_id'))
            ->whereNotIn('name', [Role::$systemAdmin, Role::$propertyOwner, Role::$tenant])
            ->exists();
    }
}
