<?php

namespace Database\Seeders;

use App\Enums\LeaseStatusEnum;
use App\Enums\UnitStatusEnum;
use App\Models\Lease;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class LeaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = User::role(Role::$tenant)->orderBy('username')->get();

        Unit::query()
            ->where('unit_status', UnitStatusEnum::Occupied->value)
            ->whereHas('unitOwners')
            ->orderBy('code')
            ->get()
            ->each(function (Unit $unit, int $index) use ($tenants): void {
                $tenant = $tenants->get($index % $tenants->count());

                Lease::updateOrCreate(
                    ['unit_id' => $unit->id, 'user_id' => $tenant->id],
                    [
                        'lease_status' => LeaseStatusEnum::ACTIVE->value,
                        'start_date' => now()->subMonths(6)->startOfDay(),
                        'end_date' => now()->addMonths(6)->endOfDay(),
                        'montly_rent_fee' => $unit->monthly_price,
                        'security_deposit_fee' => $unit->monthly_price * 2,
                        'remark' => 'Active sample tenancy.',
                    ]
                );
            });
    }
}
