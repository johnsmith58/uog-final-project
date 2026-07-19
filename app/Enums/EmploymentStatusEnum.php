<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum EmploymentStatusEnum: string
{
    use EnumLabelTrait;

    case ACTIVE = 'active';
    case ON_LEAVE = 'on_leave';
    case SUSPENDED = 'suspended';
    case RESIGNED = 'resigned';
    case TERMINATED = 'terminated';
}
