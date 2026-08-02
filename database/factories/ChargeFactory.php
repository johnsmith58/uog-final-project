<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\ChargeStatusEnum;
use App\Enums\ChargeTypeEnum;
use App\Models\UnitOwner;
use App\Models\Unit;

/**
 * @extends Factory<\App\Models\Charge>
 */
class ChargeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $owner = UnitOwner::with('unit')
            ->inRandomOrder()
            ->first();

        $billingMonth = fake()->dateTimeBetween('-6 months', 'now');

        $amount = fake()->randomElement([
            30000,
            50000,
            60000,
            80000,
            100000,
        ]);

        return [
            'user_id' => $owner->user_id,
            'unit_id' => $owner->unit_id,

            'charge_no' => 'CHG-' . now()->format('Ym') . '-' . fake()->unique()->numerify('######'),

            'charge_type' => fake()->randomElement(ChargeTypeEnum::cases()),

            'title' => fake()->randomElement([
                'Monthly Maintenance Fee',
                'Electricity Charge',
                'Parking Fee',
                'Late Payment Penalty',
            ]),
            'description' => fake()->sentence(),
            'billing_month' => $billingMonth->format('Y-m-01'),
            'due_date' => $billingMonth->modify('+10 days')->format('Y-m-d'),

            'amount' => $amount,
            'paid_amount' => 0,
            'balance_amount' => $amount,
            'status' => fake()->randomElement(ChargeStatusEnum::cases())
        ];
    }
}
