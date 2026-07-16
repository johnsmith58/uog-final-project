<?php

namespace App\Enums;

enum EmploymentTypeEnum: string
{
    case FULL_TIME = 'full_time';
    case PART_TIME = 'part_time';
    case CONTRACT = 'contract';
    case TEMPORARY = 'temporary';
    case INTERN = 'intern';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
