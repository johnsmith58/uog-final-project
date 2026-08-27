<?php

namespace Database\Seeders;

use App\Enums\UnitStatusEnum;
use App\Models\Property;
use App\Models\Role;
use App\Models\UnitOwner;
use App\Models\User;
use Illuminate\Database\Seeder;

class UnitOwnerSeeder extends Seeder
{
    public function run(): void
    {
        $landlords = User::role(Role::$propertyOwner)->orderBy('username')->get();

        $units = Property::with(['units' => fn ($query) => $query->orderBy('code')])
            ->orderBy('code')
            ->get()
            ->flatMap(fn (Property $property) => $property->units->take(4))
            ->take($landlords->count() * 2)
            ->values();

        $units->each(function ($unit, int $index) use ($landlords): void {
            $landlord = $landlords->get(intdiv($index, 2));

            $unit->update(['unit_status' => UnitStatusEnum::Occupied->value]);

            UnitOwner::updateOrCreate(
                ['unit_id' => $unit->id, 'user_id' => $landlord->id],
                [
                    'property_id' => $unit->property_id,
                    'building_id' => $unit->building_id,
                    'ownership_document' => null,
                    'ownership_date' => now()->subYears(2)->toDateString(),
                    'remark' => 'Sample ownership record.',
                ]
            );
        });
    }
}
