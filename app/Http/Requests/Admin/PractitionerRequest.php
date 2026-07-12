<?php

namespace App\Http\Requests\Admin;

use App\Enums\ActiveEnum;
use App\Enums\EmployeeStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ModelStatusEnum;
use App\Enums\ServiceStatusEnum;
use Illuminate\Validation\Rules\Enum;

class PractitionerRequest extends FormRequest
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
            'name'             => ['required', 'string', 'max:255'],
            'email'            => ['nullable', 'email', 'max:255', 'unique:practitioners,email,' . $this->route('practitioner')->id],
            'phone'            => ['nullable', 'string', 'max:20'],
            'img_src'          => ['nullable', 'string', 'max:255'],
            'status'           => ['nullable', new Enum(ActiveEnum::class)],
            'position'         => ['nullable', 'string', 'max:255'],
            'start_work_date'  => ['nullable', 'date_format:Y/m/d'],
            'last_work_date'   => ['nullable', 'date_format:Y/m/d', 'after_or_equal:start_work_date'],
            'employee_status'  => ['nullable', new Enum(EmployeeStatusEnum::class)],
        ];
    }

}
