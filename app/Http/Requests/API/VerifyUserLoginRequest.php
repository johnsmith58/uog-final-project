<?php

namespace App\Http\Requests\API;

use App\Enums\VerificationCodeTypeEnum;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyUserLoginRequest extends FormRequest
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
            'verify_type' => ['required', 'string', Rule::enum(VerificationCodeTypeEnum::class)],
            'verify_address' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $verificationType = VerificationCodeTypeEnum::from($this->input('verify_type'));
                    if ($verificationType === VerificationCodeTypeEnum::VerifyEmail && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $fail('The verification address must be a valid email address.');
                    }
                    if($verificationType === VerificationCodeTypeEnum::VerifyEmail && !User::where('email', $value)->exists())
                    {
                        $fail('The selected email does not exist.');
                    }
                    if ($verificationType === VerificationCodeTypeEnum::VerifyPhoneNumber && !preg_match('/^\+?[1-9]\d{1,14}$/', $value)) {
                        $fail('The verification address must be a valid phone number.');
                    }
                    if($verificationType === VerificationCodeTypeEnum::VerifyPhoneNumber && !User::where('phone_number', $value)->exists())
                    {
                        $fail('The selected phone number does not exist.');
                    }
                }
            ],
            'old_password' => ['required', 'string']
        ];
    }

    public function messages()
    {
        return [
            'verify_type.required' => 'Verification type is required.',
            'verify_type.in' => 'Verification type must be either email or phone number.',
            'verify_address.required' => 'User login is required.',
            'verify_address.string' => 'User login must be a string.',
        ];
    }
}
