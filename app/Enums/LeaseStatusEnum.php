<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum LeaseStatusEnum: string
{
    use EnumLabelTrait;

    case ACTIVE = 'active';
    case PENDING = 'pending';
    case EXPIRED = 'expired';
    case TERMINATED = 'terminated';
}
