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
        return [
            'property_id' => Property::all()->random()->id,
            'building_id' => Building::all()->random()->id,
            'code' => fake()->unique()->word(),
            'floor' => fake()->numberBetween(1, 10),
            'unit_type' => UnitTypeEnum::Studio,
            'area' => fake()->numberBetween(1, 20),
            'unit_status' => UnitStatusEnum::Available
        ];
    }
}
