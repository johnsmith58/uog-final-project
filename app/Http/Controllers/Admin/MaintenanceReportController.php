<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MaintenanceRequestPriorityEnum;
use App\Enums\MaintenanceRequestStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ResolvesReportDateRange;
use App\Models\MaintenanceRequest;
use App\Models\Role;

class MaintenanceReportController extends Controller
{
    use ResolvesReportDateRange;

    public function index()
    {
        [$startDate, $endDate] = $this->reportDateRange();
        [$reportProperties, $selectedPropertyId] = $this->reportPropertyContext();

        $requestsQuery = MaintenanceRequest::query()
            ->with(['requestUser.roles', 'assignedUser', 'unit', 'maintenanceRequestCategory'])
            ->whereBetween('request_date', [$startDate, $endDate]);
        $requests = $this->filterByUnitProperty($requestsQuery, $selectedPropertyId)->get();
        $openStatuses = [
            MaintenanceRequestStatusEnum::PENDING,
            MaintenanceRequestStatusEnum::ASSIGNED,
            MaintenanceRequestStatusEnum::IN_PROGRESS,
        ];
        $openRequests = $requests->whereIn('status', $openStatuses);

        $priorityData = collect(MaintenanceRequestPriorityEnum::cases())
            ->mapWithKeys(fn (MaintenanceRequestPriorityEnum $priority) => [
                $priority->label() => $requests->where('priority', $priority)->count(),
            ]);
        $categoryData = $requests->groupBy(fn (MaintenanceRequest $request) => $request->maintenanceRequestCategory?->name ?? 'Other')
            ->map(fn ($categoryRequests) => $categoryRequests->count())
            ->sortDesc();
        $submittedBy = collect([
            'Tenant Submitted' => $requests->filter(fn (MaintenanceRequest $request) => $request->requestUser?->hasRole(Role::$tenant))->count(),
            'Owner Submitted' => $requests->filter(fn (MaintenanceRequest $request) => $request->requestUser?->hasRole(Role::$propertyOwner))->count(),
        ]);

        $monthlyTrend = collect(range(3, 0))->map(function (int $offset) use ($endDate, $requests): array {
            $trendMonth = $endDate->copy()->startOfMonth()->subMonths($offset);

            return [
                'label' => $trendMonth->format('M'),
                'submitted' => $requests->filter(fn (MaintenanceRequest $request) => $request->request_date?->isSameMonth($trendMonth))->count(),
                'completed' => $requests->filter(fn (MaintenanceRequest $request) => $request->completed_date?->isSameMonth($trendMonth))->count(),
            ];
        });
        $requestLogQuery = MaintenanceRequest::query()
            ->with(['requestUser.roles', 'assignedUser', 'unit', 'maintenanceRequestCategory'])
            ->whereBetween('request_date', [$startDate, $endDate]);
        $requestLog = $this->filterByUnitProperty($requestLogQuery, $selectedPropertyId)
            ->latest('request_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.maintenance', compact(
            'startDate',
            'endDate',
            'requests',
            'openRequests',
            'priorityData',
            'categoryData',
            'submittedBy',
            'monthlyTrend',
            'requestLog',
            'reportProperties',
            'selectedPropertyId',
        ));
    }
}
