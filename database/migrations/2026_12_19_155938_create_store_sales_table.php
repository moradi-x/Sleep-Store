
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_sales', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_number')->unique();

            $table->decimal('total_amount', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('final_amount', 15, 2);

            $table->timestamp('sold_at');

            // برای جلوگیری از برگشت چندباره موجودی هنگام لغو فاکتور
            $table->boolean('is_cancelled')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_sales');
    }
};
