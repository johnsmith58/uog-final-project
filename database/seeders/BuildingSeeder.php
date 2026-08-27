<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Property;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $buildings = [
            'SC' => [
                ['code' => 'A', 'name' => 'Building A', 'total_floor' => 10, 'units_per_floor' => 8],
                ['code' => 'B', 'name' => 'Building B', 'total_floor' => 12, 'units_per_floor' => 6],
                ['code' => 'C', 'name' => 'Building C', 'total_floor' => 15, 'units_per_floor' => 8],
            ],
            'GC' => [
                ['code' => 'A', 'name' => 'Golden Tower A', 'total_floor' => 8, 'units_per_floor' => 6],
                ['code' => 'B', 'name' => 'Golden Tower B', 'total_floor' => 8, 'units_per_floor' => 6],
            ],
            'MR' => [
                ['code' => 'A', 'name' => 'Riverside Tower', 'total_floor' => 7, 'units_per_floor' => 6],
                ['code' => 'B', 'name' => 'Garden Tower', 'total_floor' => 6, 'units_per_floor' => 6],
            ],
        ];

        foreach ($buildings as $propertyCode => $propertyBuildings) {
            $property = Property::where('code', $propertyCode)->firstOrFail();

            foreach ($propertyBuildings as $building) {
                Building::updateOrCreate(
                    ['property_id' => $property->id, 'code' => $building['code']],
                    $building
                );
            }
        }
    }
}
