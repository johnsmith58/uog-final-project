<?php

namespace App\Enums\Traits;

trait EnumLabelTrait
{
    public function label(): string
    {
        return str($this->value)
            ->replace('_', ' ')
            ->title();
    }

    public static function labels(): array
    {
        return array_map(
            fn (self $case) => $case->label(),
            self::cases()
        );
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function fromLabel(string $label): static
    {
        foreach (self::cases() as $case) {
            if (strcasecmp($case->label(), trim($label)) === 0) {
                return $case;
            }
        }

        throw new \InvalidArgumentException(
            sprintf('Invalid %s label [%s].', class_basename(static::class), $label)
        );
    }
}