<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;


class RegisterRequest extends FormRequest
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
            'verify_id' => ['required', 'string', 'exists:verification_codes,id'],
            'name' => ['required', 'string', 'min:3', 'max:50'],
            'email' => [
                'required',
                'email',
                Rule::unique('users')->where('is_reg', true)->whereNull('deleted_at')
            ],
            'phone_number' => [
                'nullable',
                'string',
                Rule::unique('users')->whereNull('deleted_at')
            ],
            'dob' => ['required', 'date_format:Y/m/d'],
            'gender' => ['required', 'in:male,female'],
            'identification_number' => [
                'required',
                'string',
                'min:5',
                'max:50',
                Rule::unique('users')->whereNull('deleted_at')
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                ->max(20)
                ->mixedCase()
                ->numbers(),
            ],
            'device_info' => ['nullable', 'array'],
            'device_info.fcm_token' => ['nullable', 'string'],
            'device_info.device_type' => ['nullable', 'in:android,ios'],
            'device_info.app_version' => ['nullable', 'string'],
        ];
    }

    protected function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            if (empty($this->email) && empty($this->phone_number)) {
                $validator->errors()->add('email', __('auth.email_or_phone_required'));
                $validator->errors()->add('phone_number', __('auth.phone_or_email_required'));
            }
        });
    }

    public function messages()
    {
        return [
            'email.required_if' => __('auth.email_required_if_phone'),
            'phone_number.required_if' => __('auth.phone_required_if_email'),
            // Add other custom messages if needed
        ];
    }
}
