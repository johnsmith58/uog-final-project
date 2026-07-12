<?php

namespace App\Http\Resources\API\Faq;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data["id"] = $this->id;
        $data["title"] = $this->title;
        $data["description"] = $this->description;
        $data["cover_img_src"] = asset($this->cover_img_src);
        $data["faq_category_id"] = $this->faq_category_id;

        $data['category'] = new FaqCategoryResource($this->whenLoaded("category"));

        return $data;
    }
}
