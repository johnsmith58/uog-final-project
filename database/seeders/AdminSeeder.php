<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //super admin
        $superAdmin = Admin::factory()->create([
            "email" => "laramaster@visibleone.com",
            "password" => Hash::make("LaraTe@m")
        ]);

        $superAdmin->assignRole('System Admin');

        //staff admin
        $superAdmin = Admin::factory()->create([
            "email" => "test@example.com",
            "password" => Hash::make("LaraTe@m")
        ]);

        $superAdmin->assignRole('Staff');
    }
}
