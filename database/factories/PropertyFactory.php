<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->word(),
            'name' => fake()->name(),
            'address' => fake()->address(),
            'hotline' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'office' => fake()->streetAddress(),
            'hours' => 'Monday–Friday, 09:00–17:00',
            'is_active' => fake()->boolean(),
        ];
    }
}
