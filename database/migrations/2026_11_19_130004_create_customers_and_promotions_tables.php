<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable()->index();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('tier', 20)->default('Bronze'); // Bronze, Silver, Gold, Platinum
            $table->integer('loyalty_points')->default(0);
            $table->decimal('credit_limit', 15, 2)->default(0.00); // Kasbon limit
            $table->decimal('current_credit', 15, 2)->default(0.00); // Current Kasbon balance
            $table->timestamps();
        });

        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->nullable()->constrained('outlets')->nullOnDelete();
            $table->string('name');
            $table->string('code')->nullable()->unique(); // Voucher / coupon code
            $table->string('type', 30); // discount_percent, discount_fixed, buy_x_get_y, happy_hour
            $table->decimal('min_purchase', 15, 2)->default(0.00);
            $table->decimal('discount_value', 15, 2)->default(0.00); // e.g. 10 (%) or 15000 (fixed)
            $table->decimal('max_discount', 15, 2)->nullable();
            $table->integer('buy_qty')->nullable();
            $table->integer('free_qty')->nullable();
            $table->foreignId('free_product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->time('start_time')->nullable(); // For Happy Hour
            $table->time('end_time')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('customers');
    }
};
