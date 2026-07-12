<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class PasswordResetUpdateRequest extends FormRequest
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
            "verify_id" => ["required", "string", "exists:verification_codes,id"],
            "verify_address" => ["required", "string", "exists:verification_codes,verify_address"],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                Password::min(8)
                ->max(20)
                ->mixedCase()
                ->numbers(),
            ]
        ];
    }
}
