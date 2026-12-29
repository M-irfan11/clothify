<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_no', 30)->unique();
            $table->foreignId('sales_order_id')
                ->constrained('sales_orders')
                ->restrictOnDelete();
            $table->decimal('amount', 18, 2);
            $table->date('payment_date');
            $table->string('method', 20);   // cash, bank, cheque, mobile
            $table->string('reference_no', 80)->nullable();
            $table->string('status', 20)->default('posted'); // posted, cancelled
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->string('remarks', 255)->nullable();
            $table->timestamps();
        });

        // amount > 0 (MySQL 8.0.16+ / MariaDB 10.2.1+)
        DB::statement('ALTER TABLE customer_payments ADD CONSTRAINT chk_customer_payments_amount CHECK (amount > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_payments');
    }
};
