<?php

namespace App\Enums;

enum LangEnum: string
{
    case en = 'en';
    case zh = 'zh';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
