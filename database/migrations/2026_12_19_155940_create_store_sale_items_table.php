
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_sale_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('store_sale_id')
                ->constrained('store_sales')
                ->restrictOnDelete();

            $table->foreignId('store_product_id')
                ->constrained('store_products')
                ->restrictOnDelete();

            // اطلاعات محصول در زمان ثبت فاکتور
            $table->string('product_name');
            $table->string('product_code');

            $table->unsignedInteger('quantity');

            // قیمت خرید در زمان ثبت فاکتور
            $table->decimal('purchase_price', 15, 2);

            // قیمت واقعی فروش هر واحد
            $table->decimal('selling_price', 15, 2);

            // مبلغ کل این ردیف
            $table->decimal('total_price', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_sale_items');
    }
};
