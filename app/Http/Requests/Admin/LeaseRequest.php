<?php

namespace App\Http\Requests\Admin;

use App\Enums\LeaseStatusEnum;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class LeaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'uuid', 'exists:users,id'],
            'unit_id' => ['required', 'uuid', 'exists:units,id'],
            'lease_status' => ['required', new Enum(LeaseStatusEnum::class)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'montly_rent_fee' => ['required', 'integer', 'min:0'],
            'security_deposit_fee' => ['required', 'integer', 'min:0'],
            'remark' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            if ($this->user_id && ! User::role(Role::$tenant)->whereKey($this->user_id)->exists()) {
                $validator->errors()->add('user_id', 'The selected user must be a tenant.');
            }
        }];
    }
}
