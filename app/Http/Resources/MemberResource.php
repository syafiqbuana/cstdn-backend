<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemberResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fullname' => $this->fullname,
            'instagram_username' => $this->instagram_username,
            'github_username' => $this->github_username,
            'order' => $this->order,
            'image_url' => $this->image_url,
            'background_image_url' => $this->background_image_url,
            'motto' => $this->motto,
        ];
    }
}
