<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProductRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class ProductsController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->withCount('images')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(SaveProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $images = $validated['images'] ?? [];
        unset($validated['images']);

        $validated['slug'] = $this->uniqueSlug($validated['product_name']);
        $product = Product::create($validated);
        $this->storeImages($product, $images);

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        $product->load('images');

        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $product->load('images');

        return view('products.edit', compact('product'));
    }

    public function update(SaveProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $images = $validated['images'] ?? [];
        unset($validated['images']);

        $product->update($validated);
        $this->storeImages($product, $images);

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Product updated successfully.');
    }

    public function destroyImage(Product $product, ProductImage $productImage): RedirectResponse
    {
        $image = $product->images()->findOrFail($productImage->id);
        $disk = Storage::disk('public');

        if ($disk->exists($image->image_path) && ! $disk->delete($image->image_path)) {
            throw new RuntimeException('Could not delete the product image file.');
        }

        $image->delete();

        return redirect()
            ->route('products.edit', $product)
            ->with('success', 'Product image deleted successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product moved to trash.');
    }

    /**
     * @param  array<int, UploadedFile>  $images
     */
    private function storeImages(Product $product, array $images): void
    {
        $sortOrder = (int) $product->images()->max('sort_order');

        foreach ($images as $image) {
            $path = $image->store('product-images', 'public');

            if ($path === false) {
                throw new RuntimeException('Could not store the product image file.');
            }

            $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->product_name,
                'sort_order' => ++$sortOrder,
            ]);
        }
    }

    private function uniqueSlug(string $productName): string
    {
        $baseSlug = Str::slug($productName);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'product';
        $slug = $baseSlug;
        $suffix = 2;

        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
