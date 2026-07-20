<?php

namespace App\Imports\Building;

use App\Models\Building;
use App\Models\Property;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class BuildingImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsEmptyRows
{
    use Importable;

    public function model(array $row)
    {
        $data = new Building([
            'code' => $row['code'],
            'name' => $row['name'],
            'property_name' => $row['property_name'] ? Property::where("name", $row['property_name'])->first()->id : null,
            'total_floor' => $row['total_floor'] ?: null,
            'units_per_floor' => $row['units_per_floor'] ?: null

        ]);

        return $data;
    }

    public function rules(): array
    {
        return [
            '*.code' => ['required', 'max:255'],
            '*.name' => ['required', 'max:255'],
            '*.property_name' => ['nullable'],
            '*.total_floor' => ['nullable'],
            '*.units_per_floor' => ['nullable'],
        ];
    }
}