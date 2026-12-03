<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Simplify RBAC: store role directly on users instead of 5 Spatie tables
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('role', 30)->default('cashier')->index()->after('outlet_id');
            });
        }

        if (Schema::hasTable('model_has_roles') && Schema::hasTable('roles')) {
            $roleMap = DB::table('roles')->pluck('name', 'id');
            $assignments = DB::table('model_has_roles')
                ->where('model_type', 'App\\Models\\User')
                ->get();

            foreach ($assignments as $assignment) {
                $roleName = $roleMap[$assignment->role_id] ?? null;
                if ($roleName) {
                    DB::table('users')
                        ->where('id', $assignment->model_id)
                        ->update(['role' => $roleName]);
                }
            }
        }

        Schema::dropIfExists('role_has_permissions');
        Schema::dropIfExists('model_has_roles');
        Schema::dropIfExists('model_has_permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('permissions');

        // 2. Fold brands and units into products
        Schema::table('products', function (Blueprint $table): void {
            if (! Schema::hasColumn('products', 'brand')) {
                $table->string('brand', 100)->nullable()->after('category_id');
            }
            if (! Schema::hasColumn('products', 'unit')) {
                $table->string('unit', 30)->default('pcs')->after('brand');
            }
        });

        $brandMap = Schema::hasTable('brands') ? DB::table('brands')->pluck('name', 'id') : collect();
        $unitMap = Schema::hasTable('units') ? DB::table('units')->pluck('symbol', 'id') : collect();

        if (Schema::hasColumn('products', 'brand_id') || Schema::hasColumn('products', 'unit_id')) {
            foreach (DB::table('products')->get() as $product) {
                $updates = [];
                if (property_exists($product, 'brand_id') && $product->brand_id) {
                    $updates['brand'] = $brandMap[$product->brand_id] ?? null;
                }
                if (property_exists($product, 'unit_id') && $product->unit_id) {
                    $updates['unit'] = $unitMap[$product->unit_id] ?? 'pcs';
                }
                if (! empty($updates)) {
                    DB::table('products')->where('id', $product->id)->update($updates);
                }
            }

            Schema::table('products', function (Blueprint $table): void {
                if (Schema::hasColumn('products', 'brand_id')) {
                    $table->dropConstrainedForeignId('brand_id');
                }
                if (Schema::hasColumn('products', 'unit_id')) {
                    $table->dropConstrainedForeignId('unit_id');
                }
            });
        }

        Schema::dropIfExists('brands');
        Schema::dropIfExists('units');

        // 3. Fold order_payments and parked_orders into orders
        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'payment_reference')) {
                $table->string('payment_reference', 100)->nullable()->after('payment_status');
            }
            if (! Schema::hasColumn('orders', 'split_payments')) {
                $table->json('split_payments')->nullable()->after('payment_reference');
            }
            if (! Schema::hasColumn('orders', 'reference_name')) {
                $table->string('reference_name', 100)->nullable()->after('notes');
            }
            if (! Schema::hasColumn('orders', 'cart_data')) {
                $table->json('cart_data')->nullable()->after('reference_name');
            }
        });

        if (Schema::hasTable('order_payments')) {
            $paymentsByOrder = DB::table('order_payments')->get()->groupBy('order_id');
            foreach ($paymentsByOrder as $orderId => $payments) {
                $first = $payments->first();
                $splitPayload = $payments->map(fn ($p): array => [
                    'method' => $p->payment_method,
                    'amount' => (float) $p->amount,
                    'reference' => $p->reference_number,
                ])->values()->all();

                DB::table('orders')->where('id', $orderId)->update([
                    'payment_reference' => $first?->reference_number,
                    'split_payments' => count($splitPayload) > 1 ? json_encode($splitPayload) : null,
                ]);
            }
        }

        if (Schema::hasTable('parked_orders')) {
            foreach (DB::table('parked_orders')->get() as $parked) {
                DB::table('orders')->insert([
                    'uuid' => (string) Str::uuid(),
                    'invoice_number' => 'HOLD-'.$parked->id.'-'.Str::upper(Str::random(5)),
                    'outlet_id' => $parked->outlet_id,
                    'user_id' => $parked->user_id,
                    'customer_id' => $parked->customer_id,
                    'shift_id' => null,
                    'subtotal' => 0,
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'service_charge_amount' => 0,
                    'loyalty_points_redeemed' => 0,
                    'loyalty_discount_amount' => 0,
                    'total' => 0,
                    'paid_amount' => 0,
                    'change_amount' => 0,
                    'payment_method' => 'parked',
                    'payment_status' => 'parked',
                    'reference_name' => $parked->reference_name,
                    'cart_data' => $parked->cart_data,
                    'created_at' => $parked->created_at,
                    'updated_at' => $parked->updated_at,
                ]);
            }
        }

        Schema::dropIfExists('order_payments');
        Schema::dropIfExists('parked_orders');

        // 4. Fold shift_cash_transactions into shifts.cash_transactions JSON
        if (! Schema::hasColumn('shifts', 'cash_transactions')) {
            Schema::table('shifts', function (Blueprint $table): void {
                $table->json('cash_transactions')->nullable()->after('notes');
            });
        }

        if (Schema::hasTable('shift_cash_transactions')) {
            $userNames = DB::table('users')->pluck('name', 'id');
            $trxByShift = DB::table('shift_cash_transactions')->get()->groupBy('shift_id');

            foreach ($trxByShift as $shiftId => $transactions) {
                $list = $transactions->map(fn ($t): array => [
                    'id' => (string) $t->id,
                    'user_id' => $t->user_id,
                    'user_name' => $userNames[$t->user_id] ?? 'Kasir',
                    'type' => $t->type,
                    'amount' => (float) $t->amount,
                    'reason' => $t->reason,
                    'created_at' => (string) $t->created_at,
                ])->values()->all();

                DB::table('shifts')->where('id', $shiftId)->update([
                    'cash_transactions' => json_encode($list),
                ]);
            }
        }

        Schema::dropIfExists('shift_cash_transactions');

        // 5. Drop unused framework cache/queue/session tables (configured to file & sync)
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('sessions');
    }

    public function down(): void
    {
        // Forward-only simplification migration
    }
};
