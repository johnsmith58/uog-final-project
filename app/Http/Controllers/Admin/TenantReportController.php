<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LeaseStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ResolvesReportDateRange;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;

class TenantReportController extends Controller
{
    use ResolvesReportDateRange;

    public function index()
    {
        [$startDate, $endDate] = $this->reportDateRange();
        $month = $endDate;

        $tenants = User::role(Role::$tenant)
            ->with(['leases.unit', 'position'])
            ->orderBy('name')
            ->get();
        $activeLeases = $tenants->flatMap(fn (User $tenant) => $tenant->leases)
            ->where('lease_status', LeaseStatusEnum::ACTIVE);
        $activeTenantCount = $tenants
            ->filter(fn (User $tenant) => $tenant->leases->contains('lease_status', LeaseStatusEnum::ACTIVE))
            ->count();
        $nationalityData = $tenants
            ->groupBy(fn (User $tenant) => $tenant->nationality ?: 'Unspecified')
            ->map(fn ($nationalityTenants) => $nationalityTenants->count())
            ->sortDesc();
        $rentByTenant = $tenants
            ->mapWithKeys(fn (User $tenant) => [
                $tenant->name => (float) $tenant->leases
                    ->where('lease_status', LeaseStatusEnum::ACTIVE)
                    ->sum('montly_rent_fee'),
            ])
            ->filter(fn (float $rent) => $rent > 0);
        $tenantRegister = User::role(Role::$tenant)
            ->with(['leases.unit', 'position'])
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.tenants', compact(
            'month',
            'startDate',
            'endDate',
            'tenants',
            'activeLeases',
            'activeTenantCount',
            'nationalityData',
            'rentByTenant',
            'tenantRegister',
        ));
    }
}
