<?php

namespace App\Enums;

use App\Enums\Traits\EnumLabelTrait;

enum EmploymentTypeEnum: string
{
    use EnumLabelTrait;

    case FULL_TIME = 'full_time';
    case PART_TIME = 'part_time';
    case CONTRACT = 'contract';
    case TEMPORARY = 'temporary';
    case INTERN = 'intern';
}
