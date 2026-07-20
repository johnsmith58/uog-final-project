<?php

namespace App\Exports\Unit;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UnitImportSampleExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'Code',
            'Property Code',
            'Building Code',
            'Floor',
            'Unit Type',
            'Area',
            'Unit Status',
        ];
    }

    public function array(): array
    {
        return [
            [
                'AAA',
                'Property Code',
                'Building Code',
                1,
                'Studio',
                1,
                'Available'
            ],
        ];
    }
}