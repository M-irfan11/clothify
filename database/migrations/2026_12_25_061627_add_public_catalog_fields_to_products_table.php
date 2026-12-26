<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('moq')->default(1);
        });

        DB::table('products')
            ->select(['id', 'product_name'])
            ->orderBy('id')
            ->chunk(100, function ($products): void {
                foreach ($products as $product) {
                    $slug = Str::slug((string) $product->product_name);
                    $slug = $slug !== '' ? $slug : 'product';
                    $slug = Str::limit($slug, 220, '');

                    DB::table('products')
                        ->where('id', $product->id)
                        ->update(['slug' => $slug.'-'.$product->id]);
                }
            });

        Schema::table('products', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'is_published', 'is_featured', 'moq']);
        });
    }
};
