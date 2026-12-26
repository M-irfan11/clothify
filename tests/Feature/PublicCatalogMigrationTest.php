<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PublicCatalogMigrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('product_name');
        });
        DB::table('products')->insert([
            ['product_name' => 'Classic Shirt'],
            ['product_name' => 'Classic Shirt'],
            ['product_name' => '!!!'],
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');

        parent::tearDown();
    }

    public function test_catalog_migrations_backfill_existing_products_and_add_image_storage_fields(): void
    {
        $productMigration = require base_path('database/migrations/2026_12_25_061627_add_public_catalog_fields_to_products_table.php');
        $productMigration->up();

        $products = DB::table('products')->orderBy('id')->get();

        $this->assertSame(['classic-shirt-1', 'classic-shirt-2', 'product-3'], $products->pluck('slug')->all());
        $this->assertFalse((bool) $products[0]->is_published);
        $this->assertFalse((bool) $products[0]->is_featured);
        $this->assertSame(1, (int) $products[0]->moq);

        $imageMigration = require base_path('database/migrations/2026_12_25_061710_create_product_images_table.php');
        $imageMigration->up();

        $this->assertSame(
            ['id', 'product_id', 'image_path', 'alt_text', 'sort_order', 'created_at', 'updated_at'],
            Schema::getColumnListing('product_images')
        );
    }
}
