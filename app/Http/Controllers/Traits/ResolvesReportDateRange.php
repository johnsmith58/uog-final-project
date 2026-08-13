<?php

namespace App\Http\Controllers\Traits;

use App\Models\Property;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

trait ResolvesReportDateRange
{
    protected function reportPropertyContext(): array
    {
        $user = auth()->user();
        $properties = $user->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager])
            ? $user->assignedProperties()->orderBy('name')->get(['properties.id', 'properties.name'])
            : Property::query()->orderBy('name')->get(['id', 'name']);

        $selectedPropertyId = request()->string('property_id')->toString() ?: null;
        abort_if($selectedPropertyId && ! $properties->contains('id', $selectedPropertyId), 403, 'This property is not available to your account.');

        return [$properties, $selectedPropertyId];
    }

    protected function filterByUnitProperty(Builder $query, ?string $propertyId, string $relation = 'unit'): Builder
    {
        return $query->when($propertyId, fn (Builder $builder) => $builder->whereHas($relation, fn (Builder $unitQuery) => $unitQuery->where('property_id', $propertyId)));
    }

    protected function filterUsersByProperty(Builder $query, ?string $propertyId): Builder
    {
        if ($propertyId) {
            return $query->where(function (Builder $userQuery) use ($propertyId) {
                $userQuery->where('assigned_property_id', $propertyId)
                    ->orWhereHas('unitOwners', fn (Builder $ownerQuery) => $ownerQuery->where('property_id', $propertyId))
                    ->orWhereHas('leases.unit', fn (Builder $leaseQuery) => $leaseQuery->where('property_id', $propertyId));
            });
        }

        if (auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager])) {
            return $query->forProperties(auth()->user()->assignedProperties()->pluck('properties.id'));
        }

        return $query;
    }

    protected function reportDateRange(): array
    {
        $startDate = Carbon::hasFormat((string) request('start_date'), 'Y-m-d')
            ? Carbon::createFromFormat('Y-m-d', request('start_date'))->startOfDay()
            : now()->startOfMonth();
        $endDate = Carbon::hasFormat((string) request('end_date'), 'Y-m-d')
            ? Carbon::createFromFormat('Y-m-d', request('end_date'))->endOfDay()
            : now()->endOfMonth();

        return [$startDate, $endDate->lt($startDate) ? $startDate->copy()->endOfDay() : $endDate];
    }
}
