<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum UnitTypeEnum: string
{
    use EnumLabelTrait;
    case Studio = 'studio';
    case OneBedroom = 'one_bedroom';
    case TwoBedroom = 'two_bedroom';
    case ThreeBedroom = 'three_bedroom';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}