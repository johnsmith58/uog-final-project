<?php

namespace App\Enums;

enum VerifyTypeEnum: string
{
    case Email = 'email';
    case PhoneNumber = 'phone_number';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
