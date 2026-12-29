<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CustomerPaymentApiTest extends TestCase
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
        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->string('customer_name');
            $table->softDeletes();
        });
        Schema::create('sales_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_no');
            $table->foreignId('customer_id');
            $table->decimal('total_amount', 18, 2);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('status', 25)->default('confirmed');
        });
        Schema::create('customer_payments', function (Blueprint $table): void {
            $table->id();
            $table->string('payment_no')->unique();
            $table->foreignId('sales_order_id');
            $table->decimal('amount', 18, 2);
            $table->date('payment_date');
            $table->string('method', 20);
            $table->string('reference_no', 80)->nullable();
            $table->string('status', 20)->default('posted');
            $table->foreignId('created_by');
            $table->string('remarks', 255)->nullable();
            $table->timestamps();
        });

        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Test User',
            'email' => 'customer-payments@example.com',
            'password' => 'password',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('customers')->insert([
            'id' => 1,
            'customer_name' => 'Acme Buyers',
        ]);
        DB::table('sales_orders')->insert([
            [
                'id' => 1,
                'order_no' => 'SO-0001',
                'customer_id' => 1,
                'total_amount' => 500,
                'paid_amount' => 350,
                'payment_status' => 'partial',
                'status' => 'confirmed',
            ],
            [
                'id' => 2,
                'order_no' => 'SO-0002',
                'customer_id' => 1,
                'total_amount' => 200,
                'paid_amount' => 0,
                'payment_status' => 'unpaid',
                'status' => 'cancelled',
            ],
        ]);
        DB::table('customer_payments')->insert([
            'id' => 1,
            'payment_no' => 'CPAY-000001',
            'sales_order_id' => 1,
            'amount' => 350,
            'payment_date' => '2026-12-29',
            'method' => 'bank',
            'reference_no' => 'INITIAL',
            'status' => 'posted',
            'created_by' => 1,
            'remarks' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_customer_payment_options_route_resolves_and_returns_active_sales_order_balances(): void
    {
        $this->actingAs(User::query()->findOrFail(1));

        $this->getJson('/api/customer-payments/options')
            ->assertOk()
            ->assertJsonCount(1, 'sales_orders')
            ->assertJsonPath('sales_orders.0.order_no', 'SO-0001')
            ->assertJsonPath('sales_orders.0.customer.customer_name', 'Acme Buyers')
            ->assertJsonPath('sales_orders.0.balance_due', '150.00');
    }
}
