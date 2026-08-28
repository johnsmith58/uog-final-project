<?php

namespace App\Http\Services;

use App\Enums\NotificationChannelEnum;
use App\Enums\NotificationPriorityEnum;
use App\Enums\NotificationStatusEnum;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class RentPaymentReviewRoutingService
{
    public function reviewersFor(Payment $payment): Collection
    {
        $payment->loadMissing('charge.unit.unitOwners');
        $unit = $payment->charge?->unit;

        if (! $unit) {
            return collect();
        }

        $ownerIds = $unit->unitOwners->pluck('user_id')->filter()->unique();

        if ($ownerIds->isNotEmpty()) {
            return User::query()
                ->whereIn('id', $ownerIds)
                ->where('is_active', true)
                ->get();
        }

        return User::role([Role::$propertyManager, Role::$assistantPropertyManager])
            ->where('is_active', true)
            ->whereHas('assignedProperties', fn ($query) => $query->whereKey($unit->property_id))
            ->get();
    }

    public function canReview(User $reviewer, Payment $payment): bool
    {
        $payment->loadMissing('charge.chargeType');

        if ($payment->charge?->chargeType?->category !== 'Rent') {
            return true;
        }

        return $this->reviewersFor($payment)->contains('id', $reviewer->id);
    }

    public function notifyReviewers(Payment $payment, User $tenant): void
    {
        $payment->loadMissing('charge.unit.property');
        $reviewers = $this->reviewersFor($payment);
        $batchId = (string) Str::uuid();
        $unit = $payment->charge?->unit;

        foreach ($reviewers as $reviewer) {
            Notification::create([
                'batch_id' => $batchId,
                'property_id' => $unit?->property_id,
                'title' => 'Monthly rent payment awaiting review',
                'body' => $tenant->name.' submitted payment evidence for unit '.$unit?->code.'.',
                'content' => $tenant->name.' submitted payment evidence for unit '.$unit?->code.'.',
                'priority' => NotificationPriorityEnum::REMINDER,
                'channel' => NotificationChannelEnum::IN_APP,
                'status' => NotificationStatusEnum::SENT,
                'recipient_label' => $reviewer->name,
                'modelable_type' => Payment::class,
                'modelable_id' => $payment->id,
                'receiverable_type' => User::class,
                'receiverable_id' => $reviewer->id,
                'senderable_type' => User::class,
                'senderable_id' => $tenant->id,
                'send_at' => now(),
                'is_system' => true,
                'meta_data' => [
                    'payment_id' => $payment->id,
                    'charge_id' => $payment->charge_id,
                    'unit_id' => $unit?->id,
                    'review_route' => $reviewer->hasRole(Role::$propertyOwner)
                        ? 'owner.rent-payments'
                        : 'admin.payment-review.index',
                ],
            ]);
        }
    }
}
