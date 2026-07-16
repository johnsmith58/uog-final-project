<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            "Property Manager",
            "Assistant Property Manager",
            "Receptionist",
            "Accountant",
            "Maintenance Staff",
            "Security Officer",
            "Cleaner",
            "Customer Service Officer",
            "Technician"
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(['name' => $position]);
        }
    }
}
