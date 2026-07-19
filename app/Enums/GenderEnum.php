<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum GenderEnum: string
{
    use EnumLabelTrait;

    case MALE = 'male';
    case FEMALE = 'female';
    case UNSPECIFIED = 'unspecified';
}
