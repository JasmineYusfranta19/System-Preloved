<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_shop_shippings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->decimal('shipping_cost', 10, 2)->default(0);
            $table->string('estimated_days', 50)->nullable();
            $table->timestamps();

            $table->unique(['order_id', 'shop_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_shop_shippings');
    }
};
