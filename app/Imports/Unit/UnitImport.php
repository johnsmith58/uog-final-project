<?php

namespace App\Imports\Unit;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use App\Models\Building;
use App\Models\Unit;
use App\Models\Property;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;

class UnitImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsEmptyRows
{
    use Importable;

    public function model(array $row)
    {
        $data = new Unit([
            'property_id' => $row['property_code'] ? Property::where("code", $row['property_code'])->first()?->id : null,
            'building_id' => $row['building_code'] ? Building::where("code", $row['building_code'])->first()?->id : null,
            'code' => $row['code'],
            'floor' => $row['floor'],
            'area' => $row['area'],
            'unit_status' => UnitStatusEnum::fromLabel($row['unit_status']),
            'unit_type' => UnitTypeEnum::fromLabel($row['unit_type']),

        ]);

        return $data;
    }

    public function rules(): array
    {
        return [
            '*.property_code' => ['nullable'],
            '*.building_code' => ['nullable'],
            '*.code' => ['nullable'],
            '*.floor' => ['nullable'],
            '*.area' => ['nullable'],
            '*.unit_status' => [
                'required',
                Rule::in(UnitStatusEnum::labels()),
            ],
            '*.unit_type' => [
                'required',
                Rule::in(UnitTypeEnum::labels()),
            ],
        ];
    }
}