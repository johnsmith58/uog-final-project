<?php

namespace App\Http\Requests\Admin;

use App\Enums\NotificationChannelEnum;
use App\Enums\NotificationPriorityEnum;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create_notification') === true
            && (! $this->filled('property_id') || Property::query()->whereKey($this->property_id)->exists());
    }

    public function rules(): array
    {
        $draft = $this->string('action')->toString() === 'draft';

        return [
            'title' => [$draft ? 'nullable' : 'required', 'string', 'max:255'],
            'body' => [$draft ? 'nullable' : 'required', 'string', 'max:5000'],
            'priority' => ['required', Rule::enum(NotificationPriorityEnum::class)],
            'channel' => ['required', Rule::enum(NotificationChannelEnum::class)],
            'recipient_type' => [$draft ? 'nullable' : 'required', Rule::in(['all_owners', 'all_tenants', 'everyone', 'specific_owner', 'specific_tenant', 'property'])],
            'recipient_ids' => ['nullable', 'required_if:recipient_type,specific_owner,specific_tenant', 'array', 'min:1'],
            'recipient_ids.*' => ['uuid', 'exists:users,id'],
            'property_id' => ['required', 'uuid', 'exists:properties,id'],
            'send_time' => ['required', Rule::in(['now', 'later'])],
            'scheduled_at' => ['nullable', 'required_if:send_time,later', 'date', 'after:now'],
            'action' => ['required', Rule::in(['send', 'draft'])],
        ];
    }
}
