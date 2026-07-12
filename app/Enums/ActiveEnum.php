<?php

namespace App\Enums;

enum ActiveEnum: string
{
    case Active = 'active';
    case Unactive = 'unactive';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
