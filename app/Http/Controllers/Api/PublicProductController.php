<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicProductIndexRequest;
use App\Http\Resources\PublicProductResource;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PublicProductController extends Controller
{
    public function index(PublicProductIndexRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $products = Product::query()
            ->availableForPublicCatalog()
            ->with(['images', 'variants'])
            ->when($filters['category'] ?? null, fn (Builder $query, string $category) => $query->where('category', $category))
            ->when($filters['fabric'] ?? null, fn (Builder $query, string $fabric) => $query->where('febric_type', $fabric))
            ->when($filters['size'] ?? null, fn (Builder $query, string $size) => $query->whereHas('variants', fn (Builder $variants) => $variants->where('size', $size)))
            ->when($filters['color'] ?? null, fn (Builder $query, string $color) => $query->whereHas('variants', fn (Builder $variants) => $variants->where('color', $color)))
            ->when(
                array_key_exists('featured', $filters),
                fn (Builder $query) => $query->where('is_featured', (bool) $filters['featured'])
            )
            ->orderByDesc('is_featured')
            ->orderBy('product_name')
            ->paginate($filters['per_page'] ?? 12)
            ->withQueryString();

        return PublicProductResource::collection($products);
    }

    public function options(): JsonResponse
    {
        $availableVariantQuery = ProductVariant::query()
            ->where('status', 'active')
            ->whereHas('product', fn (Builder $query) => $query->availableForPublicCatalog());

        return response()->json([
            'data' => [
                'categories' => collect(Product::CATEGORIES)
                    ->map(fn (string $label, string $value) => ['value' => $value, 'label' => $label])
                    ->values(),
                'fabrics' => collect(Product::FEBRIC_TYPES)
                    ->map(fn (string $label, string $value) => ['value' => $value, 'label' => $label])
                    ->values(),
                'sizes' => (clone $availableVariantQuery)->select('size')->distinct()->orderBy('size')->pluck('size')->values(),
                'colors' => (clone $availableVariantQuery)->select('color')->distinct()->orderBy('color')->pluck('color')->values(),
            ],
        ]);
    }

    public function show(string $slug): PublicProductResource
    {
        $product = Product::query()
            ->availableForPublicCatalog()
            ->with(['images', 'variants'])
            ->where('slug', $slug)
            ->firstOrFail();

        return new PublicProductResource($product);
    }
}
