<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goods_receipts', function (Blueprint $table): void {
            $table->id();
            $table->string('grn_no', 30)->unique();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->restrictOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->restrictOnDelete();
            $table->string('challan_no', 50)->nullable();
            $table->date('received_date');
            $table->string('status', 20)->default('draft');
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->string('remarks', 255)->nullable();
            $table->timestamps();
            $table->index(['purchase_order_id', 'status']);
            $table->index(['warehouse_id', 'received_date']);
        });

        Schema::create('goods_receipt_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('goods_receipt_id')
                ->constrained('goods_receipts')
                ->cascadeOnDelete();

            $table->foreignId('purchase_order_item_id')
                ->constrained('purchase_order_items')
                ->restrictOnDelete();

            $table->foreignId('material_id')
                ->constrained('materials')
                ->restrictOnDelete();

            $table->decimal('received_qty', 12, 3);
            $table->decimal('accepted_qty', 12, 3)->default(0); // QC pass
            $table->decimal('rejected_qty', 12, 3)->default(0); // QC fail
            $table->string('remarks', 255)->nullable();
            $table->timestamps();

            // custom নাম, কারণ default নামটা MySQL-এর ৬৪ অক্ষরের সীমা ছাড়িয়ে যায়
            $table->unique(
                ['goods_receipt_id', 'purchase_order_item_id'],
                'gri_receipt_po_item_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goods_receipt_items');
        Schema::dropIfExists('goods_receipts');
    }
};
