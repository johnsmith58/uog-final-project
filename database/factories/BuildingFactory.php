<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Building>
 */
class BuildingFactory extends Factory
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
            'code' => fake()->unique()->word(),
            'name' => fake()->name(),
            'total_floor' => fake()->numberBetween(1, 10),
            'units_per_floor' => fake()->numberBetween(1, 20)
        ];
    }
}
