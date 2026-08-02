<?php

namespace App\Http\Requests\Admin;

use App\Enums\MaintenanceRequestStatusEnum;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateMaintenanceRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'assigned_user_id' => ['nullable', 'uuid', 'exists:users,id', 'required_if:status,assigned,in_progress'],
            'status' => ['required', new Enum(MaintenanceRequestStatusEnum::class)],
            'remark' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            if (! $this->assigned_user_id) {
                return;
            }

            $isStaff = User::query()
                ->whereKey($this->assigned_user_id)
                ->whereHas('roles', fn ($query) => $query->whereNotIn('name', [Role::$tenant, Role::$propertyOwner]))
                ->exists();

            if (! $isStaff) {
                $validator->errors()->add('assigned_user_id', 'The selected user must be a staff member.');
            }
        }];
    }
}
