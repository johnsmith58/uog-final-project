<?php

namespace Database\Seeders;

use App\Models\Charge;
use App\Enums\ChargeStatusEnum;
use Illuminate\Support\Str;
use App\Models\UnitOwner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChargeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $months = 6;

        foreach (UnitOwner::all() as $owner) {

            for ($i = 0; $i < $months; $i++) {

                $month = now()
                    ->copy()
                    ->subMonths($i)
                    ->startOfMonth();

                $amount = fake()->randomElement([
                    50000,
                    60000,
                    70000,
                    80000,
                ]);

                Charge::create([
                    'user_id' => $owner->user_id,
                    'unit_id' => $owner->unit_id,
                    'charge_no' => sprintf(
                        'CHG-%s-%06d',
                        $month->format('Ym'),
                        fake()->unique()->numberBetween(1, 999999)
                    ),
                    'charge_type' => 'maintenance_fee',
                    'title' => $month->format('F Y') . ' Maintenance Fee',
                    'description' => 'Monthly maintenance fee',
                    'billing_month' => $month,
                    'due_date' => $month->copy()->addDays(10),
                    'amount' => $amount,
                    'paid_amount' => 0,
                    'balance_amount' => $amount,
                    'status' => fake()->randomElement(ChargeStatusEnum::cases())
                ]);
            }
        }
    }
}
