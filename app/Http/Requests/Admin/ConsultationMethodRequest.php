<?php

namespace App\Http\Requests\Admin;

use App\Enums\ActiveEnum;
use App\Enums\EmployeeStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ModelStatusEnum;
use App\Enums\ServiceStatusEnum;
use Illuminate\Validation\Rules\Enum;

class ConsultationMethodRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'zh_name'     => ['nullable', 'string', 'max:255'],
            'desc'     => ['nullable', 'string'],
            'zh_desc'     => ['nullable', 'string'],
            'status' => ['required', new Enum(ServiceStatusEnum::class)],
            'img_src' => ['nullable', 'string', 'max:255'],
        ];
    }

}
