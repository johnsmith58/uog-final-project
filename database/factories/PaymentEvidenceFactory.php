<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Payment;

/**
 * @extends Factory<\App\Models\PaymentEvidence>
 */
class PaymentEvidenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $payment = Payment::query()
            ->inRandomOrder()
            ->firstOrFail();

        $extension = fake()->randomElement([
            'jpg',
            'jpeg',
            'png',
            'pdf',
        ]);

        $mimeType = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'pdf' => 'application/pdf',
        };
        $fileName = Str::uuid() . '.' . $extension;

        return [
            'payment_id' => $payment->id,
            'file_path' => 'payment-evidences/' . $fileName,
            'original_name' => fake()->randomElement([
                'payment-slip',
                'bank-receipt',
                'transfer-confirmation',
                'mobile-payment-receipt',
            ]) . '.' . $extension,
            'mime_type' => $mimeType,
            'file_size' => fake()->numberBetween(
                100000,
                3000000
            ),
            'remark' => fake()->optional()->sentence(),
        ];
    }
}
