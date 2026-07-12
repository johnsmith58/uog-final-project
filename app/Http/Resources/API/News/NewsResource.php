<?php

namespace App\Http\Resources\API\News;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsResource extends JsonResource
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
        $data["news_category_id"] = $this->news_category_id;

        $data['category'] = new NewsCategoryResource($this->whenLoaded("category"));

        return $data;
    }
}
