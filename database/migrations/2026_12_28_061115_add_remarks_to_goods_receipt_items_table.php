<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('goods_receipt_items')) {
            Schema::create('goods_receipt_items', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('goods_receipt_id')->constrained('goods_receipts')->cascadeOnDelete();
                $table->foreignId('purchase_order_item_id')->constrained('purchase_order_items')->restrictOnDelete();
                $table->foreignId('material_id')->constrained('materials')->restrictOnDelete();
                $table->decimal('received_qty', 12, 3);
                $table->decimal('accepted_qty', 12, 3)->default(0);
                $table->decimal('rejected_qty', 12, 3)->default(0);
                $table->string('remarks', 255)->nullable();
                $table->timestamps();
                $table->unique(['goods_receipt_id', 'purchase_order_item_id'], 'gri_receipt_po_item_unique');
            });

            return;
        }

        if (Schema::hasColumn('goods_receipt_items', 'remarks')) {
            return;
        }

        Schema::table('goods_receipt_items', function (Blueprint $table): void {
            $table->string('remarks', 255)->nullable()->after('rejected_qty');
        });
    }

    public function down(): void
    {
        Schema::table('goods_receipt_items', function (Blueprint $table): void {
            $table->dropColumn('remarks');
        });
    }
};
