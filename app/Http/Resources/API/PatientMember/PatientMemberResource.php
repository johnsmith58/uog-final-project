<?php

namespace App\Http\Resources\API\PatientMember;

use App\Http\Resources\API\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientMemberResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'member_id' => $this->member_id,
            'member' => new UserResource($this->member),
            // 'member' => new UserResource($this->whenLoaded('member')),
            'relationship_type' => $this->relationship_type,
            'relationship_type_text' => __($this->relationship_type->getMultiLang(), []),
            'created_at' => $this->created_at,
        ];
    }
}
