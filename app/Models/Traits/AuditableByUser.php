<?php

namespace App\Models\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

trait AuditableByUser
{
    protected static function bootAuditableByUser(): void
    {
        static::creating(function ($model) {
            if (! static::hasAuditColumns($model)) {
                return;
            }

            if (Auth::check()) {
                if (empty($model->created_by)) {
                    $model->created_by = Auth::id();
                }
                if (empty($model->updated_by)) {
                    $model->updated_by = Auth::id();
                }
            }
        });

        static::updating(function ($model) {
            if (! static::hasAuditColumns($model)) {
                return;
            }

            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }

    protected static function hasAuditColumns(Model $model): bool
    {
        try {
            return Schema::hasColumn($model->getTable(), 'created_by')
                || Schema::hasColumn($model->getTable(), 'updated_by');
        } catch (\Throwable $exception) {
            return false;
        }
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
