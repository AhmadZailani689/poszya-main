<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductStock;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Shift;
use App\Models\ShiftCashTransaction;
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
        $this->seedRolesAndPermissions();
        [$outletPusat, $outletBandung] = $this->seedOutlets();
        [$admin, $supervisor, $kasir, $gudang] = $this->seedUsers($outletPusat, $outletBandung);
        $products = $this->seedCatalogAndInventory($outletPusat, $outletBandung, $admin);
        $customers = $this->seedCustomersAndPromotions();
        $suppliers = $this->seedSuppliers();
        $this->seedOperationalSamples($outletPusat, $kasir, $gudang, $customers[0], $suppliers[0], $products);
    }

    private function seedRolesAndPermissions(): void
    {
        $roles = [
            'admin' => ['manage outlets', 'manage users', 'manage products', 'manage inventory', 'manage promotions', 'manage purchase orders', 'access pos', 'void order', 'view reports', 'manage shifts'],
            'supervisor' => ['manage products', 'manage inventory', 'access pos', 'void order', 'view reports', 'manage shifts'],
            'cashier' => ['access pos', 'manage shifts'],
            'warehouse' => ['manage inventory', 'manage purchase orders'],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            foreach ($perms as $permName) {
                $perm = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
                if (! $role->hasPermissionTo($perm)) {
                    $role->givePermissionTo($perm);
                }
            }
        }
    }

    /**
     * @return array{0: Outlet, 1: Outlet}
     */
    private function seedOutlets(): array
    {
        $outletPusat = Outlet::firstOrCreate(
            ['code' => 'OUT-JKT01'],
            [
                'name' => 'Poszya Flagship Store - Jakarta',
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
            ]
        );

        $outletBandung = Outlet::firstOrCreate(
            ['code' => 'OUT-BDG01'],
            [
                'name' => 'Poszya Branch - Bandung',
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
                'receipt_footer' => 'Hatur Nuhun Sadayana!',
                'printer_type' => 'thermal_58mm',
                'is_active' => true,
            ]
        );

        return [$outletPusat, $outletBandung];
    }

    /**
     * @return array{0: User, 1: User, 2: User, 3: User}
     */
    private function seedUsers(Outlet $outletPusat, Outlet $outletBandung): array
    {
        $accounts = [
            ['email' => 'admin@poszya.com', 'outlet_id' => $outletPusat->id, 'name' => 'Super Admin Poszya', 'pin' => '123456', 'phone' => '081234567890', 'role' => 'admin'],
            ['email' => 'supervisor@poszya.com', 'outlet_id' => $outletPusat->id, 'name' => 'Supervisor Doni', 'pin' => '888888', 'phone' => '081298765432', 'role' => 'supervisor'],
            ['email' => 'kasir@poszya.com', 'outlet_id' => $outletPusat->id, 'name' => 'Kasir Sarah', 'pin' => '111111', 'phone' => '081311112222', 'role' => 'cashier'],
            ['email' => 'gudang@poszya.com', 'outlet_id' => $outletPusat->id, 'name' => 'Staf Gudang Budi', 'pin' => '222222', 'phone' => '081333334444', 'role' => 'warehouse'],
            ['email' => 'kasir.bdg@poszya.com', 'outlet_id' => $outletBandung->id, 'name' => 'Kasir Rina (Bandung)', 'pin' => '333333', 'phone' => '081344445555', 'role' => 'cashier'],
        ];

        $users = [];
        foreach ($accounts as $acc) {
            $user = User::firstOrCreate(
                ['email' => $acc['email']],
                [
                    'outlet_id' => $acc['outlet_id'],
                    'name' => $acc['name'],
                    'password' => Hash::make('password'),
                    'pin_code' => Hash::make($acc['pin']),
                    'phone' => $acc['phone'],
                    'is_active' => true,
                ]
            );
            $user->syncRoles([$acc['role']]);
            $users[] = $user;
        }

        return [$users[0], $users[1], $users[2], $users[3]];
    }

    /**
     * @return array<int, Product>
     */
    private function seedCatalogAndInventory(Outlet $outletPusat, Outlet $outletBandung, User $admin): array
    {
        $unitCup = Unit::firstOrCreate(['symbol' => 'Cup'], ['name' => 'Cup']);
        $unitPcs = Unit::firstOrCreate(['symbol' => 'Pcs'], ['name' => 'Piece']);
        $unitPorsi = Unit::firstOrCreate(['symbol' => 'Porsi'], ['name' => 'Porsi']);
        Unit::firstOrCreate(['symbol' => 'Box'], ['name' => 'Box']);

        $brandPoszya = Brand::firstOrCreate(['slug' => 'poszya-special'], ['name' => 'Poszya Special']);
        $brandArtisan = Brand::firstOrCreate(['slug' => 'artisan-roastery'], ['name' => 'Artisan Roastery']);

        $catCoffee = Category::firstOrCreate(['slug' => 'coffee-beverages'], ['name' => 'Coffee & Beverages', 'icon' => 'fa-coffee']);
        $catFood = Category::firstOrCreate(['slug' => 'meals-food'], ['name' => 'Meals & Food', 'icon' => 'fa-utensils']);
        $catPastry = Category::firstOrCreate(['slug' => 'bakery-pastry'], ['name' => 'Bakery & Pastry', 'icon' => 'fa-bread-slice']);
        $catSnack = Category::firstOrCreate(['slug' => 'snacks-bites'], ['name' => 'Snacks & Bites', 'icon' => 'fa-cookie']);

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

        $seededProducts = [];
        $outlets = [
            ['outlet' => $outletPusat, 'ratio' => 1.0],
            ['outlet' => $outletBandung, 'ratio' => 0.5],
        ];

        foreach ($productsData as $data) {
            $variants = $data['variants'] ?? [];
            $initialStock = $data['stock'];
            unset($data['variants'], $data['stock']);

            $data['slug'] = Str::slug($data['name']);
            $product = Product::firstOrCreate(['sku' => $data['sku']], $data);
            $seededProducts[] = $product;

            if (! empty($variants)) {
                foreach ($variants as $v) {
                    $variant = ProductVariant::firstOrCreate(
                        ['sku' => $v['sku']],
                        [
                            'product_id' => $product->id,
                            'name' => $v['name'],
                            'barcode' => $v['barcode'],
                            'additional_price' => $v['additional_price'],
                            'cogs' => $v['cogs'],
                        ]
                    );

                    foreach ($outlets as $o) {
                        $qty = (int) floor(intdiv($initialStock, 2) * $o['ratio']);
                        $this->seedStockAndBatch($product->id, $variant->id, $o['outlet']->id, $qty, (float) $v['cogs'], $admin->id);
                    }
                }
            } else {
                foreach ($outlets as $o) {
                    $qty = (int) floor($initialStock * $o['ratio']);
                    $this->seedStockAndBatch($product->id, null, $o['outlet']->id, $qty, (float) $product->cogs, $admin->id);
                }
            }
        }

        return $seededProducts;
    }

    private function seedStockAndBatch(int $productId, ?int $variantId, int $outletId, int $qty, float $buyPrice, int $userId): void
    {
        $stock = ProductStock::firstOrCreate(
            ['product_id' => $productId, 'variant_id' => $variantId, 'outlet_id' => $outletId],
            ['stock' => $qty, 'min_stock' => 10]
        );

        if ($stock->wasRecentlyCreated && $qty > 0) {
            ProductBatch::create([
                'product_id' => $productId,
                'variant_id' => $variantId,
                'outlet_id' => $outletId,
                'batch_number' => 'BATCH-'.strtoupper(Str::random(6)),
                'expired_date' => Carbon::now()->addMonths(6)->toDateString(),
                'qty_received' => $qty,
                'qty_remaining' => $qty,
                'buy_price' => $buyPrice,
            ]);

            InventoryMovement::create([
                'product_id' => $productId,
                'variant_id' => $variantId,
                'outlet_id' => $outletId,
                'user_id' => $userId,
                'type' => 'in_purchase',
                'reference_number' => 'INIT-SEED',
                'quantity' => $qty,
                'stock_before' => 0,
                'stock_after' => $qty,
                'notes' => 'Initial stock seeded',
            ]);
        }
    }

    /**
     * @return array<int, Customer>
     */
    private function seedCustomersAndPromotions(): array
    {
        $custBudi = Customer::firstOrCreate(
            ['phone' => '081211119999'],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'address' => 'Menteng, Jakarta Pusat',
                'tier' => 'Platinum',
                'loyalty_points' => 350,
                'credit_limit' => 2000000,
                'current_credit' => 0,
            ]
        );

        $custCitra = Customer::firstOrCreate(
            ['phone' => '081322228888'],
            [
                'name' => 'Citra Lestari',
                'email' => 'citra@example.com',
                'address' => 'Kemang, Jakarta Selatan',
                'tier' => 'Gold',
                'loyalty_points' => 180,
                'credit_limit' => 1000000,
                'current_credit' => 150000,
            ]
        );

        $custAgus = Customer::firstOrCreate(
            ['phone' => '081533337777'],
            [
                'name' => 'Agus Pratama',
                'email' => 'agus@example.com',
                'address' => 'Tebet, Jakarta Selatan',
                'tier' => 'Silver',
                'loyalty_points' => 50,
                'credit_limit' => 500000,
                'current_credit' => 0,
            ]
        );

        Promotion::firstOrCreate(
            ['code' => 'DISKON10'],
            [
                'outlet_id' => null,
                'name' => 'Diskon Pembukaan 10%',
                'type' => 'discount_percent',
                'min_purchase' => 50000,
                'discount_value' => 10,
                'max_discount' => 20000,
                'is_active' => true,
            ]
        );

        Promotion::firstOrCreate(
            ['code' => 'HEMAT5K'],
            [
                'outlet_id' => null,
                'name' => 'Potongan Langsung 5 Ribu',
                'type' => 'discount_fixed',
                'min_purchase' => 40000,
                'discount_value' => 5000,
                'max_discount' => 5000,
                'is_active' => true,
            ]
        );

        return [$custBudi, $custCitra, $custAgus];
    }

    /**
     * @return array<int, Supplier>
     */
    private function seedSuppliers(): array
    {
        $sup1 = Supplier::firstOrCreate(
            ['email' => 'sales@kopinusantara.co.id'],
            [
                'name' => 'PT Kopi Nusantara Specialty',
                'contact_person' => 'Hendra',
                'phone' => '021-88991122',
                'address' => 'Kawasan Industri Pulogadung, Jakarta',
            ]
        );

        $sup2 = Supplier::firstOrCreate(
            ['email' => 'order@sumberdairy.com'],
            [
                'name' => 'CV Sumber Dairy & Bakery',
                'contact_person' => 'Irene',
                'phone' => '021-77884433',
                'address' => 'Daan Mogot, Jakarta Barat',
            ]
        );

        return [$sup1, $sup2];
    }

    /**
     * @param  array<int, Product>  $products
     */
    private function seedOperationalSamples(
        Outlet $outletPusat,
        User $kasir,
        User $gudang,
        Customer $customer,
        Supplier $supplier,
        array $products
    ): void {
        if (Shift::exists()) {
            return;
        }

        // 1. Sample closed shift with cash transactions
        $shift = Shift::create([
            'user_id' => $kasir->id,
            'outlet_id' => $outletPusat->id,
            'start_cash' => 500000,
            'end_cash_system' => 634320,
            'end_cash_actual' => 634320,
            'variance' => 0,
            'notes' => 'Shift pagi berjalan lancar',
            'opened_at' => Carbon::yesterday()->setTime(8, 0),
            'closed_at' => Carbon::yesterday()->setTime(16, 0),
            'status' => 'closed',
        ]);

        ShiftCashTransaction::create([
            'shift_id' => $shift->id,
            'user_id' => $kasir->id,
            'type' => 'paid_out',
            'amount' => 25000,
            'reason' => 'Beli es batu darurat',
        ]);

        // 2. Sample completed order
        $sampleProduct = $products[1]; // Caramel Macchiato
        $subtotal = (float) $sampleProduct->selling_price * 2;
        $serviceCharge = round($subtotal * 0.05, 2);
        $tax = round(($subtotal + $serviceCharge) * 0.11, 2);
        $total = $subtotal + $serviceCharge + $tax;

        $order = Order::create([
            'uuid' => (string) Str::uuid(),
            'invoice_number' => 'INV-JKT-SEED001',
            'outlet_id' => $outletPusat->id,
            'user_id' => $kasir->id,
            'customer_id' => $customer->id,
            'shift_id' => $shift->id,
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'tax_amount' => $tax,
            'service_charge_amount' => $serviceCharge,
            'total' => $total,
            'paid_amount' => 100000,
            'change_amount' => 100000 - $total,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $sampleProduct->id,
            'qty' => 2,
            'cogs' => $sampleProduct->cogs,
            'unit_price' => $sampleProduct->selling_price,
            'discount_amount' => 0,
            'total_price' => $subtotal,
        ]);

        OrderPayment::create([
            'order_id' => $order->id,
            'payment_method' => 'cash',
            'amount' => $total,
        ]);

        // 3. Sample received Purchase Order
        $po = PurchaseOrder::create([
            'po_number' => 'PO-SEED-0001',
            'supplier_id' => $supplier->id,
            'outlet_id' => $outletPusat->id,
            'user_id' => $gudang->id,
            'total_amount' => 1400000,
            'status' => 'received',
            'notes' => 'Restock mingguan biji kopi',
            'ordered_at' => Carbon::yesterday()->subDays(2),
            'received_at' => Carbon::yesterday(),
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po->id,
            'product_id' => $sampleProduct->id,
            'qty_ordered' => 100,
            'qty_received' => 100,
            'unit_cost' => 14000,
            'total_cost' => 1400000,
            'batch_number' => 'PO-BATCH-001',
            'expired_date' => Carbon::now()->addMonths(6)->toDateString(),
        ]);

        // 4. Sample attendance
        Attendance::create([
            'user_id' => $kasir->id,
            'outlet_id' => $outletPusat->id,
            'date' => Carbon::yesterday()->toDateString(),
            'clock_in_time' => '07:55:00',
            'clock_out_time' => '16:05:00',
            'status' => 'present',
            'notes' => 'Tepat waktu',
        ]);
    }
}
