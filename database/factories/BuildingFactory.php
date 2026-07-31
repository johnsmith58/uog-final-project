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
        $building = fake()->randomElement(['A', 'B', 'C', 'D']);
        $floor = str_pad((string) fake()->numberBetween(1, 20), 2, '0', STR_PAD_LEFT);
        $unit = str_pad((string) fake()->numberBetween(1, 10), 2, '0', STR_PAD_LEFT);

        return [
            'property_id' => Property::all()->random()->id,
            'code' => "SC-{$building}",
            'name' => fake()->name(),
            'total_floor' => fake()->numberBetween(1, 10),
            'units_per_floor' => fake()->numberBetween(1, 20)
        ];
    }
}
