<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Product $product */
        $product = $this->resource;

        return [
            'slug' => $product->slug,
            'product_name' => $product->product_name,
            'category' => $product->category,
            'category_label' => Product::CATEGORIES[$product->category] ?? $product->category,
            'fabric' => $product->febric_type,
            'fabric_label' => Product::FEBRIC_TYPES[$product->febric_type] ?? $product->febric_type,
            'description' => $product->description,
            'moq' => $product->moq,
            'is_featured' => $product->is_featured,
            'images' => PublicProductImageResource::collection($this->whenLoaded('images')),
            'sizes' => $this->whenLoaded('variants', fn () => $product->variants->pluck('size')->filter()->unique()->values()),
            'colors' => $this->whenLoaded('variants', fn () => $product->variants->pluck('color')->filter()->unique()->values()),
        ];
    }
}
