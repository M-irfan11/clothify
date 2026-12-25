<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SalesReturnApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
        });
        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->string('customer_name');
            $table->softDeletes();
        });
        Schema::create('warehouses', function (Blueprint $table): void {
            $table->id();
            $table->string('warehouse_name');
            $table->string('status');
        });
        Schema::create('sales_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_no');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('warehouse_id');
        });
        Schema::create('shipments', function (Blueprint $table): void {
            $table->id();
            $table->string('shipment_no');
            $table->unsignedBigInteger('sales_order_id');
            $table->string('status');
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
        Schema::create('shipment_items', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('shipment_id');
            $table->unsignedBigInteger('product_variant_id');
            $table->unsignedInteger('shipped_qty');
        });
        Schema::create('sales_returns', function (Blueprint $table): void {
            $table->id();
            $table->string('return_no')->unique();
            $table->unsignedBigInteger('shipment_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->date('return_date');
            $table->string('reason');
            $table->string('status');
            $table->decimal('credit_amount', 18, 2)->default(0);
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
        Schema::create('sales_return_items', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('sales_return_id');
            $table->unsignedBigInteger('shipment_item_id');
            $table->unsignedInteger('quantity');
            $table->timestamps();
        });
    }

    public function test_returns_are_created_from_a_shipped_order_and_use_its_warehouse(): void
    {
        $this->seedReturnData();
        $this->actingAs(User::query()->findOrFail(1));

        $this->getJson('/api/sales-returns/options')
            ->assertOk()
            ->assertJsonPath('shipments.0.shipment_no', 'SHP-0001')
            ->assertJsonPath('shipments.0.sales_order.order_no', 'SO-0001')
            ->assertJsonPath('shipments.0.sales_order.warehouse.warehouse_name', 'North Warehouse')
            ->assertJsonPath('shipments.0.items.0.available_quantity', 5)
            ->assertJsonPath('shipments.0.items.0.product_variant.product.product_name', 'T-Shirt');

        $this->postJson('/api/sales-returns', [
            'shipment_id' => 1,
            'return_date' => '2026-12-25',
            'reason' => 'Damaged on delivery',
            'items' => [
                ['shipment_item_id' => 1, 'quantity' => 2],
            ],
        ])->assertCreated()
            ->assertJsonPath('shipment.sales_order.order_no', 'SO-0001')
            ->assertJsonPath('warehouse_id', 1)
            ->assertJsonPath('warehouse.warehouse_name', 'North Warehouse')
            ->assertJsonPath('items.0.quantity', 2);

        $this->getJson('/api/sales-returns/options')
            ->assertOk()
            ->assertJsonPath('shipments.0.items.0.available_quantity', 3);

        $this->assertDatabaseHas('sales_returns', [
            'shipment_id' => 1,
            'warehouse_id' => 1,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('sales_return_items', [
            'sales_return_id' => 1,
            'shipment_item_id' => 1,
            'quantity' => 2,
        ]);
    }

    public function test_draft_shipments_cannot_be_returned(): void
    {
        $this->seedReturnData('draft');
        $this->actingAs(User::query()->findOrFail(1));

        $this->getJson('/api/sales-returns/options')
            ->assertOk()
            ->assertJsonCount(0, 'shipments');

        $this->postJson('/api/sales-returns', [
            'shipment_id' => 1,
            'return_date' => '2026-12-25',
            'reason' => 'Damaged on delivery',
            'items' => [
                ['shipment_item_id' => 1, 'quantity' => 1],
            ],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('shipment_id');

        $this->assertDatabaseCount('sales_returns', 0);
    }

    public function test_return_quantity_cannot_exceed_the_unreturned_shipped_quantity(): void
    {
        $this->seedReturnData();
        $this->actingAs(User::query()->findOrFail(1));

        $this->postJson('/api/sales-returns', [
            'shipment_id' => 1,
            'return_date' => '2026-12-25',
            'reason' => 'First partial return',
            'items' => [
                ['shipment_item_id' => 1, 'quantity' => 3],
            ],
        ])->assertCreated();

        $this->postJson('/api/sales-returns', [
            'shipment_id' => 1,
            'return_date' => '2026-12-25',
            'reason' => 'Exceeds remaining quantity',
            'items' => [
                ['shipment_item_id' => 1, 'quantity' => 3],
            ],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('items.0.quantity');

        $this->assertDatabaseCount('sales_returns', 1);
        $this->assertDatabaseCount('sales_return_items', 1);
    }

    public function test_a_return_cannot_be_reassigned_to_a_different_shipment(): void
    {
        $this->seedReturnData();
        $this->actingAs(User::query()->findOrFail(1));
        $returnId = $this->postJson('/api/sales-returns', [
            'shipment_id' => 1,
            'return_date' => '2026-12-25',
            'reason' => 'Partial return',
            'items' => [
                ['shipment_item_id' => 1, 'quantity' => 1],
            ],
        ])->assertCreated()
            ->json('id');

        DB::table('shipments')->insert([
            'id' => 2,
            'shipment_no' => 'SHP-0002',
            'sales_order_id' => 1,
            'status' => 'delivered',
        ]);

        $this->putJson("/api/sales-returns/{$returnId}", [
            'shipment_id' => 2,
            'return_date' => '2026-12-25',
            'reason' => 'Partial return',
            'warehouse_id' => 1,
            'status' => 'pending',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('shipment_id');

        $this->assertDatabaseHas('sales_returns', [
            'id' => $returnId,
            'shipment_id' => 1,
        ]);
    }

    private function seedReturnData(string $shipmentStatus = 'delivered'): void
    {
        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        DB::table('customers')->insert([
            'id' => 1,
            'customer_name' => 'Test Customer',
        ]);
        DB::table('warehouses')->insert([
            'id' => 1,
            'warehouse_name' => 'North Warehouse',
            'status' => 'active',
        ]);
        DB::table('sales_orders')->insert([
            'id' => 1,
            'order_no' => 'SO-0001',
            'customer_id' => 1,
            'warehouse_id' => 1,
        ]);
        DB::table('shipments')->insert([
            'id' => 1,
            'shipment_no' => 'SHP-0001',
            'sales_order_id' => 1,
            'status' => $shipmentStatus,
        ]);
        DB::table('products')->insert([
            'id' => 1,
            'product_name' => 'T-Shirt',
        ]);
        DB::table('product_variants')->insert([
            'id' => 1,
            'product_id' => 1,
            'sku' => 'TSHIRT-M-BLK',
            'size' => 'M',
            'color' => 'Black',
        ]);
        DB::table('shipment_items')->insert([
            'id' => 1,
            'shipment_id' => 1,
            'product_variant_id' => 1,
            'shipped_qty' => 5,
        ]);
    }
}
