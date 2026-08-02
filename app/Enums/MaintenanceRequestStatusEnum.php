<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum MaintenanceRequestStatusEnum: string
{
    use EnumLabelTrait;

    case PENDING = 'pending';
    case ASSIGNED = 'assigned';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}
