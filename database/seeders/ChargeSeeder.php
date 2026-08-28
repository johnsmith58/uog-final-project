<?php

namespace Database\Seeders;

use App\Enums\ChargeStatusEnum;
use App\Models\Charge;
use App\Models\ChargeType;
use App\Models\Lease;
use App\Models\UnitOwner;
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
                    'charge_type_id' => ChargeType::query()->where('category', 'Maintenance')->value('id'),
                    'title' => $month->format('F Y').' Maintenance Fee',
                    'description' => 'Monthly maintenance fee',
                    'billing_month' => $month,
                    'due_date' => $month->copy()->addDays(10),
                    'amount' => $amount,
                    'paid_amount' => 0,
                    'balance_amount' => $amount,
                    'status' => fake()->randomElement(ChargeStatusEnum::cases()),
                ]);
            }
        }

        $rentChargeTypeId = ChargeType::query()->where('category', 'Rent')->value('id');

        Lease::with('unit')
            ->where('lease_status', 'active')
            ->get()
            ->each(function (Lease $lease) use ($months, $rentChargeTypeId): void {
                for ($i = 0; $i < $months; $i++) {
                    $month = now()->copy()->subMonths($i)->startOfMonth();
                    $amount = (float) $lease->montly_rent_fee;

                    Charge::create([
                        'user_id' => $lease->user_id,
                        'unit_id' => $lease->unit_id,
                        'charge_no' => sprintf(
                            'RENT-%s-%s',
                            $month->format('Ym'),
                            $lease->unit->code
                        ),
                        'charge_type_id' => $rentChargeTypeId,
                        'title' => $month->format('F Y').' Monthly Rent',
                        'description' => 'Monthly rent for unit '.$lease->unit->code,
                        'billing_month' => $month,
                        'due_date' => $month->copy()->addDays(5),
                        'amount' => $amount,
                        'paid_amount' => 0,
                        'balance_amount' => $amount,
                        'status' => $i === 0
                            ? ChargeStatusEnum::PENDING->value
                            : ChargeStatusEnum::OVERDUE->value,
                    ]);
                }
            });
    }
}
