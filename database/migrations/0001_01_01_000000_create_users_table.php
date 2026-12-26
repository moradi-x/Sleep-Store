
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // اطلاعات شخصی
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();

            // اطلاعات ورود
            $table->string('phone', 20)->unique();
            $table->string('password')->nullable();

            // سطح دسترسی و وضعیت حساب
            $table->enum('role', ['admin', 'user'])->default('user');
            $table->boolean('is_active')->default(true);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
