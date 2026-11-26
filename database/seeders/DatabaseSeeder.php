<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductStock;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Permissions
        $roles = [
            'admin' => ['manage outlets', 'manage users', 'manage products', 'manage inventory', 'manage promotions', 'access pos', 'void order', 'view reports', 'manage shifts'],
            'supervisor' => ['manage products', 'manage inventory', 'access pos', 'void order', 'view reports', 'manage shifts'],
            'cashier' => ['access pos', 'manage shifts'],
            'warehouse' => ['manage inventory', 'manage purchase orders'],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            foreach ($perms as $permName) {
                $perm = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
                $role->givePermissionTo($perm);
            }
        }

        // 2. Outlets
        $outletPusat = Outlet::create([
            'name' => 'Poszya Flagship Store - Jakarta',
            'code' => 'OUT-JKT01',
            'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan',
            'phone' => '021-5551234',
            'email' => 'jkt01@poszya.com',
            'currency' => 'IDR',
            'timezone' => 'Asia/Jakarta',
            'tax_percentage' => 11.00,
            'service_charge_percentage' => 5.00,
            'is_tax_inclusive' => false,
            'invoice_prefix' => 'INV-JKT',
            'receipt_header' => "POSZYA COFFEE & EATERY\nTaste The Quality Experience",
            'receipt_footer' => "Terima Kasih Atas Kunjungan Anda\nFollow IG @poszya.id",
            'printer_type' => 'thermal_80mm',
            'is_active' => true,
        ]);

        $outletBandung = Outlet::create([
            'name' => 'Poszya Branch - Bandung',
            'code' => 'OUT-BDG01',
            'address' => 'Jl. R.E. Martadinata No. 88, Bandung',
            'phone' => '022-7775678',
            'email' => 'bdg01@poszya.com',
            'currency' => 'IDR',
            'timezone' => 'Asia/Jakarta',
            'tax_percentage' => 10.00,
            'service_charge_percentage' => 0.00,
            'is_tax_inclusive' => true,
            'invoice_prefix' => 'INV-BDG',
            'receipt_header' => "POSZYA BANDUNG\nKopi & Cerita",
            'receipt_footer' => "Hatur Nuhun Sadayana!",
            'printer_type' => 'thermal_58mm',
            'is_active' => true,
        ]);

        // 3. Users
        $admin = User::create([
            'outlet_id' => $outletPusat->id,
            'name' => 'Super Admin Poszya',
            'email' => 'admin@poszya.com',
            'password' => Hash::make('password'),
            'pin_code' => Hash::make('123456'),
            'phone' => '081234567890',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        $supervisor = User::create([
            'outlet_id' => $outletPusat->id,
            'name' => 'Supervisor Doni',
            'email' => 'supervisor@poszya.com',
            'password' => Hash::make('password'),
            'pin_code' => Hash::make('888888'),
            'phone' => '081298765432',
            'is_active' => true,
        ]);
        $supervisor->assignRole('supervisor');

        $kasir = User::create([
            'outlet_id' => $outletPusat->id,
            'name' => 'Kasir Sarah',
            'email' => 'kasir@poszya.com',
            'password' => Hash::make('password'),
            'pin_code' => Hash::make('111111'),
            'phone' => '081311112222',
            'is_active' => true,
        ]);
        $kasir->assignRole('cashier');

        $gudang = User::create([
            'outlet_id' => $outletPusat->id,
            'name' => 'Staf Gudang Budi',
            'email' => 'gudang@poszya.com',
            'password' => Hash::make('password'),
            'pin_code' => Hash::make('222222'),
            'phone' => '081333334444',
            'is_active' => true,
        ]);
        $gudang->assignRole('warehouse');

        // 4. Units
        $unitCup = Unit::create(['name' => 'Cup', 'symbol' => 'Cup']);
        $unitPcs = Unit::create(['name' => 'Piece', 'symbol' => 'Pcs']);
        $unitPorsi = Unit::create(['name' => 'Porsi', 'symbol' => 'Porsi']);
        $unitBox = Unit::create(['name' => 'Box', 'symbol' => 'Box']);

        // 5. Brands
        $brandPoszya = Brand::create(['name' => 'Poszya Special', 'slug' => 'poszya-special', 'description' => 'Original crafted creations']);
        $brandArtisan = Brand::create(['name' => 'Artisan Roastery', 'slug' => 'artisan-roastery', 'description' => 'Specialty Coffee Beans']);

        // 6. Categories
        $catCoffee = Category::create(['name' => 'Coffee & Beverages', 'slug' => 'coffee-beverages', 'icon' => 'fa-coffee']);
        $catFood = Category::create(['name' => 'Meals & Food', 'slug' => 'meals-food', 'icon' => 'fa-utensils']);
        $catPastry = Category::create(['name' => 'Bakery & Pastry', 'slug' => 'bakery-pastry', 'icon' => 'fa-bread-slice']);
        $catSnack = Category::create(['name' => 'Snacks & Bites', 'slug' => 'snacks-bites', 'icon' => 'fa-cookie']);

        // 7. Products
        $productsData = [
            [
                'name' => 'Caffe Latte Art',
                'category_id' => $catCoffee->id,
                'brand_id' => $brandArtisan->id,
                'unit_id' => $unitCup->id,
                'sku' => 'BEV-LAT-001',
                'barcode' => '8991001001',
                'cogs' => 12000,
                'selling_price' => 32000,
                'has_variant' => true,
                'variants' => [
                    ['name' => 'Hot Reguler', 'sku' => 'BEV-LAT-001-HOT', 'barcode' => '89910010011', 'additional_price' => 0, 'cogs' => 12000],
                    ['name' => 'Iced Large', 'sku' => 'BEV-LAT-001-ICE', 'barcode' => '89910010012', 'additional_price' => 4000, 'cogs' => 14000],
                ],
                'stock' => 150,
            ],
            [
                'name' => 'Caramel Macchiato',
                'category_id' => $catCoffee->id,
                'brand_id' => $brandArtisan->id,
                'unit_id' => $unitCup->id,
                'sku' => 'BEV-MAC-002',
                'barcode' => '8991001002',
                'cogs' => 14000,
                'selling_price' => 38000,
                'has_variant' => false,
                'stock' => 120,
            ],
            [
                'name' => 'Espresso Single Shot',
                'category_id' => $catCoffee->id,
                'brand_id' => $brandArtisan->id,
                'unit_id' => $unitCup->id,
                'sku' => 'BEV-ESP-003',
                'barcode' => '8991001003',
                'cogs' => 6000,
                'selling_price' => 18000,
                'has_variant' => false,
                'stock' => 200,
            ],
            [
                'name' => 'Matcha Green Tea Latte',
                'category_id' => $catCoffee->id,
                'brand_id' => $brandPoszya->id,
                'unit_id' => $unitCup->id,
                'sku' => 'BEV-MTC-004',
                'barcode' => '8991001004',
                'cogs' => 15000,
                'selling_price' => 35000,
                'has_variant' => false,
                'stock' => 90,
            ],
            [
                'name' => 'Nasi Goreng Wagyu Spesial',
                'category_id' => $catFood->id,
                'brand_id' => $brandPoszya->id,
                'unit_id' => $unitPorsi->id,
                'sku' => 'FOD-NGW-001',
                'barcode' => '8992002001',
                'cogs' => 28000,
                'selling_price' => 58000,
                'has_variant' => false,
                'stock' => 75,
            ],
            [
                'name' => 'Spaghetti Aglio Olio Smoked Beef',
                'category_id' => $catFood->id,
                'brand_id' => $brandPoszya->id,
                'unit_id' => $unitPorsi->id,
                'sku' => 'FOD-SPG-002',
                'barcode' => '8992002002',
                'cogs' => 22000,
                'selling_price' => 48000,
                'has_variant' => false,
                'stock' => 60,
            ],
            [
                'name' => 'Butter Croissant Premium',
                'category_id' => $catPastry->id,
                'brand_id' => $brandPoszya->id,
                'unit_id' => $unitPcs->id,
                'sku' => 'PAS-CRS-001',
                'barcode' => '8993003001',
                'cogs' => 11000,
                'selling_price' => 26000,
                'has_variant' => false,
                'stock' => 45,
            ],
            [
                'name' => 'Pain Au Chocolat',
                'category_id' => $catPastry->id,
                'brand_id' => $brandPoszya->id,
                'unit_id' => $unitPcs->id,
                'sku' => 'PAS-PAC-002',
                'barcode' => '8993003002',
                'cogs' => 13000,
                'selling_price' => 29000,
                'has_variant' => false,
                'stock' => 35,
            ],
            [
                'name' => 'Truffle Fries with Aioli Dip',
                'category_id' => $catSnack->id,
                'brand_id' => $brandPoszya->id,
                'unit_id' => $unitPorsi->id,
                'sku' => 'SNK-FRS-001',
                'barcode' => '8994004001',
                'cogs' => 14000,
                'selling_price' => 32000,
                'has_variant' => false,
                'stock' => 85,
            ],
        ];

        foreach ($productsData as $data) {
            $variants = $data['variants'] ?? [];
            $initialStock = $data['stock'];
            unset($data['variants'], $data['stock']);

            $data['slug'] = Str::slug($data['name']);
            $product = Product::create($data);

            if (!empty($variants)) {
                foreach ($variants as $v) {
                    $variant = ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $v['name'],
                        'sku' => $v['sku'],
                        'barcode' => $v['barcode'],
                        'additional_price' => $v['additional_price'],
                        'cogs' => $v['cogs'],
                    ]);

                    ProductStock::create([
                        'product_id' => $product->id,
                        'variant_id' => $variant->id,
                        'outlet_id' => $outletPusat->id,
                        'stock' => intdiv($initialStock, 2),
                        'min_stock' => 10,
                    ]);

                    ProductBatch::create([
                        'product_id' => $product->id,
                        'variant_id' => $variant->id,
                        'outlet_id' => $outletPusat->id,
                        'batch_number' => 'BATCH-' . strtoupper(Str::random(6)),
                        'expired_date' => Carbon::now()->addMonths(6)->toDateString(),
                        'qty_received' => intdiv($initialStock, 2),
                        'qty_remaining' => intdiv($initialStock, 2),
                        'buy_price' => $v['cogs'],
                    ]);
                }
            } else {
                ProductStock::create([
                    'product_id' => $product->id,
                    'variant_id' => null,
                    'outlet_id' => $outletPusat->id,
                    'stock' => $initialStock,
                    'min_stock' => 10,
                ]);

                ProductBatch::create([
                    'product_id' => $product->id,
                    'variant_id' => null,
                    'outlet_id' => $outletPusat->id,
                    'batch_number' => 'BATCH-' . strtoupper(Str::random(6)),
                    'expired_date' => Carbon::now()->addMonths(6)->toDateString(),
                    'qty_received' => $initialStock,
                    'qty_remaining' => $initialStock,
                    'buy_price' => $product->cogs,
                ]);
            }
        }

        // 8. Customers
        $custBudi = Customer::create([
            'name' => 'Budi Santoso',
            'phone' => '081211119999',
            'email' => 'budi@example.com',
            'address' => 'Menteng, Jakarta Pusat',
            'tier' => 'Platinum',
            'loyalty_points' => 350,
            'credit_limit' => 2000000,
            'current_credit' => 0,
        ]);

        $custCitra = Customer::create([
            'name' => 'Citra Lestari',
            'phone' => '081322228888',
            'email' => 'citra@example.com',
            'address' => 'Kemang, Jakarta Selatan',
            'tier' => 'Gold',
            'loyalty_points' => 180,
            'credit_limit' => 1000000,
            'current_credit' => 150000,
        ]);

        $custAgus = Customer::create([
            'name' => 'Agus Pratama',
            'phone' => '081533337777',
            'email' => 'agus@example.com',
            'address' => 'Tebet, Jakarta Selatan',
            'tier' => 'Silver',
            'loyalty_points' => 50,
            'credit_limit' => 500000,
            'current_credit' => 0,
        ]);

        // 9. Promotions
        Promotion::create([
            'outlet_id' => null,
            'name' => 'Diskon Pembukaan 10%',
            'code' => 'DISKON10',
            'type' => 'discount_percent',
            'min_purchase' => 50000,
            'discount_value' => 10,
            'max_discount' => 20000,
            'is_active' => true,
        ]);

        Promotion::create([
            'outlet_id' => null,
            'name' => 'Potongan Langsung 5 Ribu',
            'code' => 'HEMAT5K',
            'type' => 'discount_fixed',
            'min_purchase' => 40000,
            'discount_value' => 5000,
            'max_discount' => 5000,
            'is_active' => true,
        ]);

        // 10. Suppliers
        Supplier::create([
            'name' => 'PT Kopi Nusantara Specialty',
            'contact_person' => 'Hendra',
            'phone' => '021-88991122',
            'email' => 'sales@kopinusantara.co.id',
            'address' => 'Kawasan Industri Pulogadung, Jakarta',
        ]);

        Supplier::create([
            'name' => 'CV Sumber Dairy & Bakery',
            'contact_person' => 'Irene',
            'phone' => '021-77884433',
            'email' => 'order@sumberdairy.com',
            'address' => 'Daan Mogot, Jakarta Barat',
        ]);
    }
}
