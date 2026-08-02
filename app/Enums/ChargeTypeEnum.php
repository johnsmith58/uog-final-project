<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum ChargeTypeEnum: string
{
    use EnumLabelTrait;

    case MAINTENANCEFEE = 'maintenance_fee';
    case RENT = 'rent';
    case UTILITY = 'utility';

    case PARKINGFEE = 'parking_fee';
    case PENALTY = 'penalty';
    case OTHER = 'other';
}
