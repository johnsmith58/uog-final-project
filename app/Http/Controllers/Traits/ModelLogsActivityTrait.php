<?php

declare(strict_types=1);

namespace App\Http\Controllers\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

trait ModelLogsActivityTrait
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName(class_basename($this))
            ->logExcept(['updated_at'])
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(function (string $eventName) {
                $causer = Auth::user();
                $attribute = $this->getLogDescriptionAttribute(); // Call the method defined in the model
                $modelName = class_basename($this); // Get the model name dynamically
                if ($causer) {
                    $causerType = class_basename($causer); // Get the causer type (model name)
                    $causerName = $causer->name;
                    return "$modelName $eventName by $causerType [$causerName] with $attribute";
                }
                return "$modelName $eventName with $attribute";
            });
    }

    abstract public function getLogDescriptionAttribute(): string;
}
