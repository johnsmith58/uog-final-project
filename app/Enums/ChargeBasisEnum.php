<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum ChargeBasisEnum: string
{
    use EnumLabelTrait;

    case FIXED_PER_UNIT = 'fixed_per_unit';
    case PER_SQUARE_METER = 'per_square_meter';
    case PERCENTAGE = 'percentage';
}
