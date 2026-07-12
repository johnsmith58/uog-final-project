<?php

namespace App\Enums;

enum DeleteAccountOptionEnum: string
{
    case FoundAnotherAppToUse = 'FOUNDANOTHERAPPTOUSE';
    case DontVisitBeaconMedicalAnymore = 'DONTVISITBEACONMEDICALANYMORE';
    case BookingExperienceIsBad = 'BOOKINGEXPERIENCEISBAD';
    case Other = 'OTHER';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }


    public function getLabel(): ?string
    {
        return match ($this) {
            self::BookingExperienceIsBad => 'Booking experience is bad',
            self::DontVisitBeaconMedicalAnymore => 'Don\'t visit Beacon Medical anymore',
            self::FoundAnotherAppToUse => 'Found another app to use',
            self::Other => 'Other',
        };
    }
}
