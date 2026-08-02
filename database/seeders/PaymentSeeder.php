<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Enums\PaymentMethodTypeEnum;
use Illuminate\Support\Str;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Charge;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $charges = Charge::query()
            ->whereIn('status', [
                'pending',
                'partially_paid',
                'overdue',
            ])
            ->inRandomOrder()
            ->get();

        foreach ($charges as $charge) {
            // Only some charges will have payments.
            if (!fake()->boolean(70)) {
                continue;
            }

            DB::transaction(function () use ($charge) {
                $status = fake()->randomElement([
                    'pending',
                    'verified',
                    'verified',
                    'rejected',
                ]);

                $isFullPayment = fake()->boolean(75);

                $amount = $isFullPayment
                    ? (float) $charge->balance_amount
                    : round((float) $charge->balance_amount / 2, 2);

                $verifiedBy = null;
                $verifiedAt = null;

                if ($status === 'verified') {
                    $verifiedBy = User::query()
                        ->where('id', '!=', $charge->user_id)
                        ->inRandomOrder()
                        ->value('id');

                    $verifiedAt = now();
                }

                Payment::create([
                    'payment_no' => sprintf(
                        'PAY-%s-%06d',
                        now()->format('Ym'),
                        fake()->unique()->numberBetween(1, 999999)
                    ),
                    'charge_id' => $charge->id,
                    'user_id' => $charge->user_id,
                    'amount' => $amount,
                    'payment_method_type' => fake()->randomElement(PaymentMethodTypeEnum::cases()),
                    'reference_no' => fake()->optional()->bothify('REF-########'),
                    'paid_at' => fake()->dateTimeBetween($charge->billing_month, 'now'),
                    'status' => $status,
                    'verified_by' => $verifiedBy,
                    'verified_at' => $verifiedAt,
                    'remark' => fake()->optional()->sentence(),
                ]);

                if ($status !== 'verified') {
                    return;
                }

                $verifiedPaidAmount = $charge->payments()
                    ->where('status', 'verified')
                    ->sum('amount');

                $balanceAmount = max(
                    (float) $charge->amount - $verifiedPaidAmount,
                    0
                );

                $charge->update([
                    'paid_amount' => $verifiedPaidAmount,
                    'balance_amount' => $balanceAmount,
                    'status' => $balanceAmount <= 0
                        ? 'paid'
                        : 'partially_paid',
                ]);
            });
        }
    }
}
