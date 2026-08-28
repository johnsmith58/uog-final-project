<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum InvoiceTypeEnum: string
{
    use EnumLabelTrait;

    case RENT = 'rent';
    case CHARGE = 'charge';
}
