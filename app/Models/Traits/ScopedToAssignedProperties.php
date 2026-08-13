<?php

namespace App\Models\Traits;

use App\Models\Scopes\AssignedPropertyScope;

trait ScopedToAssignedProperties
{
    public static function bootScopedToAssignedProperties(): void
    {
        static::addGlobalScope(new AssignedPropertyScope);
    }
}
