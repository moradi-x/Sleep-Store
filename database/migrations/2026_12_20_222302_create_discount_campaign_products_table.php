<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discount_campaign_products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('campaign_id')
                ->constrained('discount_campaigns')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->enum('discount_type', ['percent', 'fixed']);
            $table->unsignedBigInteger('discount_value');

            $table->unsignedBigInteger('max_discount_amount')->nullable();

            $table->timestamps();

            $table->unique(['campaign_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_campaign_products');
    }
};
