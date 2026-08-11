<?php

namespace App\Enums;

enum NotificationPriorityEnum: string
{
    case INFO = 'info';
    case REMINDER = 'reminder';
    case WARNING = 'warning';
    case URGENT = 'urgent';
}
