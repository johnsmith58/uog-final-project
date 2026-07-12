<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasPermissionTo('create_user');
        // return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:50'],
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($this->user?->id)->whereNull('deleted_at')
            ],
            'phone_number' => [
                'nullable',
                'string',
                Rule::unique('users')->ignore($this->user?->id)->whereNull('deleted_at')
            ],
            'dob' => ['required', 'date_format:Y/m/d'],
            'gender' => ['required', 'in:male,female'],
            'profile_img_src' => ["nullable", "string"],
            'identification_number' => ['nullable']
        ];

        if ($this->isMethod('POST')) {
            $rules = array_merge($rules, [
                'identification_number' => [
                    'required',
                    'string',
                    'min:5',
                    'max:50',
                    Rule::unique('users')->ignore($this->user?->id)->whereNull('deleted_at')
                ],
                'password' => ['required', 'string', 'min:8', 'confirmed']
            ]);
        }

        return $rules;
    }
}
