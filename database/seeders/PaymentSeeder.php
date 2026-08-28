<?php

namespace Database\Seeders;

use App\Enums\PaymentMethodTypeEnum;
use App\Models\Charge;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $charges = Charge::query()
            ->with('chargeType')
            ->whereIn('status', [
                'pending',
                'partially_paid',
                'overdue',
            ])
            ->inRandomOrder()
            ->get();

        foreach ($charges as $charge) {
            $isRentPayment = $charge->chargeType?->category === 'Rent';

            // Every tenant submits rent; other sample charges are less predictable.
            if (! $isRentPayment && ! fake()->boolean(70)) {
                continue;
            }

            DB::transaction(function () use ($charge, $isRentPayment) {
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
                    'payment_method_type' => $isRentPayment
                        ? PaymentMethodTypeEnum::MOBILE_BANKING->value
                        : fake()->randomElement(PaymentMethodTypeEnum::cases()),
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
