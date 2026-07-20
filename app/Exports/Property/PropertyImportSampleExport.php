<?php

namespace App\Exports\Property;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PropertyImportSampleExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'Code',
            'Name',
            'Address',
            'Status'
        ];
    }

    public function array(): array
    {
        return [
            [
                'AAA',
                'Property Name',
                'Property Address',
                'Active',
            ],
        ];
    }
}