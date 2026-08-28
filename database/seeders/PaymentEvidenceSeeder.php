<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\PaymentEvidence;
use Illuminate\Database\Seeder;

class PaymentEvidenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payments = Payment::query()
            ->with('charge.chargeType')
            ->whereIn('payment_method_type', [
                'bank_transfer',
                'mobile_banking',
                'card',
            ])
            ->get();

        foreach ($payments as $payment) {
            $evidenceCount = $payment->charge?->chargeType?->category === 'Rent'
                ? 1
                : (fake()->boolean(85) ? fake()->numberBetween(1, 2) : 0);

            for ($i = 0; $i < $evidenceCount; $i++) {

                $img = fake()->randomElement([
                    'sample/payment-evidence/payment-evidence-1.jpeg',
                    'sample/payment-evidence/payment-evidence-2.png',
                    'sample/payment-evidence/payment-evidence-3.jpg',
                ]);

                PaymentEvidence::create([
                    'payment_id' => $payment->id,
                    'file_path' => $img,
                    'original_name' => fake()->randomElement([
                        'payment-slip',
                        'bank-receipt',
                        'transfer-confirmation',
                        'mobile-payment-receipt',
                    ]).'.jpeg',
                    'file_size' => fake()->numberBetween(
                        100000,
                        3000000
                    ),
                    'remark' => fake()->optional()->sentence(),
                ]);
            }
        }
    }
}
