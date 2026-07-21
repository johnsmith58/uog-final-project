<?php

namespace App\Exports\PropertyOwner;

use App\Models\Department;
use App\Models\Position;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PropertyOwnerImportSampleExport implements FromArray, WithHeadings, ShouldAutoSize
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

                'eric123',
                'password123',
                'Active',
            ],
        ];
    }
}