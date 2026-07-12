<?php

namespace App\Http\Resources\API\Faq;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data["id"] = $this->id;
        $data["name"] = $this->name;
        $data["cover_img_src"] = asset($this->cover_img_src);

        return $data;
    }
}
