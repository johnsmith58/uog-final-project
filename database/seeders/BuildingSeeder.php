<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Property;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Building::factory()->count(10)->create();

        $property = Property::where('code', 'SC')->firstOrFail();

        $buildings = [
            [
                'code' => 'A',
                'name' => 'Building A',
                'total_floor' => 10,
                'units_per_floor' => 8,
            ],
            [
                'code' => 'B',
                'name' => 'Building B',
                'total_floor' => 12,
                'units_per_floor' => 6,
            ],
            [
                'code' => 'C',
                'name' => 'Building C',
                'total_floor' => 15,
                'units_per_floor' => 8,
            ],
        ];

        foreach ($buildings as $building) {
            Building::create([
                'property_id' => $property->id,
                ...$building,
            ]);
        }
    }
}
