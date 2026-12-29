<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_no', 30)->unique();

            $table->foreignId('purchase_order_id')
                ->constrained('purchase_orders')
                ->restrictOnDelete();

            $table->decimal('amount', 18, 2);
            $table->date('payment_date');
            $table->enum('method', ['cash', 'bank', 'cheque', 'mobile']);
            $table->string('reference_no', 80)->nullable();
            $table->enum('status', ['posted', 'cancelled'])->default('posted');

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('remarks')->nullable();
            $table->timestamps();
        });

        // amount অবশ্যই ০ এর বেশি হবে
        DB::statement('ALTER TABLE supplier_payments ADD CONSTRAINT chk_supplier_payments_amount CHECK (amount > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_payments');
    }
};
