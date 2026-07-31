<?php

namespace Database\Factories;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use App\Models\Building;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $building = fake()->randomElement(['A', 'B', 'C', 'D']);
        $floor = str_pad((string) fake()->numberBetween(1, 20), 2, '0', STR_PAD_LEFT);
        $unit = str_pad((string) fake()->numberBetween(1, 10), 2, '0', STR_PAD_LEFT);

        return [
            'property_id' => Property::all()->random()->id,
            'building_id' => Building::all()->random()->id,
            'code' => "SC-{$building}-{$floor}{$unit}",
            'floor' => $floor,
            'unit_type' => fake()->randomElement(UnitTypeEnum::cases()),
            'area' => fake()->numberBetween(1, 20),
            'unit_status' => fake()->randomElement(UnitStatusEnum::cases()),
            'monthly_price' => fake()->numberBetween(10000, 20000)
        ];
    }
}
