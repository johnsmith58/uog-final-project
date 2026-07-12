<?php

namespace App\Enums;

enum VerificationCodeTypeEnum: string
{
    case Register = 'REGISTER';
    case ResetPassword = 'RESETPASSWORD';
    case VerifyEmail = 'VERIFYEMAIL';
    case VerifyPhoneNumber = 'VERIFYPHONENUMBER';
    case NewMember = 'NEWMEMBER';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
