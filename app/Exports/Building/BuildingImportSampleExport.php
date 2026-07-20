<?php

namespace App\Exports\Building;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BuildingImportSampleExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'Code',
            'Name',
            'Property Name',
            'Total Floor',
            'Units Per Floor',
        ];
    }

    public function array(): array
    {
        return [
            [
                'AAA',
                'A1',
                'Property Name',
                1,
                1
            ],
        ];
    }
}