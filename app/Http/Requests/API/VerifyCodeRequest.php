<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\VerificationCodeTypeEnum;
use Illuminate\Validation\Rule;

class VerifyCodeRequest extends FormRequest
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
            'verify_id' => ['required', 'exists:verification_codes,id'],
            'verify_code' => ['required', 'numeric', 'min_digits:6', 'max_digits:6'],
            'verify_type' => ['required', Rule::enum(VerificationCodeTypeEnum::class)]
        ];
    }
}
