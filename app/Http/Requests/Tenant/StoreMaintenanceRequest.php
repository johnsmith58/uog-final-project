<?php

namespace App\Http\Requests\Tenant;

use App\Enums\MaintenanceRequestPriorityEnum;
use Illuminate\Foundation\Http\FormRequest;

class StoreMaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'unit_id' => ['required', 'exists:units,id'],
            'maintenance_request_category_id' => ['required', 'exists:maintenance_request_categories,id'],
            'priority' => ['required', 'in:' . implode(',', MaintenanceRequestPriorityEnum::values())],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'preferred_schedule' => ['nullable', 'date'],
        ];
    }
}
