<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Property;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Property::factory()->count(10)->create();
        Property::create([
            'code' => 'SC',
            'name' => 'Star City Condo',
            'address' => 'Thanlyin, Yangon',
            'is_active' => true,
        ]);

        $users = User::whereHas('roles', function ($q) {
            return $q->whereNotIn('name', [Role::$propertyOwner, Role::$tenant]);
        })->get();

        foreach ($users as $user) {
            $user->assigned_property_id = Property::first()->id;
            $user->update();
        }
    }
}
