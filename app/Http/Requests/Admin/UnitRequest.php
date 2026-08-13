<?php

namespace App\Http\Requests\Admin;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use App\Models\Building;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UnitRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'property_id' => ['required', 'uuid', 'exists:properties,id'],
            'building_id' => ['required', 'uuid', 'exists:buildings,id'],

            'unit_type' => ['nullable', 'string', new Enum(UnitTypeEnum::class)],
            'unit_status' => ['nullable', 'string', new Enum(UnitStatusEnum::class)],

            'code' => ['nullable'],
            'floor' => ['nullable'],
            'area' => ['nullable'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            if ($this->property_id && $this->building_id && ! Building::query()
                ->whereKey($this->building_id)
                ->where('property_id', $this->property_id)
                ->exists()) {
                $validator->errors()->add('building_id', 'The selected building does not belong to the selected property.');
            }
        }];
    }
}
