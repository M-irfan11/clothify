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
        Schema::create('finished_goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_no', 30)->unique();
            $table->foreignId('production_order_id')->constrained()->restrictOnDelete();
            $table->foreignId('quality_inspection_id')
                ->constrained('quality_inspections')
                ->restrictOnDelete();
            $table->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $table->foreignId('product_variant_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_cost', 18, 2)->nullable();
            $table->string('status', 20)->default('draft');
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->string('remarks', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['production_order_id', 'status']);
            $table->index(['quality_inspection_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finished_goods_receipts');
    }
};
