<?php

namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        $data['profile_img_src'] = asset($this->profile_img_src);

        unset($data['plato_id']);
        unset($data['fcm_token']);
        unset($data['device_type']);
        unset($data['app_version']);
        unset($data['is_reg']);
        unset($data['del_options']);

        return $data;
    }
}
