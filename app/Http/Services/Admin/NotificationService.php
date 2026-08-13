<?php

namespace App\Http\Services\Admin;

use App\Enums\NotificationStatusEnum;
use App\Models\Lease;
use App\Models\Notification;
use App\Models\Role;
use App\Models\UnitOwner;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NotificationService
{
    public function create(array $data, User $sender): string
    {
        $batchId = (string) Str::uuid();
        $isDraft = $data['action'] === 'draft';
        $status = $isDraft ? NotificationStatusEnum::DRAFT : ($data['send_time'] === 'later' ? NotificationStatusEnum::SCHEDULED : NotificationStatusEnum::SENT);
        $sendAt = $data['send_time'] === 'later' ? $data['scheduled_at'] : now();
        $recipients = $isDraft ? collect([null]) : $this->recipients($data);

        DB::transaction(function () use ($data, $sender, $batchId, $status, $sendAt, $recipients): void {
            foreach ($recipients as $recipient) {
                Notification::create([
                    'batch_id' => $batchId,
                    'property_id' => $data['property_id'] ?? null,
                    'title' => $data['title'] ?: 'Untitled notification',
                    'body' => $data['body'] ?? null,
                    'content' => $data['body'] ?? null,
                    'priority' => $data['priority'],
                    'channel' => $data['channel'],
                    'status' => $status,
                    'recipient_label' => $this->recipientLabel($data),
                    'receiverable_type' => $recipient ? User::class : null,
                    'receiverable_id' => $recipient?->id,
                    'senderable_type' => User::class,
                    'senderable_id' => $sender->id,
                    'send_at' => $sendAt,
                    'is_system' => true,
                ]);
            }
        });

        return $batchId;
    }

    private function recipients(array $data): Collection
    {
        $query = User::query()
            ->where('is_active', true)
            ->forProperties(collect([$data['property_id']]));
        $sender = auth()->user();
        if ($sender?->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager])) {
            $query->forProperties($sender->assignedProperties()->pluck('properties.id'));
        }

        return match ($data['recipient_type']) {
            'all_owners' => $query->role(Role::$propertyOwner)->get(),
            'all_tenants' => $query->role(Role::$tenant)->get(),
            'everyone' => $query->role([Role::$propertyOwner, Role::$tenant])->get(),
            'specific_owner' => $query->role(Role::$propertyOwner)->whereIn('id', $data['recipient_ids'] ?? [])->get(),
            'specific_tenant' => $query->role(Role::$tenant)->whereIn('id', $data['recipient_ids'] ?? [])->get(),
            'property' => $query->whereIn('id', $this->propertyUserIds($data['property_id']))->get(),
        };
    }

    private function propertyUserIds(string $propertyId): Collection
    {
        $owners = UnitOwner::where('property_id', $propertyId)->pluck('user_id');
        $tenants = Lease::whereHas('unit', fn ($query) => $query->where('property_id', $propertyId))->pluck('user_id');

        return $owners->merge($tenants)->unique();
    }

    private function recipientLabel(array $data): string
    {
        return match ($data['recipient_type'] ?? null) {
            'all_owners' => 'All Owners', 'all_tenants' => 'All Tenants', 'everyone' => 'Everyone',
            'specific_owner' => 'Selected Owners', 'specific_tenant' => 'Selected Tenants',
            'property' => 'Property residents', default => 'Not selected',
        };
    }
}
