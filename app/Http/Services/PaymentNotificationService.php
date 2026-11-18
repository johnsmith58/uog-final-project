<?php

namespace App\Http\Services;

use App\Enums\NotificationChannelEnum;
use App\Enums\NotificationPriorityEnum;
use App\Enums\NotificationStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Models\Charge;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PaymentNotificationService
{
    public function __construct(private readonly RentPaymentReviewRoutingService $rentPaymentRouting) {}

    public function notifyPaymentSubmitted(Payment $payment, User $submitter): void
    {
        $payment->loadMissing('charge.chargeType', 'charge.unit.property');
        $reviewers = $payment->charge?->chargeType?->category === 'Rent'
            ? $this->rentPaymentRouting->reviewersFor($payment)
            : $this->propertyManagersFor($payment->charge?->unit?->property_id);

        $unit = $payment->charge?->unit;
        $this->notifyUsers(
            $reviewers->where('id', '!=', $submitter->id),
            $submitter,
            $payment,
            $unit?->property_id,
            'Payment evidence awaiting review',
            $submitter->name.' submitted payment evidence for unit '.($unit?->code ?? '—').'.',
            [
                'payment_id' => $payment->id,
                'charge_id' => $payment->charge_id,
                'unit_id' => $unit?->id,
                'review_route' => $payment->charge?->chargeType?->category === 'Rent'
                    && $reviewers->contains(fn (User $user) => $user->hasRole(Role::$propertyOwner))
                    ? 'owner.rent-payments'
                    : 'admin.payment-review.index',
            ],
        );
    }

    public function notifyPaymentReviewed(Payment $payment, User $reviewer): void
    {
        $payment->loadMissing('user', 'charge.unit');
        $submitter = $payment->user;

        if (! $submitter || $submitter->is($reviewer)) {
            return;
        }

        $verified = $payment->status === PaymentStatusEnum::VERIFIED;
        $status = $verified ? 'verified' : 'rejected';
        $this->notifyUsers(
            collect([$submitter]),
            $reviewer,
            $payment,
            $payment->charge?->unit?->property_id,
            'Payment '.$status,
            'Your payment for unit '.($payment->charge?->unit?->code ?? '—').' was '.$status.' by '.$reviewer->name.'.',
            [
                'payment_id' => $payment->id,
                'charge_id' => $payment->charge_id,
                'unit_id' => $payment->charge?->unit_id,
                'payment_status' => $payment->status->value,
            ],
            $verified ? NotificationPriorityEnum::INFO : NotificationPriorityEnum::WARNING,
        );
    }

    public function notifyChargeCreated(Charge $charge, ?User $creator): void
    {
        $charge->loadMissing('user', 'unit');
        $payer = $charge->user;

        if (! $payer) {
            return;
        }

        $this->notifyUsers(
            collect([$payer]),
            $creator,
            $charge,
            $charge->unit?->property_id,
            'New charge generated',
            $charge->title.' of '.number_format((float) $charge->amount, 2).' '.config('system.currency').' was generated for unit '.($charge->unit?->code ?? '—').'.',
            ['charge_id' => $charge->id, 'unit_id' => $charge->unit_id, 'route' => $payer->hasRole(Role::$tenant) ? 'tenant.dashboard' : 'owner.charges'],
            NotificationPriorityEnum::REMINDER,
        );
    }

    private function propertyManagersFor(?string $propertyId): Collection
    {
        if (! $propertyId) {
            return collect();
        }

        return User::role([Role::$propertyManager, Role::$assistantPropertyManager])
            ->where('is_active', true)
            ->whereHas('assignedProperties', fn ($query) => $query->whereKey($propertyId))
            ->get();
    }

    private function notifyUsers(
        Collection $recipients,
        ?User $sender,
        Payment|Charge $subject,
        ?string $propertyId,
        string $title,
        string $body,
        array $metaData,
        NotificationPriorityEnum $priority = NotificationPriorityEnum::REMINDER,
    ): void {
        $batchId = (string) Str::uuid();

        foreach ($recipients->unique('id') as $recipient) {
            Notification::create([
                'batch_id' => $batchId,
                'property_id' => $propertyId,
                'title' => $title,
                'body' => $body,
                'content' => $body,
                'priority' => $priority,
                'channel' => NotificationChannelEnum::IN_APP,
                'status' => NotificationStatusEnum::SENT,
                'recipient_label' => $recipient->name,
                'modelable_type' => $subject::class,
                'modelable_id' => $subject->id,
                'receiverable_type' => User::class,
                'receiverable_id' => $recipient->id,
                'senderable_type' => $sender ? User::class : null,
                'senderable_id' => $sender?->id,
                'send_at' => now(),
                'is_system' => true,
                'meta_data' => $metaData,
            ]);
        }
    }
}
