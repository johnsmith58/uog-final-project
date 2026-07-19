<?php

namespace App\Imports\User;

use App\Enums\EmploymentStatusEnum;
use App\Enums\EmploymentTypeEnum;
use App\Enums\GenderEnum;
use App\Models\Department;
use App\Models\Position;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class UserImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsEmptyRows
{
    use Importable;

    public function model(array $row)
    {
        $user = new User([
            'name' => $row['name'],
            'dob' => $row['date_of_birth'] ?: null,
            'gender' => GenderEnum::fromLabel($row['gender']),
            'identification_number' => $row['identification_number'],

            'phone_number' => $row['phone_number'],
            'email' => $row['email'],

            'emergency_contact_name' => $row['emergency_contact_name'],
            'emergency_contact_phone' => $row['emergency_contact_phone'],

            'residential_address' => $row['residential_address'],

            'position_id' => Position::where('name', $row['position'])->value('id'),
            'department_id' => Department::where('name', $row['department'])->value('id'),

            'employment_type' => EmploymentTypeEnum::fromLabel($row['employment_type']),
            'employment_status' => EmploymentStatusEnum::fromLabel($row['employment_status']),

            'joined_date' => $row['joined_date'] ?: null,
            'end_date' => $row['end_date'] ?: null,

            'username' => $row['username'],
            'password' => Hash::make($row['password']),

            'is_active' => strtolower($row['account_status']) === 'active',

        ]);

        $user->assignRole($row['role']);

        return $user;
    }

    public function rules(): array
    {
        return [
            '*.name' => ['required', 'max:255'],
            '*.email' => ['required', 'email', 'unique:users,email'],
            '*.username' => ['required', 'unique:users,username'],

            '*.gender' => [
                'required',
                Rule::in(GenderEnum::labels()),
            ],

            '*.employment_type' => [
                'required',
                Rule::in(EmploymentTypeEnum::labels()),
            ],

            '*.employment_status' => [
                'required',
                Rule::in(EmploymentStatusEnum::labels()),
            ],

            '*.department' => [
                'required',
                Rule::exists('departments', 'name'),
            ],

            '*.position' => [
                'required',
                Rule::exists('positions', 'name'),
            ],

            '*.password' => ['required', 'min:8'],
        ];
    }
}