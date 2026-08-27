<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum ChargeAppliesToEnum: string
{
    use EnumLabelTrait;

    // case PROPERTY = 'property';
    case BUILDING = 'building';
    case ALL_UNITS = 'all_units';
    case SELECTED_UNITS = 'selected_units';
}
