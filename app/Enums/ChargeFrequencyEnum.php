<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum ChargeFrequencyEnum: string
{
    use EnumLabelTrait;

    case MONTHLY = 'monthly';
    case QUARTERLY = 'quarterly';
    case YEARLY = 'yearly';
    case ONE_TIME = 'one_time';
}
