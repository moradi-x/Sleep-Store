<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('discount_campaign_variant_overrides')) {
            Schema::create('discount_campaign_variant_overrides', function (Blueprint $table) {
                $table->id();

                $table->foreignId('campaign_id')
                    ->constrained('discount_campaigns')
                    ->cascadeOnDelete();

                $table->foreignId('product_variant_id')
                    ->constrained('product_variants')
                    ->restrictOnDelete();

                $table->enum('discount_type', ['percent', 'fixed']);
                $table->unsignedBigInteger('discount_value');

                $table->unsignedBigInteger('max_discount_amount')->nullable();

                $table->timestamps();
            });
        }

        Schema::table('discount_campaign_variant_overrides', function (Blueprint $table) {
            $table->unique(
                ['campaign_id', 'product_variant_id'],
                'dc_variant_campaign_variant_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_campaign_variant_overrides');
    }
};
