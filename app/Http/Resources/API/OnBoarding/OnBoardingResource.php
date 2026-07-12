<?php

namespace App\Http\Resources\API\OnBoarding;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OnBoardingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        $data["img_src"] = asset($this->img_src);

        return $data;
    }
}
