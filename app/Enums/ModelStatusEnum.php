<?php

namespace App\Enums;

enum ModelStatusEnum: string
{
    case Publish = 'publish';
    case UnPublish = 'unpublish';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
