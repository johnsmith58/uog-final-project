<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum MaintenanceRequestPriorityEnum: string
{
    use EnumLabelTrait;

    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case URGENT = 'urgent';
}
