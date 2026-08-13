<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UnitStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ResolvesReportDateRange;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;

class OwnerPortfolioReportController extends Controller
{
    use ResolvesReportDateRange;

    public function index()
    {
        [$startDate, $endDate] = $this->reportDateRange();
        [$reportProperties, $selectedPropertyId] = $this->reportPropertyContext();
        $month = $endDate;
        $relations = [
            'unitOwners' => fn ($query) => $query->when($selectedPropertyId, fn ($ownerQuery) => $ownerQuery->where('property_id', $selectedPropertyId))->with('unit.leases'),
            'charges' => fn ($query) => $query
                ->when($selectedPropertyId, fn ($chargeQuery) => $chargeQuery->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))
                ->whereBetween('billing_month', [$startDate, $endDate])
                ->with('payments'),
        ];
        $ownersQuery = User::role(Role::$propertyOwner)
            ->with($relations)
            ->orderBy('name');
        $owners = $this->filterUsersByProperty($ownersQuery, $selectedPropertyId)->get();
        $ownedUnits = $owners->flatMap(fn (User $owner) => $owner->unitOwners->pluck('unit'))
            ->filter()
            ->unique('id')
            ->values();
        $unassignedUnits = Unit::query()->when($selectedPropertyId, fn ($query) => $query->where('property_id', $selectedPropertyId))->doesntHave('unitOwners')->count();

        $unitsPerOwner = $owners->mapWithKeys(fn (User $owner) => [
            $owner->name => $owner->unitOwners->pluck('unit_id')->unique()->count(),
        ]);
        $occupancyPerOwner = $owners->mapWithKeys(function (User $owner): array {
            $units = $owner->unitOwners->pluck('unit')->filter();

            return [$owner->name => [
                'total' => $units->unique('id')->count(),
                'occupied' => $units->where('unit_status', UnitStatusEnum::Occupied)->unique('id')->count(),
            ]];
        });
        $ownerRegisterQuery = User::role(Role::$propertyOwner)
            ->with($relations)
            ->orderBy('name');
        $ownerRegister = $this->filterUsersByProperty($ownerRegisterQuery, $selectedPropertyId)
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.owner-portfolio', compact(
            'month',
            'startDate',
            'endDate',
            'owners',
            'ownedUnits',
            'unassignedUnits',
            'unitsPerOwner',
            'occupancyPerOwner',
            'ownerRegister',
            'reportProperties',
            'selectedPropertyId',
        ));
    }
}
