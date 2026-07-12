<?php

namespace App\Enums;

enum MemberRelationshipTypeEnum: string
{
    case PARENT = 'parent';
    case SPOUSE = 'spouse';
    case SON = 'son';
    case DAUGHTER = 'daughter';
    case SIBLING = 'sibling';
    case MYSELF = 'myself';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PARENT => 'Parent',
            self::SPOUSE => 'Spouse',
            self::SON => 'Son',
            self::DAUGHTER => 'Daughter',
            self::SIBLING => 'Sibling',
            self::MYSELF => 'MySelf',
        };
    }

    public function getMultiLang(): ?string
    {
        return match ($this) {
            self::PARENT => 'auth.patient_member.parent',
            self::SPOUSE => 'auth.patient_member.spouse',
            self::SON => 'auth.patient_member.son',
            self::DAUGHTER => 'auth.patient_member.daughter',
            self::SIBLING => 'auth.patient_member.sibling',
            self::MYSELF => 'auth.patient_member.myself',
        };
    }
}
