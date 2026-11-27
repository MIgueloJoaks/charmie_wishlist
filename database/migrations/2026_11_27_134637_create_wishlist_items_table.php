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
        Schema::create('wishlist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('store_name')->nullable();
            $table->text('product_url');
            $table->text('image_url')->nullable();
            $table->decimal('estimated_price', 12, 2)->nullable();
            $table->string('currency', 10)->default('COP');
            $table->enum('priority', ['high', 'medium', 'low'])->default('medium');
            $table->text('notes')->nullable();
            $table->foreignId('reserved_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reserved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlist_items');
    }
};
