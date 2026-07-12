<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'user_login' => ['required', 'string'],
            'password' => ['required', 'string'],

            'device_info' => ['nullable', 'array'],
            'device_info.fcm_token' => ['nullable', 'string'],
            'device_info.device_type' => ['nullable', 'in:android,ios'],
            'device_info.app_version' => ['nullable', 'string'],
        ];
    }
}
