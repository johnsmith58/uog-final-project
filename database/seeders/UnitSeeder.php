<?php

namespace Database\Seeders;

use App\Enums\UnitStatusEnum;
use App\Models\Building;
use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Unit::factory()->count(10)->create();

        $buildings = Building::with('property')->get();

        foreach ($buildings as $building) {
            for ($floor = 1; $floor <= $building->total_floor; $floor++) {
                for ($room = 1; $room <= $building->units_per_floor; $room++) {
                    $unitType = fake()->randomElement([
                        'studio',
                        'one_bedroom',
                        'two_bedroom',
                        'three_bedroom',
                    ]);

                    Unit::create([
                        'property_id' => $building->property_id,
                        'building_id' => $building->id,

                        'code' => sprintf(
                            '%s-%s-%02d%02d',
                            $building->property->code,
                            $building->code,
                            $floor,
                            $room
                        ),

                        'floor' => $floor,
                        'unit_type' => $unitType,
                        'area' => fake()->randomFloat(2, 500, 1800),

                        'unit_status' => fake()
                            ->randomElement(UnitStatusEnum::cases())
                            ->value,

                        'monthly_price' => fake()
                            ->numberBetween(300000, 1500000),
                    ]);
                }
            }
        }
    }
}
