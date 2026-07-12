<?php

namespace App\Http\Requests\API;

use App\Enums\VerificationCodeTypeEnum;
use App\Models\VerificationCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;


class VerifyUserLoginUpdateRequest extends FormRequest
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
            'verify_type' => ['required', 'string', Rule::enum(VerificationCodeTypeEnum::class)],
            'verify_update_value' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $verificationType = VerificationCodeTypeEnum::from($this->input('verify_type'));

                    // Email validation
                    if ($verificationType === VerificationCodeTypeEnum::VerifyEmail) {
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $fail('The verification update value must be a valid email address.');
                        } else {
                            // Unique email validation
                            $uniqueEmailRule = Rule::unique('users', 'email')->whereNull('deleted_at');
                            if (auth()->user()) {
                                $uniqueEmailRule->ignore(auth()->user()->id);
                            }
                            $validator = Validator::make([$attribute => $value], [$attribute => $uniqueEmailRule]);
                            if ($validator->fails()) {
                                $fail('The email has already been taken.');
                            }
                        }
                    }

                    // Phone number validation
                    if ($verificationType === VerificationCodeTypeEnum::VerifyPhoneNumber) {
                        if (!preg_match('/^\+?[1-9]\d{1,14}$/', $value)) {
                            $fail('The verification update value must be a valid phone number.');
                        } else {
                            // Unique phone number validation
                            $uniquePhoneRule = Rule::unique('users', 'phone_number')->whereNull('deleted_at');
                            if (auth()->user()) {
                                $uniquePhoneRule->ignore(auth()->user()->id);
                            }
                            $validator = Validator::make([$attribute => $value], [$attribute => $uniquePhoneRule]);
                            if ($validator->fails()) {
                                $fail('The phone number has already been taken.');
                            }
                        }
                    }

                    // Verification code existence validation
                    if (!VerificationCode::where('id', $this->input('verify_id'))->where('type', $verificationType)->exists()) {
                        $fail('The verification is invalid or mismatched.');
                    }
                }
            ]
        ];
    }
}
