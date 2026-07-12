<?php

namespace App\Http\Requests\API;

use App\Enums\VerificationCodeTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequestRequest extends FormRequest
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
    public function rules()
    {
        return [
            'verification_type' => ['required', 'string', 'in:email,phone_number'],
            'user_login' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $verificationType = $this->input('verification_type');
                    if ($verificationType === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $fail('The user login must be a valid email address.');
                    }
                    if ($verificationType === 'phone_number' && !preg_match('/^\+?[1-9]\d{1,14}$/', $value)) {
                        $fail('The user login must be a valid phone number.');
                    }
                },
                $this->getUniqueRule()
            ],
            'verify_type' => ['required', 'string', Rule::in(VerificationCodeTypeEnum::class)]
        ];
    }

    protected function getUniqueRule()
    {
        $verificationType = $this->input('verification_type');
        if ($verificationType === 'email') {
            return Rule::unique('users', 'email')->whereNull('deleted_at')->ignore($this->user?->id);
        } elseif ($verificationType === 'phone_number') {
            return Rule::unique('users', 'phone_number')->whereNull('deleted_at')->ignore($this->user?->id);
        }
        return '';
    }

    public function messages()
    {
        return [
            'verification_type.required' => 'Verification type is required.',
            'verification_type.in' => 'Verification type must be either email or phone number.',
            'user_login.required' => 'User login is required.',
            'user_login.string' => 'User login must be a string.',
        ];
    }
}
