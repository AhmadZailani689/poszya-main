<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outlets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('currency', 10)->default('IDR');
            $table->string('timezone', 50)->default('Asia/Jakarta');
            $table->decimal('tax_percentage', 5, 2)->default(11.00); // e.g. PPN 11%
            $table->decimal('service_charge_percentage', 5, 2)->default(0.00);
            $table->boolean('is_tax_inclusive')->default(false);
            $table->string('invoice_prefix', 10)->default('INV');
            $table->text('receipt_header')->nullable();
            $table->text('receipt_footer')->nullable();
            $table->string('printer_type', 20)->default('thermal_80mm'); // thermal_58mm, thermal_80mm
            $table->string('printer_ip')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outlets');
    }
};
