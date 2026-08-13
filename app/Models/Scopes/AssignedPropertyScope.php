<?php

namespace App\Models\Scopes;

use App\Models\Building;
use App\Models\Charge;
use App\Models\ChargeType;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Role;
use App\Models\Unit;
use App\Models\UnitOwner;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class AssignedPropertyScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();
        if (! $user?->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager])) {
            return;
        }

        $propertyIds = $user->assignedProperties()->pluck('properties.id');

        match (true) {
            $model instanceof Property => $builder->whereKey($propertyIds),
            $model instanceof Building, $model instanceof Unit, $model instanceof UnitOwner => $builder->whereIn($model->qualifyColumn('property_id'), $propertyIds),
            $model instanceof ChargeType, $model instanceof Notification => $builder->where(fn (Builder $query) => $query->whereIn($model->qualifyColumn('property_id'), $propertyIds)->orWhereNull($model->qualifyColumn('property_id'))),
            $model instanceof Lease, $model instanceof MaintenanceRequest, $model instanceof Charge, $model instanceof Invoice => $builder->whereHas('unit', fn (Builder $query) => $query->whereIn('property_id', $propertyIds)),
            $model instanceof Payment => $builder->whereHas('charge.unit', fn (Builder $query) => $query->whereIn('property_id', $propertyIds)),
            default => null,
        };
    }
}
