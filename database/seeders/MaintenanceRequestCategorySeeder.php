<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\MaintenanceRequestCategory;
use Illuminate\Database\Seeder;

class MaintenanceRequestCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Plumbing',
            'Electrical',
            'Air Conditioner',
            'Internet / TV',
            'Appliance',
            'Door & Window',
            'Lock & Key',
            'Painting',
            'Cleaning',
            'Pest Control',
            'Flooring',
            'Ceiling & Wall',
            'Lighting',
            'Furniture',
            'Security',
            'Common Area',
            'Parking',
            'Elevator',
            'Fire Safety',
            'Other',
        ];

        foreach ($categories as $category) {
            MaintenanceRequestCategory::create([
                'name' => $category,
                'is_active' => true
            ]);
        }
    }
}
