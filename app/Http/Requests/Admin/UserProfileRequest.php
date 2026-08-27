<?php

namespace App\Http\Requests\Admin;

use App\Enums\EmploymentStatusEnum;
use App\Enums\EmploymentTypeEnum;
use App\Enums\GenderEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UserProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:50'],
            'dob' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'string', new Enum(GenderEnum::class)],
            'nationality' => ['nullable', 'string', 'min:3', 'max:50'],
            'identification_number' => ['nullable', 'string', 'min:5', 'max:20'],
            'phone_number' => ['nullable', 'string', 'regex:/^[0-9\-\+\(\)\s]{7,20}$/'],
            'emergency_contact_name' => ['nullable', 'string', 'min:3', 'max:50'],
            'emergency_contact_phone' => ['nullable', 'string', 'regex:/^[0-9\-\+\(\)\s]{7,20}$/'],
            'residential_address' => ['nullable', 'string', 'min:5', 'max:255'],
            'position_id' => ['nullable', 'uuid', 'exists:positions,id'],
            'department_id' => ['nullable', 'uuid', 'exists:departments,id'],
            'employment_type' => ['nullable', 'string', new Enum(EmploymentTypeEnum::class)],
            'employment_status' => ['nullable', 'string', new Enum(EmploymentStatusEnum::class)],
            'joined_date' => ['nullable', 'date', 'before_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after:joined_date'],
            'profile_img_src' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:1536'],
            'profile_img_src_current' => ['nullable', 'string', 'max:255'],
            'avatar_remove' => ['nullable', 'boolean'],
            'oldpassword' => ['nullable', 'string'],
            'newpassword' => ['required_with:oldpassword', 'nullable', 'string', 'min:8', 'confirmed'],
        ];
    }
}
