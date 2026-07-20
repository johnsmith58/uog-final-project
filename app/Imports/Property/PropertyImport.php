<?php

namespace App\Imports\Property;

use App\Enums\EmploymentStatusEnum;
use App\Enums\EmploymentTypeEnum;
use App\Enums\GenderEnum;
use App\Models\Department;
use App\Models\Position;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class PropertyImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsEmptyRows
{
    use Importable;

    public function model(array $row)
    {
        $data = new Property([
            'code' => $row['code'],
            'name' => $row['name'],
            'address' => $row['address'] ?: null,

            'is_active' => strtolower($row['status']) === 'active',

        ]);

        return $data;
    }

    public function rules(): array
    {
        return [
            '*.code' => ['required', 'max:255'],
            '*.name' => ['required', 'max:255'],
            '*.address' => ['required', 'max:255'],
        ];
    }
}