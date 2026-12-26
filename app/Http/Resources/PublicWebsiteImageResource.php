<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PublicWebsiteImageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'slot' => $this->slot,
            'url' => Storage::disk('public')->url($this->image_path),
            'alt_text' => $this->alt_text,
        ];
    }
}
