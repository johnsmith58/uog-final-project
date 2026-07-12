<?php

namespace App\Http\Resources\API\Notification;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $meta_data = $this->meta_data != null ? json_decode($this->meta_data, true) : ['click_action' => null, 'action_id' => null];

        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'body' => $this->body,

            'send_at' => $this->send_at,
            'read_at' => $this->read_at,
            'is_system' => $this->is_system,
            // 'meta_data' => json_decode($this->meta_data, true),

            'click_action' => $meta_data['click_action'],
            'action_id' => $this->is_system == true ? $this->id : $meta_data['action_id'],

            'modelable_type' => $this->modelable_type,
            'modelable' => $this->modelable,
            'senderable' => $this->senderable,
        ];
    }
}
