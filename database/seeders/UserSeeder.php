<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //office account
        $users = [
            //office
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

            //customer
            'Property Owner',
            'Tenant'
        ];

        foreach($users as $user)
        {
            User::factory()->create([
                "username" => strtolower(str_replace(' ', '_', $user)),
                "password" => Hash::make("password")
            ])->assignRole($user);
        }


        //Property Manager
        // $superAdmin = User::factory()->create([
        //     "username" => "staff_user",
        //     "password" => Hash::make("password")
        // ]);

        // $superAdmin->assignRole('Staff');
    }
}
