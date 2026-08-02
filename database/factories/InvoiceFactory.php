<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $payment = Payment::query()
            ->with('charge')
            ->where('status', 'verified')
            ->whereDoesntHave('invoice')
            ->inRandomOrder()
            ->firstOrFail();

        return [
            'invoice_no' => sprintf(
                'INV-%s-%06d',
                now()->format('Ym'),
                fake()->unique()->numberBetween(1, 999999)
            ),
            'payment_id' => $payment->id,
            'user_id' => $payment->user_id,
            'unit_id' => $payment->charge?->unit_id,
            'amount' => $payment->amount,
            'issued_at' => $payment->verified_at ?? now(),
            'invoice_file_path' => 'invoices/' . Str::uuid() . '.pdf',
            'remark' => fake()->optional()->sentence(),
        ];
    }
}
