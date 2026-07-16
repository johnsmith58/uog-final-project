<?php

namespace App\Http\Requests\Admin;

use App\Enums\EmploymentStatusEnum;
use App\Enums\EmploymentTypeEnum;
use App\Enums\GenderEnum;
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
        return $this->user()->hasPermissionTo('create_admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:3', 'max:50'],
            'dob' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', new Enum(GenderEnum::class)],
            'identification_number' => ['nullable', 'string', 'min:5', 'max:20'],
            'phone_number' => ['nullable', 'string', 'regex:/^[0-9\-\+\(\)\s]{7,20}$/'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($this->admin?->id)->whereNull('deleted_at')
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

            'username' => ['nullable', 'string', 'min:3', 'max:50', 'unique:users,username,' . $this->admin?->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable'],
            'role_id' => ['required', 'string', 'exists:roles,id'],
        ];

        if ($this->isMethod('POST')) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
            $rules['username'] = ['required', 'string', 'min:3', 'max:50', 'unique:users,username'];
        }

        return $rules;
    }
}
