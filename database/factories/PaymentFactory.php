<?php

namespace Database\Factories;

use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentMethodTypeEnum;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Charge;

/**
 * @extends Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $charge = Charge::query()
            ->whereIn('status', [
                'pending',
                'partially_paid',
                'overdue',
            ])
            ->inRandomOrder()
            ->firstOrFail();

        $status = fake()->randomElement(PaymentStatusEnum::cases());

        $amount = fake()->randomElement([
            (float) $charge->balance_amount,
            round((float) $charge->balance_amount / 2, 2),
        ]);

        $verifierId = null;
        $verifiedAt = null;

        if ($status === 'verified') {
            $verifierId = User::query()
                ->whereHas('roles', function ($query) {
                    $query->where('name', Role::$propertyManager);
                })
                ->where('id', '!=', $charge->user_id)
                ->inRandomOrder()
                ->value('id');

            $verifiedAt = fake()
                ->dateTimeBetween('-1 month', 'now')
                ->format('Y-m-d H:i:s');
        }

        return [
            'payment_no' => 'PAY-' . now()->format('Ym') . '-' . fake()->unique()->numerify('######'),
            'charge_id' => $charge->id,
            'user_id' => $charge->user_id,
            'amount' => $amount,
            'payment_method_type' => fake()->randomElement(PaymentMethodTypeEnum::cases()),
            'reference_no' => fake()->optional()->bothify('REF-########'),
            'paid_at' => fake()->dateTimeBetween($charge->billing_month, 'now'),
            'status' => $status,
            'verified_by' => $verifierId,
            'verified_at' => $verifiedAt,
            'remark' => fake()->optional()->sentence(),
        ];
    }
}
