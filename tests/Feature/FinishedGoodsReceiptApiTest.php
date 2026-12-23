<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FinishedGoodsReceiptApiTest extends TestCase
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
            $table->foreignId('product_id');
            $table->string('sku');
            $table->string('status');
        });
        Schema::create('production_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('production_no');
            $table->unsignedBigInteger('product_variant_id');
            $table->unsignedInteger('produced_qty');
            $table->string('status');
        });
        Schema::create('quality_inspections', function (Blueprint $table): void {
            $table->id();
            $table->string('inspection_no');
            $table->string('inspection_type');
            $table->unsignedBigInteger('production_order_id')->nullable();
            $table->unsignedBigInteger('product_variant_id')->nullable();
            $table->decimal('passed_qty', 14, 3);
            $table->date('inspection_date');
        });
        Schema::create('warehouses', function (Blueprint $table): void {
            $table->id();
            $table->string('warehouse_name');
            $table->string('warehouse_type');
            $table->string('status');
        });
        Schema::create('finished_goods_receipts', function (Blueprint $table): void {
            $table->id();
            $table->string('receipt_no')->unique();
            $table->unsignedBigInteger('production_order_id');
            $table->unsignedBigInteger('quality_inspection_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('product_variant_id');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_cost', 18, 2)->nullable();
            $table->string('status');
            $table->unsignedBigInteger('received_by');
            $table->string('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('inventory_stocks', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('material_id')->nullable();
            $table->unsignedBigInteger('product_variant_id')->nullable();
            $table->decimal('quantity', 14, 3)->default(0);
            $table->decimal('reserved_qty', 14, 3)->default(0);
            $table->timestamp('updated_at')->nullable();
        });
        Schema::create('stock_movements', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('material_id')->nullable();
            $table->unsignedBigInteger('product_variant_id')->nullable();
            $table->string('movement_type');
            $table->decimal('quantity', 14, 3);
            $table->decimal('unit_cost', 18, 2)->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->dateTime('movement_date');
            $table->unsignedBigInteger('created_by');
            $table->string('remarks')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function test_guest_cannot_access_finished_goods_receipt_endpoints(): void
    {
        $this->getJson('/api/finished-goods-receipts/options')
            ->assertUnauthorized();

        $this->getJson('/api/finished-goods-receipts')
            ->assertUnauthorized();
    }

    public function test_authenticated_user_gets_eligible_receipt_options(): void
    {
        $this->seedReceiptSourceData();
        DB::table('finished_goods_receipts')->insert([
            'receipt_no' => 'FGR-EXISTING',
            'production_order_id' => 1,
            'quality_inspection_id' => 1,
            'warehouse_id' => 1,
            'product_variant_id' => 1,
            'quantity' => 3,
            'status' => 'draft',
            'received_by' => 1,
        ]);
        $this->actingAs($this->authenticatedUser());

        $this->getJson('/api/finished-goods-receipts/options')
            ->assertOk()
            ->assertJsonPath('production_orders.0.production_no', 'PRD-0001')
            ->assertJsonPath('production_orders.0.produced_qty', 8)
            ->assertJsonPath('production_orders.0.received_qty', 3)
            ->assertJsonPath('quality_inspections.0.inspection_no', 'QC-0001')
            ->assertJsonPath('quality_inspections.0.received_qty', 3)
            ->assertJsonPath('warehouses.0.warehouse_name', 'Finished Goods')
            ->assertJsonPath('product_variants.0.sku', 'SKU-001')
            ->assertJsonPath('product_variants.0.product.product_name', 'Test Shirt');
    }

    public function test_posted_receipt_updates_inventory_and_records_a_stock_movement(): void
    {
        $this->seedReceiptSourceData();
        $this->actingAs($this->authenticatedUser());

        $this->postJson('/api/finished-goods-receipts', [
            'receipt_no' => 'FGR-0001',
            'production_order_id' => 1,
            'quality_inspection_id' => 1,
            'warehouse_id' => 1,
            'product_variant_id' => 1,
            'quantity' => 5,
            'unit_cost' => '12.50',
            'status' => 'posted',
            'remarks' => 'Test receipt',
        ])->assertCreated()
            ->assertJsonPath('status', 'posted')
            ->assertJsonPath('receiver.id', 1);

        $this->assertDatabaseHas('inventory_stocks', [
            'warehouse_id' => 1,
            'product_variant_id' => 1,
            'quantity' => 5,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'movement_type' => 'production_out',
            'quantity' => 5,
            'reference_type' => 'finished_goods_receipt',
            'reference_id' => 1,
        ]);
    }

    public function test_receipt_quantity_cannot_exceed_final_qc_passed_quantity(): void
    {
        $this->seedReceiptSourceData();
        $this->actingAs($this->authenticatedUser());

        $this->postJson('/api/finished-goods-receipts', [
            'receipt_no' => 'FGR-0001',
            'production_order_id' => 1,
            'quality_inspection_id' => 1,
            'warehouse_id' => 1,
            'product_variant_id' => 1,
            'quantity' => 9,
            'status' => 'draft',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->assertDatabaseCount('finished_goods_receipts', 0);
    }

    public function test_deleting_posted_receipt_reverses_its_inventory_movement(): void
    {
        $this->seedReceiptSourceData();
        $this->actingAs($this->authenticatedUser());

        $this->postJson('/api/finished-goods-receipts', [
            'receipt_no' => 'FGR-0001',
            'production_order_id' => 1,
            'quality_inspection_id' => 1,
            'warehouse_id' => 1,
            'product_variant_id' => 1,
            'quantity' => 5,
            'status' => 'posted',
        ])->assertCreated();

        $this->deleteJson('/api/finished-goods-receipts/1')
            ->assertNoContent();

        $this->assertEquals(
            0,
            DB::table('inventory_stocks')->where('product_variant_id', 1)->value('quantity'),
        );
        $this->assertDatabaseHas('stock_movements', [
            'movement_type' => 'reversal',
            'quantity' => -5,
            'reference_type' => 'finished_goods_receipt',
            'reference_id' => 1,
        ]);
    }

    private function authenticatedUser(): User
    {
        $user = new User;
        $user->forceFill([
            'id' => 1,
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        return $user;
    }

    private function seedReceiptSourceData(): void
    {
        DB::table('users')->insert(['id' => 1, 'name' => 'Test User', 'email' => 'test@example.com']);
        DB::table('products')->insert(['id' => 1, 'product_name' => 'Test Shirt']);
        DB::table('product_variants')->insert([
            'id' => 1,
            'product_id' => 1,
            'sku' => 'SKU-001',
            'status' => 'active',
        ]);
        DB::table('production_orders')->insert([
            'id' => 1,
            'production_no' => 'PRD-0001',
            'product_variant_id' => 1,
            'produced_qty' => 8,
            'status' => 'completed',
        ]);
        DB::table('quality_inspections')->insert([
            'id' => 1,
            'inspection_no' => 'QC-0001',
            'inspection_type' => 'final_product',
            'production_order_id' => 1,
            'product_variant_id' => 1,
            'passed_qty' => 8,
            'inspection_date' => '2026-12-23',
        ]);
        DB::table('warehouses')->insert([
            'id' => 1,
            'warehouse_name' => 'Finished Goods',
            'warehouse_type' => 'finished_goods',
            'status' => 'active',
        ]);
    }
}
