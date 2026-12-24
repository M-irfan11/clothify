<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PackingCartonApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
        });
        Schema::create('sales_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_no');
            $table->string('status');
        });
        Schema::create('shipments', function (Blueprint $table): void {
            $table->id();
            $table->string('shipment_no');
            $table->unsignedBigInteger('sales_order_id');
            $table->string('status');
        });
        Schema::create('packing_cartons', function (Blueprint $table): void {
            $table->id();
            $table->string('carton_no', 30)->unique();
            $table->unsignedBigInteger('sales_order_id');
            $table->unsignedBigInteger('shipment_id')->nullable();
            $table->decimal('gross_weight', 10, 3)->nullable();
            $table->decimal('net_weight', 10, 3)->nullable();
            $table->string('status', 20)->default('open');
            $table->unsignedBigInteger('packed_by');
            $table->timestamps();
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

    public function test_authenticated_user_can_create_list_update_show_and_delete_cartons(): void
    {
        $this->seedCartonData();
        $this->actingAs($this->authenticatedUser());

        $this->getJson('/api/packing-cartons/options')
            ->assertOk()
            ->assertJsonPath('sales_orders.0.order_no', 'SO-0001')
            ->assertJsonPath('shipments.0.shipment_no', 'SHP-0001')
            ->assertJsonPath('users.0.name', 'Test User');

        $this->postJson('/api/packing-cartons', [
            'carton_no' => 'CTN-0001',
            'sales_order_id' => 1,
            'shipment_id' => 1,
            'gross_weight' => '4.500',
            'net_weight' => '4.100',
            'status' => 'packed',
            'packed_by' => 1,
        ])->assertCreated()
            ->assertJsonPath('carton_no', 'CTN-0001')
            ->assertJsonPath('sales_order.order_no', 'SO-0001')
            ->assertJsonPath('shipment.shipment_no', 'SHP-0001')
            ->assertJsonPath('packed_by.name', 'Test User');

        $this->getJson('/api/packing-cartons')
            ->assertOk()
            ->assertJsonPath('data.0.carton_no', 'CTN-0001');

        $this->putJson('/api/packing-cartons/1', [
            'carton_no' => 'CTN-0001-UPDATED',
            'sales_order_id' => 1,
            'shipment_id' => null,
            'gross_weight' => '4.800',
            'net_weight' => '4.200',
            'status' => 'shipped',
            'packed_by' => 1,
        ])->assertOk()
            ->assertJsonPath('carton_no', 'CTN-0001-UPDATED')
            ->assertJsonPath('shipment', null)
            ->assertJsonPath('status', 'shipped');

        $this->getJson('/api/packing-cartons/1')
            ->assertOk()
            ->assertJsonPath('gross_weight', '4.800');

        $this->deleteJson('/api/packing-cartons/1')
            ->assertNoContent();

        $this->assertDatabaseMissing('packing_cartons', ['id' => 1]);
    }

    public function test_shipment_must_belong_to_the_selected_sales_order(): void
    {
        $this->seedCartonData();
        DB::table('sales_orders')->insert([
            'id' => 2,
            'order_no' => 'SO-0002',
            'status' => 'confirmed',
        ]);
        $this->actingAs($this->authenticatedUser());

        $this->postJson('/api/packing-cartons', [
            'carton_no' => 'CTN-INVALID',
            'sales_order_id' => 1,
            'shipment_id' => 2,
            'status' => 'open',
            'packed_by' => 1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('shipment_id');

        $this->assertDatabaseCount('packing_cartons', 0);
    }

    public function test_guest_cannot_access_packing_carton_endpoints(): void
    {
        $this->getJson('/api/packing-cartons/options')->assertUnauthorized();
        $this->getJson('/api/packing-cartons')->assertUnauthorized();
    }

    private function authenticatedUser(): User
    {
        return User::query()->findOrFail(1);
    }

    private function seedCartonData(): void
    {
        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        DB::table('sales_orders')->insert([
            'id' => 1,
            'order_no' => 'SO-0001',
            'status' => 'confirmed',
        ]);
        DB::table('shipments')->insert([
            'id' => 1,
            'shipment_no' => 'SHP-0001',
            'sales_order_id' => 1,
            'status' => 'draft',
        ]);
    }
}
