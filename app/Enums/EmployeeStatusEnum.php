<?php

namespace App\Enums;

enum EmployeeStatusEnum: string
{
    case PROBATION = 'probation';
    case PERMANENT = 'permanent';
    case TERMINATED = 'terminated';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
