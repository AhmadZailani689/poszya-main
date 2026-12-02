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
        [$outletSamarinda, $outletBalikpapan] = $this->seedOutlets();
        [$admin, $supervisor, $kasir, $gudang] = $this->seedUsers($outletSamarinda, $outletBalikpapan);
        $products = $this->seedCatalogAndInventory($outletSamarinda, $outletBalikpapan, $admin);
        $customers = $this->seedCustomersAndPromotions();
        $suppliers = $this->seedSuppliers();
        $this->seedOperationalSamples($outletSamarinda, $kasir, $gudang, $customers[0], $suppliers[0], $products);
    }

    private function seedRolesAndPermissions(): void
    {
        $adminPermissions = [
            'manage outlets',
            'manage users',
            'manage products',
            'manage inventory',
            'manage promotions',
            'manage purchase orders',
            'access pos',
            'void order',
            'view reports',
            'manage shifts',
        ];

        $roles = [
            'admin' => $adminPermissions,
            'supervisor' => $adminPermissions,
            'cashier' => ['access pos', 'manage shifts'],
            'warehouse' => ['manage inventory', 'manage purchase orders'],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $permModels = [];
            foreach ($perms as $permName) {
                $permModels[] = Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
            }
            $role->syncPermissions($permModels);
        }
    }

    /**
     * @return array{0: Outlet, 1: Outlet}
     */
    private function seedOutlets(): array
    {
        $outletSamarinda = Outlet::firstOrCreate(
            ['code' => 'OUT-SMR01'],
            [
                'name' => 'Galeri Etham Nusantara - Samarinda',
                'address' => 'Jl. Basuki Rahmat No. 55, Samarinda, Kalimantan Timur',
                'phone' => '0541-741555',
                'email' => 'samarinda@ethamnusantara.id',
                'currency' => 'IDR',
                'timezone' => 'Asia/Makassar',
                'tax_percentage' => 11.00,
                'service_charge_percentage' => 0.00,
                'is_tax_inclusive' => false,
                'invoice_prefix' => 'INV-SMR',
                'receipt_header' => "GALERI ETHAM NUSANTARA\nPusat Oleh-Oleh Kalimantan Timur\nJl. Basuki Rahmat No. 55, Samarinda",
                'receipt_footer' => "Terima Kasih Telah Mendukung UMKM Kaltim\nIG @galeriethamnusantara",
                'printer_type' => 'thermal_80mm',
                'is_active' => true,
            ]
        );

        $outletBalikpapan = Outlet::firstOrCreate(
            ['code' => 'OUT-BPN01'],
            [
                'name' => 'Galeri Etham Nusantara - Balikpapan',
                'address' => 'Jl. Jend. Sudirman No. 18, Balikpapan, Kalimantan Timur',
                'phone' => '0542-887123',
                'email' => 'balikpapan@ethamnusantara.id',
                'currency' => 'IDR',
                'timezone' => 'Asia/Makassar',
                'tax_percentage' => 11.00,
                'service_charge_percentage' => 0.00,
                'is_tax_inclusive' => true,
                'invoice_prefix' => 'INV-BPN',
                'receipt_header' => "GALERI ETHAM BALIKPAPAN\nPusat Oleh-Oleh Kalimantan Timur",
                'receipt_footer' => 'Terima Kasih Atas Kunjungan Anda!',
                'printer_type' => 'thermal_58mm',
                'is_active' => true,
            ]
        );

        return [$outletSamarinda, $outletBalikpapan];
    }

    /**
     * @return array{0: User, 1: User, 2: User, 3: User}
     */
    private function seedUsers(Outlet $outletSamarinda, Outlet $outletBalikpapan): array
    {
        $accounts = [
            ['email' => 'admin@poszya.com', 'outlet_id' => $outletSamarinda->id, 'name' => 'Admin Galeri Etham', 'pin' => '123456', 'phone' => '081234567890', 'role' => 'admin'],
            ['email' => 'supervisor@poszya.com', 'outlet_id' => $outletSamarinda->id, 'name' => 'Supervisor Doni', 'pin' => '888888', 'phone' => '081298765432', 'role' => 'supervisor'],
            ['email' => 'kasir@poszya.com', 'outlet_id' => $outletSamarinda->id, 'name' => 'Kasir Sarah', 'pin' => '111111', 'phone' => '081311112222', 'role' => 'cashier'],
            ['email' => 'gudang@poszya.com', 'outlet_id' => $outletSamarinda->id, 'name' => 'Staf Gudang Budi', 'pin' => '222222', 'phone' => '081333334444', 'role' => 'warehouse'],
            ['email' => 'kasir.bpn@poszya.com', 'outlet_id' => $outletBalikpapan->id, 'name' => 'Kasir Rina (Balikpapan)', 'pin' => '333333', 'phone' => '081344445555', 'role' => 'cashier'],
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
    private function seedCatalogAndInventory(Outlet $outletSamarinda, Outlet $outletBalikpapan, User $admin): array
    {
        $unitPcs = Unit::firstOrCreate(['symbol' => 'Pcs'], ['name' => 'Piece']);
        $unitPack = Unit::firstOrCreate(['symbol' => 'Pack'], ['name' => 'Pack']);
        $unitCup = Unit::firstOrCreate(['symbol' => 'Cup'], ['name' => 'Cup']);
        Unit::firstOrCreate(['symbol' => 'Box'], ['name' => 'Box']);

        $brandUmkm = Brand::firstOrCreate(['slug' => 'umkm-kaltim-pilihan'], ['name' => 'UMKM Kaltim Pilihan']);
        $brandKriya = Brand::firstOrCreate(['slug' => 'kriya-nusantara-kaltim'], ['name' => 'Kriya Nusantara Kaltim']);
        $brandKafe = Brand::firstOrCreate(['slug' => 'etham-roastery-kafe'], ['name' => 'Etham Roastery & Kafe']);

        $catOleh = Category::firstOrCreate(['slug' => 'oleh-oleh-camilan'], ['name' => 'Oleh-Oleh & Camilan', 'icon' => 'fa-cookie-bite']);
        $catKriya = Category::firstOrCreate(['slug' => 'kriya-anyaman-dayak'], ['name' => 'Kriya & Anyaman Dayak', 'icon' => 'fa-basket-shopping']);
        $catBatik = Category::firstOrCreate(['slug' => 'batik-tenun-kaltim'], ['name' => 'Batik & Tenun Kaltim', 'icon' => 'fa-shirt']);
        $catKafe = Category::firstOrCreate(['slug' => 'kopi-minuman-kafe'], ['name' => 'Kopi & Minuman Kafe', 'icon' => 'fa-mug-hot']);

        $productsData = [
            [
                'name' => 'Amplang Tenggiri Samarinda',
                'category_id' => $catOleh->id,
                'brand_id' => $brandUmkm->id,
                'unit_id' => $unitPack->id,
                'sku' => 'OLH-AMP-001',
                'barcode' => '8995001001',
                'cogs' => 16000,
                'selling_price' => 25000,
                'has_variant' => true,
                'variants' => [
                    ['name' => 'Kemasan 100g', 'sku' => 'OLH-AMP-001-100G', 'barcode' => '89950010011', 'additional_price' => 0, 'cogs' => 16000],
                    ['name' => 'Kemasan 250g', 'sku' => 'OLH-AMP-001-250G', 'barcode' => '89950010012', 'additional_price' => 20000, 'cogs' => 30000],
                ],
                'stock' => 160,
            ],
            [
                'name' => 'Kerupuk Kuku Macan Asli',
                'category_id' => $catOleh->id,
                'brand_id' => $brandUmkm->id,
                'unit_id' => $unitPack->id,
                'sku' => 'OLH-KKM-002',
                'barcode' => '8995001002',
                'cogs' => 18000,
                'selling_price' => 28000,
                'has_variant' => false,
                'stock' => 120,
            ],
            [
                'name' => 'Lempok Durian Asli Kaltim',
                'category_id' => $catOleh->id,
                'brand_id' => $brandUmkm->id,
                'unit_id' => $unitPack->id,
                'sku' => 'OLH-LMP-003',
                'barcode' => '8995001003',
                'cogs' => 30000,
                'selling_price' => 45000,
                'has_variant' => false,
                'stock' => 80,
            ],
            [
                'name' => 'Keminting Khas Samarinda',
                'category_id' => $catOleh->id,
                'brand_id' => $brandUmkm->id,
                'unit_id' => $unitPack->id,
                'sku' => 'OLH-KMT-004',
                'barcode' => '8995001004',
                'cogs' => 14000,
                'selling_price' => 22000,
                'has_variant' => false,
                'stock' => 95,
            ],
            [
                'name' => 'Sarung Tenun Samarinda',
                'category_id' => $catBatik->id,
                'brand_id' => $brandKriya->id,
                'unit_id' => $unitPcs->id,
                'sku' => 'BTK-SRG-001',
                'barcode' => '8996002001',
                'cogs' => 120000,
                'selling_price' => 175000,
                'has_variant' => true,
                'variants' => [
                    ['name' => 'Motif Klasik', 'sku' => 'BTK-SRG-001-KLS', 'barcode' => '89960020011', 'additional_price' => 0, 'cogs' => 120000],
                    ['name' => 'Motif Sutera Premium', 'sku' => 'BTK-SRG-001-STR', 'barcode' => '89960020012', 'additional_price' => 75000, 'cogs' => 175000],
                ],
                'stock' => 40,
            ],
            [
                'name' => 'Batik Kaltim Motif Enggang',
                'category_id' => $catBatik->id,
                'brand_id' => $brandKriya->id,
                'unit_id' => $unitPcs->id,
                'sku' => 'BTK-ENG-002',
                'barcode' => '8996002002',
                'cogs' => 135000,
                'selling_price' => 195000,
                'has_variant' => false,
                'stock' => 35,
            ],
            [
                'name' => 'Tas Anyaman Rotan Dayak',
                'category_id' => $catKriya->id,
                'brand_id' => $brandKriya->id,
                'unit_id' => $unitPcs->id,
                'sku' => 'KRY-TAS-001',
                'barcode' => '8997003001',
                'cogs' => 95000,
                'selling_price' => 145000,
                'has_variant' => false,
                'stock' => 30,
            ],
            [
                'name' => 'Gelang Manik-Manik Dayak',
                'category_id' => $catKriya->id,
                'brand_id' => $brandKriya->id,
                'unit_id' => $unitPcs->id,
                'sku' => 'KRY-GLG-002',
                'barcode' => '8997003002',
                'cogs' => 20000,
                'selling_price' => 35000,
                'has_variant' => false,
                'stock' => 70,
            ],
            [
                'name' => 'Kopi Liberika Kaltim',
                'category_id' => $catKafe->id,
                'brand_id' => $brandKafe->id,
                'unit_id' => $unitCup->id,
                'sku' => 'KFE-LIB-001',
                'barcode' => '8998004001',
                'cogs' => 10000,
                'selling_price' => 24000,
                'has_variant' => true,
                'variants' => [
                    ['name' => 'Hot', 'sku' => 'KFE-LIB-001-HOT', 'barcode' => '89980040011', 'additional_price' => 0, 'cogs' => 10000],
                    ['name' => 'Iced', 'sku' => 'KFE-LIB-001-ICE', 'barcode' => '89980040012', 'additional_price' => 4000, 'cogs' => 12000],
                ],
                'stock' => 140,
            ],
            [
                'name' => 'Es Lemon Cui Segar',
                'category_id' => $catKafe->id,
                'brand_id' => $brandKafe->id,
                'unit_id' => $unitCup->id,
                'sku' => 'KFE-LMC-002',
                'barcode' => '8998004002',
                'cogs' => 7000,
                'selling_price' => 18000,
                'has_variant' => false,
                'stock' => 110,
            ],
        ];

        $seededProducts = [];
        $outlets = [
            ['outlet' => $outletSamarinda, 'ratio' => 1.0],
            ['outlet' => $outletBalikpapan, 'ratio' => 0.5],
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
                'notes' => 'Stok awal Galeri Etham Nusantara',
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
                'address' => 'Samarinda Ulu, Kalimantan Timur',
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
                'address' => 'Sungai Kunjang, Samarinda',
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
                'address' => 'Samarinda Seberang, Kalimantan Timur',
                'tier' => 'Silver',
                'loyalty_points' => 50,
                'credit_limit' => 500000,
                'current_credit' => 0,
            ]
        );

        Promotion::firstOrCreate(
            ['code' => 'ETHAM10'],
            [
                'outlet_id' => null,
                'name' => 'Diskon Oleh-Oleh Kaltim 10%',
                'type' => 'discount_percent',
                'min_purchase' => 50000,
                'discount_value' => 10,
                'max_discount' => 25000,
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
            ['email' => 'sentra.amplang@umkmkaltim.id'],
            [
                'name' => 'Sentra UMKM Amplang Samarinda',
                'contact_person' => 'Hendra',
                'phone' => '0541-778899',
                'address' => 'Jl. Slamet Riyadi, Samarinda, Kalimantan Timur',
            ]
        );

        $sup2 = Supplier::firstOrCreate(
            ['email' => 'kriya@tenunkaltim.id'],
            [
                'name' => 'Koperasi Pengrajin Tenun & Kriya Kaltim',
                'contact_person' => 'Irene',
                'phone' => '0541-665544',
                'address' => 'Kampung Tenun Samarinda Seberang, Kaltim',
            ]
        );

        return [$sup1, $sup2];
    }

    /**
     * @param  array<int, Product>  $products
     */
    private function seedOperationalSamples(
        Outlet $outletSamarinda,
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
            'outlet_id' => $outletSamarinda->id,
            'start_cash' => 500000,
            'end_cash_system' => 537160,
            'end_cash_actual' => 537160,
            'variance' => 0,
            'notes' => 'Shift pagi Galeri Etham berjalan lancar',
            'opened_at' => Carbon::yesterday()->setTime(8, 0),
            'closed_at' => Carbon::yesterday()->setTime(16, 0),
            'status' => 'closed',
        ]);

        ShiftCashTransaction::create([
            'shift_id' => $shift->id,
            'user_id' => $kasir->id,
            'type' => 'paid_out',
            'amount' => 25000,
            'reason' => 'Beli kantong belanja oleh-oleh tambahan',
        ]);

        // 2. Sample completed order
        $sampleProduct = $products[1]; // Kerupuk Kuku Macan Asli
        $subtotal = (float) $sampleProduct->selling_price * 2;
        $tax = round($subtotal * 0.11, 2);
        $total = $subtotal + $tax;

        $order = Order::create([
            'uuid' => (string) Str::uuid(),
            'invoice_number' => 'INV-SMR-SEED001',
            'outlet_id' => $outletSamarinda->id,
            'user_id' => $kasir->id,
            'customer_id' => $customer->id,
            'shift_id' => $shift->id,
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'tax_amount' => $tax,
            'service_charge_amount' => 0,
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
            'po_number' => 'PO-SMR-0001',
            'supplier_id' => $supplier->id,
            'outlet_id' => $outletSamarinda->id,
            'user_id' => $gudang->id,
            'total_amount' => 1800000,
            'status' => 'received',
            'notes' => 'Restock mingguan oleh-oleh khas Samarinda',
            'ordered_at' => Carbon::yesterday()->subDays(2),
            'received_at' => Carbon::yesterday(),
        ]);

        PurchaseOrderItem::create([
            'purchase_order_id' => $po->id,
            'product_id' => $sampleProduct->id,
            'qty_ordered' => 100,
            'qty_received' => 100,
            'unit_cost' => 18000,
            'total_cost' => 1800000,
            'batch_number' => 'PO-BATCH-001',
            'expired_date' => Carbon::now()->addMonths(6)->toDateString(),
        ]);

        // 4. Sample attendance
        Attendance::create([
            'user_id' => $kasir->id,
            'outlet_id' => $outletSamarinda->id,
            'date' => Carbon::yesterday()->toDateString(),
            'clock_in_time' => '07:55:00',
            'clock_out_time' => '16:05:00',
            'status' => 'present',
            'notes' => 'Tepat waktu',
        ]);
    }
}
