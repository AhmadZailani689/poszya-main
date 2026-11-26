<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('outlet_id')->constrained('outlets')->restrictOnDelete();
            $table->decimal('start_cash', 15, 2)->default(0.00); // Opening Float
            $table->decimal('end_cash_system', 15, 2)->nullable(); // Expected Cash
            $table->decimal('end_cash_actual', 15, 2)->nullable(); // Actual physical cash
            $table->decimal('variance', 15, 2)->nullable(); // Difference: actual - expected
            $table->text('notes')->nullable();
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            $table->string('status', 20)->default('open'); // open, closed
            $table->timestamps();

            $table->index(['user_id', 'outlet_id', 'status']);
        });

        Schema::create('shift_cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_id')->constrained('shifts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('type', 20); // paid_in, paid_out
            $table->decimal('amount', 15, 2);
            $table->string('reason');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_cash_transactions');
        Schema::dropIfExists('shifts');
    }
};
