<?php

namespace App\Http\Resources\API\Service;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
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
            'name' => $this->name,
            'img_src' => asset($this->img_src),

            'practitioners' => PractitionersResource::collection($this->whenLoaded("practitioners")),
            'consultation_methods' => ConsultationMethodsResource::collection($this->whenLoaded("consultationMethods"))
        ];
    }
}
