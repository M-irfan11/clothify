<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('packing_cartons', function (Blueprint $table) {
            $table->id();
            $table->string('carton_no', 30)->unique();

            $table->foreignId('sales_order_id')
                ->constrained('sales_orders')
                ->restrictOnDelete();

            $table->foreignId('shipment_id')
                ->nullable()
                ->constrained('shipments')
                ->nullOnDelete();

            $table->decimal('gross_weight', 10, 3)->nullable(); // kg
            $table->decimal('net_weight', 10, 3)->nullable();   // kg

            $table->string('status', 20)->default('open'); // open, packed, shipped

            $table->foreignId('packed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packing_cartons');
    }
};
