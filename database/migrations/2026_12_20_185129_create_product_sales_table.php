
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_sales', function (Blueprint $table) {
            $table->id();

            // حراج کلی محصول
            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->restrictOnDelete();

            // حراج یک تنوع مشخص
            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('product_variants')
                ->restrictOnDelete();

            // نوع تخفیف: درصدی یا مبلغ ثابت
            $table->enum('discount_type', ['percent', 'fixed']);

            // مقدار تخفیف
            $table->unsignedBigInteger('discount_value');

            // زمان شروع و پایان حراج
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');

            // وضعیت فعال بودن حراج
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['is_active', 'starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_sales');
    }
};
