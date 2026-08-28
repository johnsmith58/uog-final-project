<?php

namespace App\Http\Requests\Admin;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use Illuminate\Validation\Rule;

class UnitListRequest extends ListParamRequest
{
    public function rules(): array
    {
        return [
            'property_id' => ['nullable', 'uuid', 'exists:properties,id'],
            'building_id' => ['nullable', 'uuid', 'exists:buildings,id'],
            'unit_type' => ['nullable', Rule::enum(UnitTypeEnum::class)],
            'unit_status' => ['nullable', Rule::enum(UnitStatusEnum::class)],
        ];
    }
}
