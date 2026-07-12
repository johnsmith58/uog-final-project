<?php

namespace App\Http\Requests\Admin;

use App\Enums\ModelStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class NewsCategoryRequest extends FormRequest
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
        $rules = [
            'name' => ['required', 'string', 'max:50'],
            'zh_name' => ['nullable', 'string', 'max:50'],
            "cover_img_src" => ["nullable", "string"],
            'model_status' => ['required', new Enum(ModelStatusEnum::class)],
        ];

        return $rules;
    }
}
