<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UnitStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ResolvesReportDateRange;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;

class OwnerPortfolioReportController extends Controller
{
    use ResolvesReportDateRange;

    public function index()
    {
        [$startDate, $endDate] = $this->reportDateRange();
        $month = $endDate;
        $relations = [
            'unitOwners.unit.leases',
            'charges' => fn ($query) => $query
                ->whereBetween('billing_month', [$startDate, $endDate])
                ->with('payments'),
        ];
        $owners = User::role(Role::$propertyOwner)
            ->with($relations)
            ->orderBy('name')
            ->get();
        $ownedUnits = $owners->flatMap(fn (User $owner) => $owner->unitOwners->pluck('unit'))
            ->filter()
            ->unique('id')
            ->values();
        $unassignedUnits = Unit::query()->doesntHave('unitOwners')->count();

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
        $ownerRegister = User::role(Role::$propertyOwner)
            ->with($relations)
            ->orderBy('name')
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
        ));
    }
}
