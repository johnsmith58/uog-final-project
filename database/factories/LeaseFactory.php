<?php

namespace Database\Factories;

use App\Enums\LeaseStatusEnum;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lease>
 */
class LeaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-2 years', 'now');
        $endDate = fake()->dateTimeBetween($startDate, '+2 years');

        return [
            'unit_id' => Unit::all()->random()->id,

            'user_id' => User::whereHas('roles', function ($q) {
                $q->where('name', Role::$tenant);
            })->inRandomOrder()->value('id'),
            
            'lease_status' => fake()->randomElement(LeaseStatusEnum::cases()),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'montly_rent_fee' => fake()->numberBetween(2000, 5000),
            'security_deposit_fee' => fake()->numberBetween(10000, 20000),
            'remark' => fake()->sentence()
        ];
    }
}
