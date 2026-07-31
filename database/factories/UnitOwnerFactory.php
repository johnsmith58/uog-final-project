<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\Property;
use App\Models\Building;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UnitOwner>
 */
class UnitOwnerFactory extends Factory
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
            'unit_id' => Unit::all()->random()->id,

            'user_id' => User::whereHas('roles', function ($q) {
                $q->where('name', Role::$propertyOwner);
            })->inRandomOrder()->value('id'),

            'ownership_document' => 'ownership-documents/' . fake()->uuid() . '.pdf',
            'ownership_date' => fake()->date(),
            'remark' => fake()->sentence(),
        ];
    }
}
