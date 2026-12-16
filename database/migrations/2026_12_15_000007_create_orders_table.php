<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('address_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('has_physical_items')->default(false);
            $table->boolean('has_digital_items')->default(false);
            $table->string('shipping_recipient_name')->nullable();
            $table->string('shipping_phone', 25)->nullable();
            $table->text('shipping_address_text')->nullable();
            $table->decimal('subtotal', 15, 2);
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->enum('status', [
                'pending_payment',
                'processing',
                'shipped',
                'completed',
                'cancelled',
            ])->default('pending_payment');
            $table->enum('shipping_status', [
                'not_required',
                'pending',
                'packed',
                'shipped',
                'delivered',
            ])->default('not_required');
            $table->string('tracking_number', 80)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
