<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class StaffPropertySeeder extends Seeder
{
    public function run(): void
    {
        $propertyIds = Property::query()->orderBy('name')->limit(2)->pluck('id');

        User::role([Role::$propertyManager, Role::$assistantPropertyManager])
            ->each(fn (User $staff) => $staff->assignedProperties()->syncWithoutDetaching($propertyIds));
    }
}
