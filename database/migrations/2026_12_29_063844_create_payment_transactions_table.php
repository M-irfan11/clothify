<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_id')
                ->constrained('sales_orders')
                ->restrictOnDelete();
            $table->string('tran_id', 100)->unique();
            $table->string('link_token', 64)->unique();
            $table->decimal('amount', 18, 2);
            $table->string('currency', 3)->default('BDT');
            $table->string('status', 20)->default('initiated');
            $table->string('val_id', 100)->nullable();
            $table->string('bank_tran_id', 100)->nullable();
            $table->string('card_type', 100)->nullable();
            $table->json('gateway_response')->nullable();
            $table->foreignId('customer_payment_id')
                ->nullable()
                ->unique()
                ->constrained('customer_payments')
                ->nullOnDelete();
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
