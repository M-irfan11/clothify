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
        Schema::create('packing_carton_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('packing_carton_id')
                ->constrained('packing_cartons')
                ->cascadeOnDelete();

            $table->foreignId('sales_order_item_id')
                ->constrained('sale_order_items')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity');

            $table->timestamps();

            $table->unique(
                ['packing_carton_id', 'sales_order_item_id'],
                'carton_item_unique',
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packing_carton_items');
    }
};
