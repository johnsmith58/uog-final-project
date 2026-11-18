<?php

namespace App\Http\Services\Admin;

use App\Enums\ChargeAppliesToEnum;
use App\Enums\ChargeBasisEnum;
use App\Enums\ChargeFrequencyEnum;
use App\Enums\ChargeStatusEnum;
use App\Http\Services\PaymentNotificationService;
use App\Models\Charge;
use App\Models\ChargeType;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ChargeGenerationService
{
    public function __construct(private readonly PaymentNotificationService $notificationService) {}

    public function generate(string $billingMonth, array $chargeTypeIds, array $target = []): int
    {
        return DB::transaction(function () use ($billingMonth, $chargeTypeIds, $target): int {
            $period = Carbon::createFromFormat('Y-m', $billingMonth)->startOfMonth();
            $types = ChargeType::query()->where('is_active', true)->whereIn('id', $chargeTypeIds)->get();
            $applyType = ChargeAppliesToEnum::from($target['apply_type']);
            $units = Unit::query()
                ->where('property_id', $target['property_id'])
                ->when($applyType === ChargeAppliesToEnum::BUILDING, fn ($query) => $query->where('building_id', $target['building_id']))
                ->when($applyType === ChargeAppliesToEnum::SELECTED_UNITS, fn ($query) => $query->whereKey($target['unit_id']))
                ->with([
                    'unitOwners',
                    'activeLeases' => fn ($query) => $query
                        ->whereDate('start_date', '<=', $period->copy()->endOfMonth())
                        ->whereDate('end_date', '>=', $period)
                        ->orderByDesc('start_date'),
                ])
                ->get();
            $createdCount = 0;

            foreach ($types as $type) {
                foreach ($units as $unit) {
                    $lease = $type->category === 'Rent' && $type->frequency === ChargeFrequencyEnum::MONTHLY
                        ? $unit->activeLeases->first()
                        : null;
                    $payerIds = $lease
                        ? collect([$lease->user_id])
                        : $unit->unitOwners->pluck('user_id')->unique();

                    foreach ($payerIds as $payerId) {
                        $exists = Charge::query()
                            ->where('charge_type_id', $type->id)
                            ->where('unit_id', $unit->id)
                            ->where('user_id', $payerId)
                            ->whereDate('billing_month', $period)
                            ->exists();

                        if ($exists) {
                            continue;
                        }

                        $amount = round((float) ($target['override_amount'] ?? $lease?->montly_rent_fee
                            ?? $this->calculateAmount($type, $unit->area)), 2);

                        if (! is_finite($amount) || $amount <= 0) {
                            throw ValidationException::withMessages([
                                'override_amount' => 'The amount for '.$type->name.' on unit '.$unit->code.' must be greater than zero. Enter an override amount or update the lease or charge type amount.',
                            ]);
                        }

                        $charge = Charge::create([
                            'user_id' => $payerId,
                            'unit_id' => $unit->id,
                            'charge_type_id' => $type->id,
                            'charge_no' => 'CHG-'.$period->format('Ym').'-'.strtoupper(Str::random(8)),
                            'title' => $period->format('F Y').' '.$type->name,
                            'description' => trim(
                                $type->name.' for '.$period->format('F Y').' for unit '.$unit->code.'. '
                                .($type->description ?? '')
                            ),
                            'billing_month' => $period,
                            'due_date' => $period->copy()->addDays(9),
                            'amount' => $amount,
                            'paid_amount' => 0,
                            'balance_amount' => $amount,
                            'status' => ChargeStatusEnum::PENDING,
                        ]);

                        $this->notificationService->notifyChargeCreated($charge, Auth::user());

                        $createdCount++;
                    }
                }
            }

            return $createdCount;
        });
    }

    private function calculateAmount(ChargeType $chargeType, ?float $area): float
    {
        return match ($chargeType->basis) {
            ChargeBasisEnum::PER_SQUARE_METER => (float) $chargeType->amount * (float) $area,
            default => (float) $chargeType->amount,
        };
    }
}
