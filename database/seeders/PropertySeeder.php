<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $properties = [
            ['code' => 'SC', 'name' => 'Star City Condo', 'address' => 'Thanlyin, Yangon', 'hotline' => '09 45000 1001', 'email' => 'starcity@example.com', 'office' => 'Main Lobby, Star City Condo'],
            ['code' => 'GC', 'name' => 'Golden City Residence', 'address' => 'Yankin Township, Yangon', 'hotline' => '09 45000 1002', 'email' => 'goldencity@example.com', 'office' => 'Tower A, Ground Floor'],
            ['code' => 'MR', 'name' => 'Mandalay Riverside', 'address' => 'Aungmyaythazan Township, Mandalay', 'hotline' => '09 45000 1003', 'email' => 'riverside@example.com', 'office' => 'Riverside Management Office'],
        ];

        foreach ($properties as $property) {
            Property::updateOrCreate(
                ['code' => $property['code']],
                [...$property, 'hours' => 'Monday-Friday, 09:00-17:00', 'is_active' => true]
            );
        }

        $users = User::whereHas('roles', function ($q) {
            return $q->whereNotIn('name', [Role::$propertyOwner, Role::$tenant]);
        })->get();

        foreach ($users as $user) {
            $user->assigned_property_id = Property::where('code', 'SC')->value('id');
            $user->update();
        }
    }
}
