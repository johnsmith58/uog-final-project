<?php

namespace App\Http\Requests\Admin;

use App\Enums\ChargeAppliesToEnum;
use App\Models\Building;
use App\Models\ChargeType;
use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class GenerateChargesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'override_amount' => ['nullable', 'numeric', 'min:0.01', 'decimal:0,2'],
            'billing_month' => ['required', 'date_format:Y-m'],
            'apply_type' => ['required', new Enum(ChargeAppliesToEnum::class)],
            'charge_type_ids' => ['required', 'array', 'min:1'],
            'charge_type_ids.*' => ['uuid', 'exists:charge_types,id'],
            'property_id' => ['required', 'uuid', 'exists:properties,id'],
            'building_id' => ['nullable', 'uuid', 'exists:buildings,id'],
            'unit_id' => ['nullable', 'uuid', 'exists:units,id'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            $applyType = $this->input('apply_type');
            $needsBuilding = in_array($applyType, [
                ChargeAppliesToEnum::BUILDING->value,
                ChargeAppliesToEnum::SELECTED_UNITS->value,
            ], true);
            $needsUnit = $applyType === ChargeAppliesToEnum::SELECTED_UNITS->value;

            if ($applyType && ChargeType::query()
                ->whereIn('id', $this->input('charge_type_ids', []))
                ->whereNotNull('property_id')
                ->where('property_id', '!=', $this->property_id)
                ->exists()) {
                $validator->errors()->add('charge_type_ids', 'Every selected charge type must apply to all properties or belong to the selected property.');
            }

            if ($needsBuilding && ! $this->filled('building_id')) {
                $validator->errors()->add('building_id', 'Select a building for the chosen charge types.');
            }

            if ($needsUnit && ! $this->filled('unit_id')) {
                $validator->errors()->add('unit_id', 'Select a unit for the chosen apply type.');
            }

            if ($this->filled('building_id') && $this->filled('property_id') && ! Building::query()
                ->whereKey($this->building_id)
                ->where('property_id', $this->property_id)
                ->exists()) {
                $validator->errors()->add('building_id', 'The selected building does not belong to the selected property.');
            }

            if ($this->filled('unit_id') && ! Unit::query()
                ->whereKey($this->unit_id)
                ->where('property_id', $this->property_id)
                ->where('building_id', $this->building_id)
                ->exists()) {
                $validator->errors()->add('unit_id', 'The selected unit must belong to the selected property and building.');
            }
        }];
    }
}
