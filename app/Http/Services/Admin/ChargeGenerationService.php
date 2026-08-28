<?php

namespace App\Http\Services\Admin;

use App\Enums\ChargeAppliesToEnum;
use App\Enums\ChargeBasisEnum;
use App\Enums\ChargeStatusEnum;
use App\Http\Services\PaymentNotificationService;
use App\Models\Charge;
use App\Models\ChargeType;
use App\Models\UnitOwner;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChargeGenerationService
{
    public function __construct(private readonly PaymentNotificationService $notificationService) {}

    public function generate(string $billingMonth, array $chargeTypeIds, array $target = []): int
    {
        return DB::transaction(function () use ($billingMonth, $chargeTypeIds, $target): int {
            $period = Carbon::createFromFormat('Y-m', $billingMonth)->startOfMonth();
            $types = ChargeType::query()->where('is_active', true)->whereIn('id', $chargeTypeIds)->get();
            $owners = UnitOwner::query()->with('unit')->get();
            $applyType = ChargeAppliesToEnum::from($target['apply_type']);
            $createdCount = 0;

            foreach ($types as $type) {
                $eligibleOwners = match ($applyType) {
                    ChargeAppliesToEnum::ALL_UNITS => $owners->where('property_id', $target['property_id'] ?? null),
                    ChargeAppliesToEnum::BUILDING => $owners->where('building_id', $target['building_id'] ?? null),
                    ChargeAppliesToEnum::SELECTED_UNITS => $owners->where('unit_id', $target['unit_id'] ?? null),
                };
                foreach ($eligibleOwners as $owner) {
                    if (! $owner->unit) {
                        continue;
                    }

                    $exists = Charge::query()
                        ->where('charge_type_id', $type->id)
                        ->where('unit_id', $owner->unit_id)
                        ->where('user_id', $owner->user_id)
                        ->whereDate('billing_month', $period)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    $amount = $this->calculateAmount($type, $owner->unit->area);

                    $charge = Charge::create([
                        'user_id' => $owner->user_id,
                        'unit_id' => $owner->unit_id,
                        'charge_type_id' => $type->id,
                        'charge_no' => 'CHG-'.$period->format('Ym').'-'.strtoupper(Str::random(8)),
                        'title' => $type->name,
                        'description' => $type->description,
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
