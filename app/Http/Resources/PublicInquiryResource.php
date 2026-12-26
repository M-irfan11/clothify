<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicInquiryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'reference' => $this->inquiry_number,
            'status' => $this->status,
        ];
    }
}
