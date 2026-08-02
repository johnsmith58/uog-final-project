<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum ChargeStatusEnum: string
{
    use EnumLabelTrait;

    case PENDING = 'pending';
    case PAID = 'paid';
    case OVERDUE = 'overdue';

    case DRAFT = 'draft';
    case PARTIALLY_PAID = 'partially_paid';
    case CANCELLED = 'cancelled';
}
