<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum PaymentMethodTypeEnum: string
{
    use EnumLabelTrait;

    case CASH = 'cash';
    case BANK_TRANSFER = 'bank_transfer';
    case MOBILE_BANKING = 'mobile_banking';
    case CARD = 'card';
}
