<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LeaseStatusEnum;
use App\Enums\UnitStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ResolvesReportDateRange;
use App\Models\Unit;
use Carbon\Carbon;

class OccupancyReportController extends Controller
{
    use ResolvesReportDateRange;

    public function index()
    {
        [$startDate, $endDate] = $this->reportDateRange();
        [$reportProperties, $selectedPropertyId] = $this->reportPropertyContext();
        $month = $endDate;
        $units = Unit::query()->with(['building.property', 'leases'])->when($selectedPropertyId, fn ($query) => $query->where('property_id', $selectedPropertyId))->get();
        $totalUnits = $units->count();
        $occupied = $units->where('unit_status', UnitStatusEnum::Occupied)->count();
        $available = $units->where('unit_status', UnitStatusEnum::Available)->count();
        $maintenance = $units->where('unit_status', UnitStatusEnum::Maintenance)->count();

        $statusData = [
            'Occupied' => $occupied,
            'Available' => $available,
            'Maintenance' => $maintenance,
        ];

        $occupancyTrend = collect(range(1, 12))->map(function (int $number) use ($units, $month, $totalUnits): array {
            $point = Carbon::create($month->year, $number, 1);
            $occupiedAtMonth = $units->filter(function (Unit $unit) use ($point): bool {
                return $unit->leases->contains(function ($lease) use ($point): bool {
                    return $lease->start_date?->copy()->startOfMonth()->lte($point->copy()->endOfMonth())
                        && $lease->end_date?->copy()->endOfMonth()->gte($point->copy()->startOfMonth())
                        && $lease->lease_status !== LeaseStatusEnum::TERMINATED;
                });
            })->count();

            return [
                'label' => $point->format('M'),
                'rate' => $totalUnits ? round(($occupiedAtMonth / $totalUnits) * 100, 2) : 0,
            ];
        });

        $unitTypeData = $units->groupBy(fn (Unit $unit) => $unit->unit_type?->label() ?? 'Unspecified')
            ->map(fn ($typeUnits) => [
                'total' => $typeUnits->count(),
                'occupied' => $typeUnits->where('unit_status', UnitStatusEnum::Occupied)->count(),
            ]);

        $buildings = $units->groupBy('building_id')->map(function ($buildingUnits) {
            $building = $buildingUnits->first()->building;
            $total = $buildingUnits->count();
            $occupied = $buildingUnits->where('unit_status', UnitStatusEnum::Occupied)->count();
            $available = $buildingUnits->where('unit_status', UnitStatusEnum::Available)->count();

            return [
                'building' => $building?->name ?? 'Unassigned',
                'property' => $building?->property?->name ?? '—',
                'total' => $total,
                'occupied' => $occupied,
                'available' => $available,
                'rate' => $total ? round(($occupied / $total) * 100) : 0,
            ];
        })->sortBy('building')->values();

        return view('admin.reports.occupancy', compact(
            'month',
            'startDate',
            'endDate',
            'totalUnits',
            'occupied',
            'available',
            'maintenance',
            'statusData',
            'occupancyTrend',
            'unitTypeData',
            'buildings',
            'reportProperties',
            'selectedPropertyId',
        ));
    }
}
