<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PackingCartonItemApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
        });
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('product_name');
            $table->softDeletes();
        });
        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('sku');
            $table->string('size')->nullable();
            $table->string('color')->nullable();
        });
        Schema::create('sales_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_no');
            $table->string('status');
        });
        Schema::create('sale_order_items', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('sales_order_id');
            $table->unsignedBigInteger('product_variant_id');
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('reserved_qty')->default(0);
            $table->unsignedInteger('shipped_qty')->default(0);
        });
        Schema::create('packing_cartons', function (Blueprint $table): void {
            $table->id();
            $table->string('carton_no');
            $table->unsignedBigInteger('sales_order_id');
        });
        Schema::create('packing_carton_items', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('packing_carton_id');
            $table->unsignedBigInteger('sales_order_item_id');
            $table->unsignedInteger('quantity');
            $table->timestamps();
            $table->unique(['packing_carton_id', 'sales_order_item_id'], 'carton_item_unique');
        });
    }

    public function test_user_can_manage_items_for_a_packing_carton(): void
    {
        $this->seedCartonItemData();
        $this->actingAs($this->authenticatedUser());

        $this->getJson('/api/packing-carton-items/options?packing_carton_id=1')
            ->assertOk()
            ->assertJsonCount(2, 'packing_cartons')
            ->assertJsonCount(1, 'sales_order_items')
            ->assertJsonPath('sales_order_items.0.product_variant.product.product_name', 'Test Shirt')
            ->assertJsonPath('sales_order_items.0.packed_quantity', 0);

        $this->postJson('/api/packing-carton-items', [
            'packing_carton_id' => 1,
            'sales_order_item_id' => 1,
            'quantity' => 6,
        ])->assertCreated()
            ->assertJsonPath('quantity', 6)
            ->assertJsonPath('packing_carton.carton_no', 'CTN-0001')
            ->assertJsonPath('sales_order_item.product_variant.sku', 'SKU-001');

        $this->getJson('/api/packing-carton-items')
            ->assertOk()
            ->assertJsonPath('data.0.quantity', 6);

        $this->getJson('/api/packing-carton-items/1')
            ->assertOk()
            ->assertJsonPath('sales_order_item.product_variant.product.product_name', 'Test Shirt');

        $this->putJson('/api/packing-carton-items/1', [
            'packing_carton_id' => 1,
            'sales_order_item_id' => 1,
            'quantity' => 8,
        ])->assertOk()
            ->assertJsonPath('quantity', 8);

        $this->deleteJson('/api/packing-carton-items/1')
            ->assertNoContent();

        $this->assertDatabaseMissing('packing_carton_items', ['id' => 1]);
    }

    public function test_item_must_belong_to_cartons_order_and_cannot_exceed_order_quantity(): void
    {
        $this->seedCartonItemData();
        DB::table('packing_carton_items')->insert([
            'id' => 1,
            'packing_carton_id' => 1,
            'sales_order_item_id' => 1,
            'quantity' => 8,
        ]);
        $this->actingAs($this->authenticatedUser());

        $this->getJson('/api/packing-carton-items/options?packing_carton_id=1')
            ->assertOk()
            ->assertJsonPath('sales_order_items.0.carton_packed_quantity', 8);

        $this->postJson('/api/packing-carton-items', [
            'packing_carton_id' => 1,
            'sales_order_item_id' => 1,
            'quantity' => 1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('sales_order_item_id');

        $this->postJson('/api/packing-carton-items', [
            'packing_carton_id' => 1,
            'sales_order_item_id' => 2,
            'quantity' => 1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('sales_order_item_id');

        $this->postJson('/api/packing-carton-items', [
            'packing_carton_id' => 2,
            'sales_order_item_id' => 1,
            'quantity' => 3,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->assertDatabaseCount('packing_carton_items', 1);
    }

    public function test_carton_item_routes_require_authentication(): void
    {
        $this->getJson('/api/packing-carton-items')->assertUnauthorized();
        $this->getJson('/api/packing-carton-items/options')->assertUnauthorized();
    }

    private function authenticatedUser(): User
    {
        return User::query()->findOrFail(1);
    }

    private function seedCartonItemData(): void
    {
        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        DB::table('products')->insert([
            'id' => 1,
            'product_name' => 'Test Shirt',
        ]);
        DB::table('product_variants')->insert([
            'id' => 1,
            'product_id' => 1,
            'sku' => 'SKU-001',
            'size' => 'M',
            'color' => 'Blue',
        ]);
        DB::table('product_variants')->insert([
            'id' => 2,
            'product_id' => 1,
            'sku' => 'SKU-002',
            'size' => 'L',
            'color' => 'Blue',
        ]);
        DB::table('sales_orders')->insert([
            ['id' => 1, 'order_no' => 'SO-0001', 'status' => 'confirmed'],
            ['id' => 2, 'order_no' => 'SO-0002', 'status' => 'confirmed'],
        ]);
        DB::table('sale_order_items')->insert([
            [
                'id' => 1,
                'sales_order_id' => 1,
                'product_variant_id' => 1,
                'quantity' => 10,
            ],
            [
                'id' => 2,
                'sales_order_id' => 2,
                'product_variant_id' => 2,
                'quantity' => 6,
            ],
        ]);
        DB::table('packing_cartons')->insert([
            ['id' => 1, 'carton_no' => 'CTN-0001', 'sales_order_id' => 1],
            ['id' => 2, 'carton_no' => 'CTN-0002', 'sales_order_id' => 1],
        ]);
    }
}
