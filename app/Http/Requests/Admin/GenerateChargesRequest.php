<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GenerateChargesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'billing_month' => ['required', 'date_format:Y-m'],
            'charge_type_ids' => ['required', 'array', 'min:1'],
            'charge_type_ids.*' => ['uuid', 'exists:charge_types,id'],
        ];
    }
}
