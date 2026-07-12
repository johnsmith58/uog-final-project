<?php

declare(strict_types=1);

namespace App\Http\Controllers\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait LogsActivityTrait
{
    public function logger(string $logName, string $desc,string $event, array $properties, bool $status, ?Model $subject, ?Model $causer = null): void
    {
        $causer = null;
        if (Auth::check()) {
            $causer = Auth::user();
        }

        if ($subject) {
            activity($logName)
                ->causedBy($causer)
                ->withProperties([
                    "event" => $properties,
                    "status" => $status ? "success" : "fail"
                ])
                ->performedOn($subject)
                ->event($event)
                ->log($desc);
        } else {
            activity($logName)
                ->causedBy($causer)
                ->withProperties([
                    "event" => $properties,
                    "status" => $status ? "success" : "fail"
                ])
                ->event($event)
                ->log($desc);
        }
    }
}
