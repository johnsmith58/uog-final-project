<?php

namespace App\Exports\Lease;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LeaseImportSampleExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public function headings(): array
    {
        return [
            'Tenant Username',
            'Unit Code',
            'Lease Status',
            'Start Date',
            'End Date',
            'Monthly Rent Fee',
            'Security Deposit Fee',
            'Remark',
        ];
    }

    public function array(): array
    {
        return [[
            'tenant_username',
            'A-101',
            'active',
            '2026-08-01',
            '2027-07-31',
            '1500000',
            '3000000',
            'One-year lease agreement',
        ]];
    }
}
