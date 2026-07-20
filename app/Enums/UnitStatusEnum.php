<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum UnitStatusEnum: string
{
    use EnumLabelTrait;
    case Available = 'available';
    case Occupied = 'occupied';
    case Maintenance = 'maintenance';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}