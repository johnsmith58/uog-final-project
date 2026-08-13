<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LeaseStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ResolvesReportDateRange;
use App\Models\Lease;

class LeaseReportController extends Controller
{
    use ResolvesReportDateRange;

    public function index()
    {
        [$startDate, $endDate] = $this->reportDateRange();
        [$reportProperties, $selectedPropertyId] = $this->reportPropertyContext();
        $month = $endDate;
        $asOfDate = $endDate;

        $leasesQuery = Lease::query()->with(['tenant', 'unit'])->whereDate('start_date', '<=', $endDate)->whereDate('end_date', '>=', $startDate);
        $leases = $this->filterByUnitProperty($leasesQuery, $selectedPropertyId)->get();
        $activeLeases = $leases->where('lease_status', LeaseStatusEnum::ACTIVE);

        $statusData = collect(LeaseStatusEnum::cases())
            ->mapWithKeys(fn (LeaseStatusEnum $status) => [
                $status->label() => $leases->where('lease_status', $status)->count(),
            ]);

        $expiryPipeline = collect([
            '≤ 30 days' => [0, 30],
            '31–60 days' => [31, 60],
            '61–90 days' => [61, 90],
            '> 90 days' => [91, null],
        ])->map(function (array $range) use ($activeLeases, $asOfDate): int {
            return $activeLeases->filter(function (Lease $lease) use ($range, $asOfDate): bool {
                if (! $lease->end_date) {
                    return false;
                }

                $daysLeft = $asOfDate->diffInDays($lease->end_date, false);

                return $daysLeft >= $range[0]
                    && ($range[1] === null || $daysLeft <= $range[1]);
            })->count();
        });

        $registerQuery = Lease::query()
            ->with(['tenant', 'unit'])
            ->whereDate('start_date', '<=', $endDate)->whereDate('end_date', '>=', $startDate);
        $registerLeases = $this->filterByUnitProperty($registerQuery, $selectedPropertyId)
            ->orderBy('end_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.lease', [
            'month' => $month,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'asOfDate' => $asOfDate,
            'activeLeases' => $activeLeases,
            'statusData' => $statusData,
            'expiryPipeline' => $expiryPipeline,
            'registerLeases' => $registerLeases,
            'reportProperties' => $reportProperties,
            'selectedPropertyId' => $selectedPropertyId,
        ]);
    }
}
