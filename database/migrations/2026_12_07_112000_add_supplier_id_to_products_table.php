<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'supplier_id')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->foreignId('supplier_id')
                    ->nullable()
                    ->after('category_id')
                    ->constrained('suppliers')
                    ->nullOnDelete();
            });
        }

        // Backfill supplier_id on existing products based on category/brand
        $suppliers = DB::table('suppliers')->get();
        if ($suppliers->isEmpty()) {
            return;
        }

        $amplangSupplierId = $suppliers->firstWhere('email', 'sentra.amplang@umkmkaltim.id')?->id
            ?? $suppliers->first()?->id;
        $kriyaSupplierId = $suppliers->firstWhere('email', 'kriya@tenunkaltim.id')?->id
            ?? $amplangSupplierId;

        $kafeSupplierId = $suppliers->firstWhere('email', 'roastery@ethamnusantara.id')?->id;
        if (! $kafeSupplierId && DB::table('products')->exists()) {
            $kafeSupplierId = DB::table('suppliers')->insertGetId([
                'name' => 'Etham Roastery & Pemasok Kafe',
                'contact_person' => 'Rizky',
                'phone' => '0541-742233',
                'email' => 'roastery@ethamnusantara.id',
                'address' => 'Jl. Pahlawan No. 12, Samarinda, Kalimantan Timur',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $categories = DB::table('categories')->pluck('slug', 'id');

        foreach (DB::table('products')->whereNull('supplier_id')->get() as $product) {
            $catSlug = $categories[$product->category_id] ?? '';
            $brand = strtolower((string) ($product->brand ?? ''));

            $supplierId = $amplangSupplierId;
            if (str_contains($catSlug, 'batik') || str_contains($catSlug, 'kriya') || str_contains($brand, 'kriya')) {
                $supplierId = $kriyaSupplierId;
            } elseif (str_contains($catSlug, 'kopi') || str_contains($catSlug, 'kafe') || str_contains($brand, 'roastery')) {
                $supplierId = $kafeSupplierId ?? $amplangSupplierId;
            }

            if ($supplierId) {
                DB::table('products')->where('id', $product->id)->update(['supplier_id' => $supplierId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'supplier_id')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('supplier_id');
            });
        }
    }
};
