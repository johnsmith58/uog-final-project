<?php

namespace App\Exports\User;

use App\Models\Department;
use App\Models\Position;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UserImportSampleExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'Staff ID',
            'Name',
            'Role',
            'Date of Birth',
            'Gender',
            'Identification Number',

            'Phone Number',
            'Email',
            'Emergency Contact Name',
            'Emergency Contact Phone',
            'Residential Address',

            'Position',
            'Department',
            'Employment Type',
            'Employment Status',
            'Joined Date',
            'End Date',

            'Username',
            'Password',
            'Account Status',
        ];
    }

    public function array(): array
    {
        return [
            [
                'USERA0000000',
                'Eric',
                'Property Manager',
                '1995/05/20',
                'Male',
                '12/ABC(N)123456',

                '09123456789',
                'user@example.com',
                'Mg Mg',
                '09987654321',
                'Yangon, Myanmar',

                Position::first()?->name ?? '',
                Department::first()?->name ?? '',
                'Full Time',
                'On Leave',
                '2026/07/01',
                '',

                'eric123',
                'password123',
                'Active',
            ],
        ];
    }
}