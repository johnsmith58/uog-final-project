<?php

namespace App\Http\Resources\API\UserFolderAttachment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserFolderAttachmentResource extends JsonResource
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
            'file_name' => urldecode($this->file_name),
            'file_src' => $this->file_src,
            'patient_default_folder_id' => $this->patient_default_folder_id,
            'created_at' => $this->created_at,
        ];
    }
}
