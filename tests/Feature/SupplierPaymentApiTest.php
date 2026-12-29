<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SupplierPaymentApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });
        Schema::create('suppliers', function (Blueprint $table): void {
            $table->id();
            $table->string('supplier_code')->nullable();
            $table->string('company_name');
        });
        Schema::create('purchase_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('po_no');
            $table->string('so_no')->nullable();
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('warehouse_id')->default(1);
            $table->date('order_date')->nullable();
            $table->date('expected_date')->nullable();
            $table->date('received_date')->nullable();
            $table->decimal('subtotal', 18, 2)->default(0);
            $table->decimal('tax_amount', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('status', 25)->default('approved');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->string('remarks')->nullable();
            $table->timestamps();
        });
        Schema::create('supplier_payments', function (Blueprint $table): void {
            $table->id();
            $table->string('payment_no')->unique();
            $table->unsignedBigInteger('purchase_order_id');
            $table->decimal('amount', 18, 2);
            $table->date('payment_date');
            $table->string('method');
            $table->string('reference_no')->nullable();
            $table->string('status')->default('posted');
            $table->unsignedBigInteger('created_by');
            $table->string('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function test_payment_crud_updates_the_purchase_order_balance_and_cancels_without_deleting(): void
    {
        $this->seedPaymentData();

        $this->actingAs(User::query()->findOrFail(1));

        $this->getJson('/api/supplier-payments/options')
            ->assertOk()
            ->assertJsonPath('purchase_orders.0.po_no', 'PO-0001')
            ->assertJsonPath('purchase_orders.0.supplier.company_name', 'North Textiles')
            ->assertJsonPath('purchase_orders.0.balance_due', '500.00');

        $paymentId = $this->postJson('/api/supplier-payments', [
            'purchase_order_id' => 1,
            'amount' => 100,
            'payment_date' => '2026-12-29',
            'method' => 'bank',
            'reference_no' => 'TX-100',
            'remarks' => 'First instalment',
        ])->assertCreated()
            ->assertJsonPath('payment_no', 'SP-000001')
            ->assertJsonPath('purchase_order.supplier.company_name', 'North Textiles')
            ->json('id');

        $this->assertDatabaseHas('purchase_orders', [
            'id' => 1,
            'paid_amount' => 100,
            'payment_status' => 'partial',
        ]);

        $this->putJson("/api/supplier-payments/{$paymentId}", [
            'purchase_order_id' => 1,
            'amount' => 150,
            'payment_date' => '2026-12-30',
            'method' => 'cheque',
            'reference_no' => 'CH-150',
            'remarks' => 'Updated instalment',
        ])->assertOk()
            ->assertJsonPath('amount', '150.00')
            ->assertJsonPath('method', 'cheque');

        $this->assertDatabaseHas('purchase_orders', [
            'id' => 1,
            'paid_amount' => 150,
            'payment_status' => 'partial',
        ]);

        $this->deleteJson("/api/supplier-payments/{$paymentId}")
            ->assertOk()
            ->assertJsonPath('message', 'Payment cancelled.');

        $this->assertDatabaseHas('supplier_payments', ['id' => $paymentId, 'status' => 'cancelled']);
        $this->assertDatabaseHas('purchase_orders', [
            'id' => 1,
            'paid_amount' => 0,
            'payment_status' => 'unpaid',
        ]);
    }

    public function test_payment_amount_cannot_exceed_the_remaining_purchase_order_balance(): void
    {
        $this->seedPaymentData(paidAmount: 450);
        $this->actingAs(User::query()->findOrFail(1));

        $this->postJson('/api/supplier-payments', [
            'purchase_order_id' => 1,
            'amount' => 51,
            'payment_date' => '2026-12-29',
            'method' => 'cash',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('amount');

        $this->assertDatabaseCount('supplier_payments', 0);
        $this->assertDatabaseHas('purchase_orders', ['id' => 1, 'paid_amount' => 450]);
    }

    private function seedPaymentData(float $paidAmount = 0): void
    {
        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Test User',
            'email' => 'supplier-payments@example.com',
            'password' => 'password',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('suppliers')->insert([
            'id' => 1,
            'supplier_code' => 'SUP-0001',
            'company_name' => 'North Textiles',
        ]);
        DB::table('purchase_orders')->insert([
            'id' => 1,
            'po_no' => 'PO-0001',
            'supplier_id' => 1,
            'total_amount' => 500,
            'paid_amount' => $paidAmount,
            'payment_status' => $paidAmount > 0 ? 'partial' : 'unpaid',
            'status' => 'approved',
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
