<?php

namespace App\Enums;

use Illuminate\Support\Facades\Request;

enum BookingStatusEnum: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case UNCONFIRMED = 'unconfirmed';
    case RUNNING_LATE = 'running_late';
    case CANCELLED = 'cancelled';
    case NO_SHOW = 'no_show';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::CONFIRMED => 'Confirmed',
            self::UNCONFIRMED => 'Unconfirmed',
            self::RUNNING_LATE => 'Running Late',
            self::CANCELLED => 'Cancelled',
            self::NO_SHOW => 'No Show',
        };
    }

    public function getNotiContent(): ?string
    {
        return match ($this) {
            self::PENDING => 'auth.booking.noti.content.pending',
            self::CONFIRMED => 'auth.booking.noti.content.confirmed',
            self::UNCONFIRMED => 'auth.booking.noti.content.unconfirmed',
            self::RUNNING_LATE => 'auth.booking.noti.content.running_late',
            self::CANCELLED => 'auth.booking.noti.content.cancelled',
            self::NO_SHOW => 'auth.booking.noti.content.no_show',
        };
    }

    public function getNotiTitle(): ?string
    {
        return match ($this) {
            self::PENDING => 'auth.booking.noti.title.pending',
            self::CONFIRMED => 'auth.booking.noti.title.confirmed',
            self::UNCONFIRMED => 'auth.booking.noti.title.unconfirmed',
            self::RUNNING_LATE => 'auth.booking.noti.title.running_late',
            self::CANCELLED => 'auth.booking.noti.title.cancelled',
            self::NO_SHOW => 'auth.booking.noti.title.no_show',
        };
    }

    public function getMultiLang(): ?string
    {
        return match ($this) {
            self::PENDING => 'auth.pending',
            self::CONFIRMED => 'auth.confirmed',
            self::UNCONFIRMED => 'auth.unconfirmed',
            self::RUNNING_LATE => 'auth.running_late',
            self::CANCELLED => 'auth.cancelled',
            self::NO_SHOW => 'auth.no_show',
        };
    }
}
