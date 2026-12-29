<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\SslCommerzPaymentController;
use App\Models\PaymentTransaction;
use App\Models\User;
use App\Services\SslCommerzService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SslCommerzPaymentTest extends TestCase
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
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->softDeletes();
        });
        Schema::create('sales_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_no')->unique();
            $table->foreignId('customer_id');
            $table->string('shipping_address')->default('Dhaka');
            $table->decimal('total_amount', 18, 2);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('status', 25)->default('confirmed');
            $table->timestamps();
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
        Schema::create('payment_transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sales_order_id');
            $table->string('tran_id', 100)->unique();
            $table->string('link_token', 64)->unique();
            $table->decimal('amount', 18, 2);
            $table->string('currency', 3)->default('BDT');
            $table->string('status', 20)->default('initiated');
            $table->string('val_id', 100)->nullable();
            $table->string('bank_tran_id', 100)->nullable();
            $table->string('card_type', 100)->nullable();
            $table->json('gateway_response')->nullable();
            $table->foreignId('customer_payment_id')->nullable()->unique();
            $table->foreignId('created_by');
            $table->timestamps();
        });

        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Test Staff',
            'email' => 'sslcommerz@example.com',
            'password' => 'password',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('customers')->insert([
            'id' => 1,
            'customer_name' => 'Test Buyer',
            'email' => 'buyer@example.com',
            'phone' => '01700000000',
        ]);
        DB::table('sales_orders')->insert([
            'id' => 1,
            'order_no' => 'SO-TEST-0001',
            'customer_id' => 1,
            'shipping_address' => 'Dhaka',
            'total_amount' => 500,
            'paid_amount' => 300,
            'payment_status' => 'partial',
            'status' => 'confirmed',
        ]);
        DB::table('customer_payments')->insert([
            'id' => 1,
            'payment_no' => 'CPAY-000001',
            'sales_order_id' => 1,
            'amount' => 300,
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

    public function test_staff_can_create_a_payment_link_without_exceeding_the_due_amount(): void
    {
        $this->actingAs(User::query()->findOrFail(1));

        $this->postJson('/api/sales-orders/1/payment-links', [
            'amount' => 200,
        ])
            ->assertCreated()
            ->assertJsonPath('data.amount', '200.00')
            ->assertJsonStructure([
                'data' => ['link_token', 'pay_url', 'amount', 'currency', 'status'],
            ]);

        $this->postJson('/api/sales-orders/1/payment-links', [
            'amount' => 201,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('amount');
    }

    public function test_valid_success_and_ipn_callbacks_post_one_payment_only(): void
    {
        $transaction = $this->createTransaction(200);
        $validation = $this->validValidation($transaction);
        $service = new class($validation) extends SslCommerzService
        {
            public function __construct(private readonly array $validation) {}

            public function validatePayment(string $valId): array
            {
                return $this->validation;
            }
        };
        $controller = new SslCommerzPaymentController($service);

        $response = $controller->success(Request::create('/api/payment/success', 'POST', [
            'tran_id' => $transaction->tran_id,
            'val_id' => 'VAL-TEST-200',
        ]));
        $this->assertStringContainsString('/payment/success', $response->getTargetUrl());

        $this->assertDatabaseCount('customer_payments', 2);
        $this->assertDatabaseHas('payment_transactions', [
            'id' => $transaction->id,
            'status' => 'success',
        ]);
        $this->assertDatabaseHas('sales_orders', [
            'id' => 1,
            'paid_amount' => 500,
            'payment_status' => 'paid',
        ]);

        $ipnResponse = $controller->ipn(Request::create('/api/payment/ipn', 'POST', [
            'tran_id' => $transaction->tran_id,
            'val_id' => 'VAL-TEST-200',
        ]));
        $this->assertSame(200, $ipnResponse->getStatusCode());

        $this->assertDatabaseCount('customer_payments', 2);
        $this->assertDatabaseHas('payment_transactions', [
            'id' => $transaction->id,
            'status' => 'success',
        ]);
    }

    public function test_risk_hold_does_not_post_a_customer_payment(): void
    {
        $transaction = $this->createTransaction(100);
        $validation = $this->validValidation($transaction);
        $validation['risk_level'] = '1';
        $service = new class($validation) extends SslCommerzService
        {
            public function __construct(private readonly array $validation) {}

            public function validatePayment(string $valId): array
            {
                return $this->validation;
            }
        };
        $controller = new SslCommerzPaymentController($service);

        $response = $controller->success(Request::create('/api/payment/success', 'POST', [
            'tran_id' => $transaction->tran_id,
            'val_id' => 'VAL-TEST-200',
        ]));
        $this->assertStringContainsString('/payment/risk', $response->getTargetUrl());

        $this->assertDatabaseCount('customer_payments', 1);
        $this->assertDatabaseHas('payment_transactions', [
            'id' => $transaction->id,
            'status' => 'risk_hold',
        ]);
    }

    public function test_fail_callback_does_not_overwrite_a_successful_transaction(): void
    {
        $transaction = $this->createTransaction(200);
        $transaction->update(['status' => 'success']);

        $this->post('/api/payment/fail', [
            'tran_id' => $transaction->tran_id,
        ])
            ->assertRedirectContains('/payment/failed');

        $this->assertDatabaseHas('payment_transactions', [
            'id' => $transaction->id,
            'status' => 'success',
        ]);
    }

    private function createTransaction(float $amount): PaymentTransaction
    {
        return PaymentTransaction::query()->create([
            'sales_order_id' => 1,
            'tran_id' => 'SCX-TEST-'.$amount,
            'link_token' => str_repeat('a', 64),
            'amount' => $amount,
            'currency' => 'BDT',
            'status' => 'initiated',
            'created_by' => 1,
        ]);
    }

    private function validValidation(PaymentTransaction $transaction): array
    {
        return [
            'status' => 'VALID',
            'tran_id' => $transaction->tran_id,
            'val_id' => 'VAL-TEST-200',
            'amount' => $transaction->amount,
            'currency' => 'BDT',
            'bank_tran_id' => 'BANK-TEST-200',
            'card_type' => 'bKash',
            'risk_level' => '0',
        ];
    }
}
