<?php

namespace App\Http\Requests\API;

use App\Enums\LangEnum;
use App\Rules\Base64Image;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            // 'name' => ['required', 'string', 'min:3', 'max:50'],
            // 'email' => [
            //     'required',
            //     'email',
            //     Rule::unique('users')->ignore($this->user()->id)->whereNull('deleted_at')
            // ],
            // 'phone_number' => [
            //     'nullable',
            //     'string',
            //     Rule::unique('users')->ignore($this->user()->id)->whereNull('deleted_at')
            // ],
            // 'dob' => ['required', 'date_format:Y/m/d'],
            // 'gender' => ['required', 'in:male,female'],
            'lang' => ['nullable', 'string', Rule::enum(LangEnum::class)],
            'profile_img_src' => ['nullable', 'image', 'mimes:jpeg,png,jpg']
        ];
    }
}
