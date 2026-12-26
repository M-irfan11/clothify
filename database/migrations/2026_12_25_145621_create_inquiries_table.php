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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->uuid('inquiry_number')->unique();
            $table->string('type', 20);
            $table->string('name', 150);
            $table->string('company_name', 180)->nullable();
            $table->string('email', 254);
            $table->string('phone', 40)->nullable();
            $table->string('country', 100)->nullable();
            $table->text('message');
            $table->string('attachment_path')->nullable();
            $table->string('status', 20)->default('new');
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
