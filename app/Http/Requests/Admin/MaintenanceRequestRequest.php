<?php

namespace App\Http\Requests\Admin;

use App\Enums\MaintenanceRequestPriorityEnum;
use Illuminate\Foundation\Http\FormRequest;

class MaintenanceRequestRequest extends FormRequest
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
            'unit_id' => 'required|exists:units,id',
            'maintenance_request_category_id' => 'required|exists:maintenance_request_categories,id',
            'priority' => 'required|in:' . implode(',', MaintenanceRequestPriorityEnum::values()),
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }
}
