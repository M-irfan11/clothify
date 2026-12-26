<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Middleware\RoleMiddleware;
use Tests\TestCase;

class PublicProductApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('product_code')->unique();
            $table->string('product_name');
            $table->string('category');
            $table->string('febric_type');
            $table->text('description')->nullable();
            $table->string('status');
            $table->string('slug')->unique();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('moq')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('sku');
            $table->string('size');
            $table->string('color');
            $table->decimal('cost_price', 18, 2);
            $table->decimal('selling_price', 18, 2);
            $table->integer('reorder_level')->default(0);
            $table->string('status');
            $table->timestamps();
        });
        Schema::create('product_images', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');

        parent::tearDown();
    }

    public function test_public_catalog_returns_only_published_active_products_and_safe_fields(): void
    {
        $published = $this->createProduct([
            'slug' => 'published-shirt',
            'is_published' => true,
            'is_featured' => true,
        ]);
        $this->createVariant($published, 'M', 'Navy');
        DB::table('product_images')->insert([
            'product_id' => $published->id,
            'image_path' => 'product-images/published-shirt.jpg',
            'alt_text' => 'Navy shirt',
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->createProduct(['slug' => 'draft-shirt', 'is_published' => false]);
        $this->createProduct(['slug' => 'inactive-shirt', 'status' => 'inactive', 'is_published' => true]);

        $this->getJson('/api/public/products')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'published-shirt')
            ->assertJsonPath('data.0.sizes.0', 'M')
            ->assertJsonPath('data.0.colors.0', 'Navy')
            ->assertJsonPath('data.0.images.0.alt_text', 'Navy shirt')
            ->assertJsonMissingPath('data.0.product_code')
            ->assertJsonMissingPath('data.0.cost_price')
            ->assertJsonMissingPath('data.0.selling_price')
            ->assertJsonMissingPath('data.0.sku')
            ->assertJsonMissingPath('data.0.reorder_level');
    }

    public function test_catalog_filters_by_category_fabric_size_and_color_and_paginates(): void
    {
        $shirt = $this->createProduct([
            'slug' => 'cotton-shirt',
            'category' => 'tops',
            'febric_type' => 'cotton',
            'is_published' => true,
        ]);
        $trousers = $this->createProduct([
            'slug' => 'denim-trousers',
            'category' => 'bottoms',
            'febric_type' => 'denim',
            'is_published' => true,
        ]);
        $this->createVariant($shirt, 'M', 'Navy');
        $this->createVariant($trousers, 'L', 'Black');

        $this->getJson('/api/public/products?category=tops&fabric=cotton&size=M&color=Navy&per_page=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'cotton-shirt')
            ->assertJsonPath('meta.total', 1);

        $this->getJson('/api/public/products?per_page=1&page=2')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'denim-trousers')
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.last_page', 2);
    }

    public function test_unpublished_product_cannot_be_loaded_by_slug(): void
    {
        $this->createProduct(['slug' => 'private-shirt', 'is_published' => false]);

        $this->getJson('/api/public/products/private-shirt')
            ->assertNotFound();
    }

    public function test_product_options_include_variants_only_from_published_active_products(): void
    {
        $visibleProduct = $this->createProduct(['is_published' => true]);
        $draftProduct = $this->createProduct(['is_published' => false]);
        $this->createVariant($visibleProduct, 'M', 'Navy');
        $this->createVariant($draftProduct, 'XXL', 'Gold');

        $this->getJson('/api/public/products/options')
            ->assertOk()
            ->assertJsonPath('data.categories.0.value', 'tops')
            ->assertJsonPath('data.sizes.0', 'M')
            ->assertJsonPath('data.colors.0', 'Navy')
            ->assertJsonMissing(['XXL'])
            ->assertJsonMissing(['Gold']);
    }

    public function test_invalid_public_filters_are_rejected(): void
    {
        $this->getJson('/api/public/products?category=unlisted')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['category']);
    }

    public function test_erp_product_routes_remain_protected(): void
    {
        $this->get('/products')->assertRedirect(route('login'));

        $route = Route::getRoutes()->getByName('products.index');
        $this->assertContains('role:admin|editor', $route->gatherMiddleware());
    }

    public function test_product_can_be_published_with_a_validated_public_image(): void
    {
        $this->withoutMiddleware(RoleMiddleware::class);
        $user = (new User)->forceFill(['id' => 1]);
        $this->actingAs($user);
        Storage::fake('public');

        $this->post(route('products.store'), [
            'product_code' => 'TEE-100',
            'product_name' => 'Premium Cotton Shirt',
            'category' => 'tops',
            'febric_type' => 'cotton',
            'description' => 'A sample description for a test product.',
            'status' => 'active',
            'is_published' => '1',
            'is_featured' => '1',
            'moq' => 25,
            'images' => [
                UploadedFile::fake()->createWithContent('shirt.png', $this->pngImageContent()),
            ],
        ])->assertRedirect();

        $product = Product::query()->where('slug', 'premium-cotton-shirt')->firstOrFail();
        $this->assertTrue($product->is_published);
        $this->assertTrue($product->is_featured);
        $this->assertSame(25, $product->moq);

        $image = $product->images()->firstOrFail();
        Storage::disk('public')->assertExists($image->image_path);
        $this->assertSame($product->product_name, $image->alt_text);
    }

    public function test_product_image_upload_rejects_non_images_and_files_over_five_megabytes(): void
    {
        $this->withoutMiddleware(RoleMiddleware::class);
        $this->actingAs((new User)->forceFill(['id' => 1]));

        $this->from('/products/create')->post(route('products.store'), [
            'product_code' => 'TEE-101',
            'product_name' => 'Another Cotton Shirt',
            'category' => 'tops',
            'febric_type' => 'cotton',
            'description' => 'A sample description for a test product.',
            'status' => 'active',
            'is_published' => '0',
            'is_featured' => '0',
            'moq' => 25,
            'images' => [
                UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
                UploadedFile::fake()->createWithContent(
                    'large.png',
                    $this->pngImageContent().str_repeat('x', 5 * 1024 * 1024)
                ),
            ],
        ])->assertSessionHasErrors(['images.0', 'images.1']);

        $this->assertDatabaseCount('products', 0);
    }

    /**
     * @param  array<string, bool|int|string|null>  $overrides
     */
    private function createProduct(array $overrides = []): Product
    {
        static $productNumber = 0;
        $productNumber++;

        return Product::query()->create(array_merge([
            'product_code' => 'TEST-'.str_pad((string) $productNumber, 4, '0', STR_PAD_LEFT),
            'product_name' => 'Test apparel '.$productNumber,
            'category' => 'tops',
            'febric_type' => 'cotton',
            'description' => 'Test product description.',
            'status' => 'active',
            'slug' => 'test-apparel-'.$productNumber,
            'is_published' => false,
            'is_featured' => false,
            'moq' => 10,
        ], $overrides));
    }

    private function createVariant(Product $product, string $size, string $color): void
    {
        static $variantNumber = 0;
        $variantNumber++;

        DB::table('product_variants')->insert([
            'product_id' => $product->id,
            'sku' => 'SKU-'.str_pad((string) $variantNumber, 4, '0', STR_PAD_LEFT),
            'size' => $size,
            'color' => $color,
            'cost_price' => 1,
            'selling_price' => 2,
            'reorder_level' => 3,
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function pngImageContent(): string
    {
        return (string) base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');
    }
}
