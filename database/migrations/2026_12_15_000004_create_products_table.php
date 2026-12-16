<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku', 80)->unique();
            $table->enum('product_type', ['physical', 'digital'])->default('physical');
            $table->decimal('price', 15, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('weight_grams')->default(0);
            $table->string('digital_file_path')->nullable();
            $table->string('digital_file_name')->nullable();
            $table->string('image')->nullable();
            $table->text('description');
            $table->string('seller_name')->default('Marketplace Official Store');
            $table->string('seller_city', 100)->default('Bandar Lampung');
            $table->decimal('seller_rating', 3, 2)->default(4.90);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_recommended')->default(false);
            $table->unsignedInteger('sold_count')->default(0);
            $table->timestamps();

            $table->index(['product_type', 'is_active']);
            $table->index('is_recommended');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
