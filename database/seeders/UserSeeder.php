<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // office account
        $officeRoles = [
            'System Admin',
            'Property Manager',
            'Assistant Property Manager',
            'Receptionist',
            'Accountant',
            'Maintenance Staff',
            'Security Officer',
            'Cleaner',
            'Customer Service Officer',
            'Technician',
        ];

        foreach ($officeRoles as $index => $role) {
            User::factory()->create([
                'name' => $role,
                'username' => strtolower(str_replace(' ', '_', $role)),
                'password' => Hash::make('password'),
                'profile_img_src' => 'sample/profiles-imgs/profile-'.($index + 1).'.jpg',
            ])->assignRole($role);
        }

        foreach (['Landlord', 'Tenant'] as $roleIndex => $role) {
            for ($account = 1; $account <= 5; $account++) {
                $profileNumber = (($roleIndex * 5 + $account + count($officeRoles) - 1) % 12) + 1;

                User::factory()->create([
                    'name' => $role.' '.$account,
                    'username' => strtolower($role).'_'.$account,
                    'password' => Hash::make('password'),
                    'profile_img_src' => 'sample/profiles-imgs/profile-'.$profileNumber.'.jpg',
                ])->assignRole($role);
            }
        }
    }
}
