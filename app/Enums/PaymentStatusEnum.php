<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum PaymentStatusEnum: string
{
    use EnumLabelTrait;

    case PENDING = 'pending';
    case VERIFIED = 'verified';
    case REJECTED = 'rejected';
}
