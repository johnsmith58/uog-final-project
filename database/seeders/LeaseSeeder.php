<?php

namespace Database\Seeders;

use App\Enums\UnitStatusEnum;
use App\Enums\LeaseStatusEnum;
use App\Models\Lease;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $propertyOwners = User::whereHas('roles', function($q){
            return $q->where('name', Role::$propertyOwner);
        })->get();

        foreach($propertyOwners as $propertyOwner)
        {
            foreach($propertyOwner->ownedUnits as $unit)
            {
                if($unit->unit_status->value == UnitStatusEnum::Occupied->value)
                {
                    Lease::factory()->create([
                        'unit_id' => $unit->id,
                        'lease_status' => LeaseStatusEnum::ACTIVE->value,
                    ]);
                }
            }
        }
    }
}
