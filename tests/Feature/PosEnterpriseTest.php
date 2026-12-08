<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Promotion;
use App\Models\PurchaseOrder;
use App\Models\Shift;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class PosEnterpriseTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $supervisor;

    protected User $cashier;

    protected Outlet $outlet;

    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->outlet = Outlet::first();
        $this->admin = User::where('email', 'admin@poszya.com')->first();
        $this->supervisor = User::where('email', 'supervisor@poszya.com')->first();
        $this->cashier = User::where('email', 'kasir@poszya.com')->first();
        $this->product = Product::where('has_variant', false)->first();
    }

    public function test_pos_terminal_screen_loads_for_authenticated_cashier(): void
    {
        $response = $this->actingAs($this->cashier)->get('/pos');
        $response->assertStatus(200);
        $response->assertSee('Terminal POS');
        $response->assertSee($this->outlet->name);
    }

    public function test_cashier_cannot_checkout_without_open_shift(): void
    {
        // Ensure no open shift
        Shift::where('user_id', $this->cashier->id)->update(['status' => 'closed']);

        $response = $this->actingAs($this->cashier)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->product->id, 'qty' => 1],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 50000,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
    }

    public function test_cashier_can_open_shift_and_execute_checkout(): void
    {
        // 1. Open Shift
        $openShiftRes = $this->actingAs($this->cashier)->postJson('/pos/start-shift', [
            'start_cash' => 500000,
            'notes' => 'Shift uji coba automatis',
        ]);

        $openShiftRes->assertStatus(200);
        $openShiftRes->assertJson(['success' => true]);

        // Verify stock before
        $stockRow = ProductStock::where('product_id', $this->product->id)
            ->where('outlet_id', $this->outlet->id)
            ->whereNull('variant_id')
            ->first();
        $stockBefore = $stockRow ? $stockRow->stock : 0;

        // 2. Checkout
        $checkoutRes = $this->actingAs($this->cashier)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->product->id, 'qty' => 2],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 100000,
        ]);

        $checkoutRes->assertStatus(200);
        $checkoutRes->assertJson(['success' => true]);

        $orderData = $checkoutRes->json('order');
        $this->assertNotEmpty($orderData['invoice_number']);

        // Verify stock was deducted by 2
        if ($stockRow) {
            $stockAfter = $stockRow->fresh()->stock;
            $this->assertEquals($stockBefore - 2, $stockAfter);
        }
    }

    public function test_cashier_can_park_and_retrieve_order(): void
    {
        $parkRes = $this->actingAs($this->cashier)->postJson('/pos/park', [
            'reference_name' => 'Meja Test 99',
            'cart_data' => [
                ['product_id' => $this->product->id, 'name' => $this->product->name, 'qty' => 1, 'unit_price' => 30000],
            ],
        ]);

        $parkRes->assertStatus(200);
        $parkRes->assertJson(['success' => true]);

        $listRes = $this->actingAs($this->cashier)->getJson('/pos/parked');
        $listRes->assertStatus(200);
        $this->assertTrue(collect($listRes->json('data'))->contains('reference_name', 'Meja Test 99'));
    }

    public function test_supervisor_can_void_order_with_pin(): void
    {
        // Create an order first
        $shift = Shift::where('user_id', $this->cashier->id)->where('status', 'open')->first();
        if (! $shift) {
            $shift = Shift::create([
                'user_id' => $this->cashier->id,
                'outlet_id' => $this->outlet->id,
                'start_cash' => 500000,
                'opened_at' => now(),
                'status' => 'open',
            ]);
        }

        $order = Order::create([
            'invoice_number' => 'INV-TEST-VOID-01',
            'outlet_id' => $this->outlet->id,
            'user_id' => $this->cashier->id,
            'shift_id' => $shift->id,
            'subtotal' => 50000,
            'total' => 55500,
            'paid_amount' => 60000,
            'change_amount' => 4500,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
        ]);

        // Wrong PIN should fail
        $failRes = $this->actingAs($this->cashier)->postJson('/pos/void', [
            'order_id' => $order->id,
            'supervisor_pin' => '000000',
            'reason' => 'Salah input',
        ]);
        $failRes->assertStatus(422);

        // Correct Supervisor PIN (888888) should succeed
        $successRes = $this->actingAs($this->cashier)->postJson('/pos/void', [
            'order_id' => $order->id,
            'supervisor_pin' => '888888',
            'reason' => 'Pelanggan membatalkan pesanan',
        ]);
        $successRes->assertStatus(200);
        $this->assertEquals('void', $order->fresh()->payment_status);
    }

    public function test_public_online_invoice_is_accessible_without_login(): void
    {
        // Create a test order
        $order = Order::create([
            'invoice_number' => 'INV-TEST-PUB-01',
            'outlet_id' => $this->outlet->id,
            'user_id' => $this->cashier->id,
            'subtotal' => 50000,
            'total' => 55500,
            'paid_amount' => 60000,
            'change_amount' => 4500,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
        ]);

        $response = $this->get('/invoice/'.$order->uuid);
        $response->assertStatus(200);
        $response->assertSee($order->invoice_number);
    }

    public function test_cashier_cannot_access_admin_only_routes(): void
    {
        $this->actingAs($this->cashier)->get('/users')->assertStatus(403);
        $this->actingAs($this->cashier)->get('/outlets')->assertStatus(403);

        // Cashier can view promotions in read-only mode, but cannot create/edit/delete
        $promo = Promotion::firstOrFail();
        $this->actingAs($this->cashier)->get('/promotions')
            ->assertStatus(200)
            ->assertSee($promo->name)
            ->assertDontSee('Buat Promo Baru');
        $this->actingAs($this->cashier)->get('/promotions/create')->assertStatus(403);
        $this->actingAs($this->cashier)->get('/promotions/'.$promo->id.'/edit')->assertStatus(403);
        $this->actingAs($this->cashier)->post('/promotions', [])->assertStatus(403);
        $this->actingAs($this->cashier)->put('/promotions/'.$promo->id, [])->assertStatus(403);
        $this->actingAs($this->cashier)->delete('/promotions/'.$promo->id)->assertStatus(403);

        $this->actingAs($this->cashier)->get('/dashboard')
            ->assertDontSee('Kelola Akun Tim')
            ->assertDontSee('Daftar Cabang Toko')
            ->assertDontSee('Jejak Aktivitas')
            ->assertDontSee('Stok FEFO & Opname', false)
            ->assertDontSee('Belanja Kulakan (PO)');

        $supervisor = User::where('email', 'supervisor@poszya.com')->first();
        $this->actingAs($supervisor)->get('/users')->assertStatus(200);
        $this->actingAs($supervisor)->get('/outlets')->assertStatus(200);
        $this->actingAs($supervisor)->get('/promotions')->assertStatus(200);
        $this->actingAs($supervisor)->get('/dashboard')
            ->assertSee('Kelola Akun Tim')
            ->assertSee('Daftar Cabang Toko')
            ->assertSee('Jejak Aktivitas')
            ->assertSee('Stok FEFO & Opname', false)
            ->assertSee('Belanja Kulakan (PO)');

        $admin = User::where('email', 'admin@poszya.com')->first();
        $this->actingAs($admin)->get('/users')->assertStatus(200);
        $this->actingAs($admin)->get('/dashboard')
            ->assertSee('Kelola Akun Tim')
            ->assertSee('Daftar Cabang Toko')
            ->assertSee('Jejak Aktivitas');
    }

    public function test_split_payment_rejects_insufficient_total(): void
    {
        $this->actingAs($this->cashier)->postJson('/pos/start-shift', [
            'start_cash' => 200000,
        ])->assertStatus(200);

        $product = $this->product;

        $response = $this->actingAs($this->cashier)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $product->id, 'qty' => 1],
            ],
            'payment_method' => 'split',
            'paid_amount' => 1000,
            'split_payments' => [
                ['method' => 'cash', 'amount' => 1000],
            ],
        ]);

        $response->assertStatus(422);
    }

    public function test_admin_pages_and_z_report_render_without_errors(): void
    {
        $admin = User::where('email', 'admin@poszya.com')->first();
        $shift = Shift::where('status', 'closed')->first();

        $this->actingAs($admin)->get('/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/shifts')->assertStatus(200);
        $this->actingAs($admin)->get('/audit-logs')->assertStatus(200);
        $this->actingAs($admin)->get('/promotions')->assertStatus(200);

        if ($shift) {
            $this->actingAs($admin)->get('/shifts/'.$shift->id)->assertStatus(200);
            $this->actingAs($admin)->get('/shifts/'.$shift->id.'/z-report')->assertStatus(200);
        }
    }

    public function test_deleting_product_with_orders_handles_constraint_gracefully(): void
    {
        $admin = User::where('email', 'admin@poszya.com')->first();
        $product = $this->product;

        $response = $this->actingAs($admin)->delete('/products/'.$product->id);
        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('error');
    }

    public function test_inventory_write_off_cannot_exceed_available_stock(): void
    {
        $admin = User::where('email', 'admin@poszya.com')->first();
        $stockRow = ProductStock::where('product_id', $this->product->id)
            ->where('outlet_id', $this->outlet->id)
            ->whereNull('variant_id')
            ->firstOrFail();

        $available = $stockRow->stock;

        $failRes = $this->actingAs($admin)->post('/inventory/adjustment', [
            'product_id' => $this->product->id,
            'type' => 'write_off_expired',
            'quantity' => $available + 10,
            'reason' => 'Tes melebihi stok',
        ]);
        $failRes->assertSessionHasErrors('quantity');
        $this->assertEquals($available, $stockRow->fresh()->stock);

        $okRes = $this->actingAs($admin)->post('/inventory/adjustment', [
            'product_id' => $this->product->id,
            'type' => 'write_off_expired',
            'quantity' => 2,
            'reason' => 'Barang expired sesuai stok',
        ]);
        $okRes->assertRedirect(route('inventory.index'));
        $this->assertEquals($available - 2, $stockRow->fresh()->stock);
    }

    public function test_cashier_cannot_checkout_exceeding_available_stock(): void
    {
        $this->actingAs($this->cashier)->postJson('/pos/start-shift', [
            'start_cash' => 200000,
        ])->assertStatus(200);

        $stockRow = ProductStock::where('product_id', $this->product->id)
            ->where('outlet_id', $this->outlet->id)
            ->whereNull('variant_id')
            ->firstOrFail();

        $available = $stockRow->stock;

        $response = $this->actingAs($this->cashier)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->product->id, 'qty' => $available + 5],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 99999999,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
        $this->assertEquals($available, $stockRow->fresh()->stock);
    }

    public function test_admin_can_upload_and_remove_product_photo(): void
    {
        $category = Category::first();
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('amplang-test.png', $pngBytes);

        $createRes = $this->actingAs($this->admin)->post('/products', [
            'name' => 'Amplang Foto Test',
            'category_id' => $category->id,
            'sku' => 'TEST-IMG-001',
            'cogs' => 10000,
            'selling_price' => 20000,
            'initial_stock' => 10,
            'image' => $file,
        ]);

        $createRes->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'TEST-IMG-001')->firstOrFail();
        $this->assertNotNull($product->image);
        $this->assertFileExists(public_path($product->image));

        $oldImagePath = $product->image;

        $updateRes = $this->actingAs($this->admin)->put('/products/'.$product->id, [
            'name' => 'Amplang Foto Test',
            'category_id' => $category->id,
            'sku' => 'TEST-IMG-001',
            'cogs' => 10000,
            'selling_price' => 22000,
            'is_active' => 1,
            'remove_image' => 1,
        ]);

        $updateRes->assertRedirect(route('products.index'));
        $this->assertNull($product->fresh()->image);
        $this->assertFalse(File::exists(public_path($oldImagePath)));
    }

    public function test_pos_products_endpoint_syncs_with_catalog_and_stock_updates(): void
    {
        $category = Category::first();

        $this->actingAs($this->admin)->post('/products', [
            'name' => 'Amplang Sync Test',
            'category_id' => $category->id,
            'sku' => 'SYNC-TEST-001',
            'cogs' => 15000,
            'selling_price' => 30000,
            'initial_stock' => 25,
        ])->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'SYNC-TEST-001')->firstOrFail();

        $posRes = $this->actingAs($this->cashier)->getJson('/pos/products');
        $posRes->assertStatus(200);
        $item = collect($posRes->json('products'))->firstWhere('sku', 'SYNC-TEST-001');

        $this->assertNotNull($item);
        $this->assertEquals(25, $item['total_stock']);
        $this->assertEquals(30000, $item['selling_price']);

        $this->actingAs($this->admin)->put('/products/'.$product->id, [
            'name' => 'Amplang Sync Updated',
            'category_id' => $category->id,
            'sku' => 'SYNC-TEST-001',
            'cogs' => 15000,
            'selling_price' => 35000,
            'is_active' => 1,
        ])->assertRedirect(route('products.index'));

        $posRes2 = $this->actingAs($this->cashier)->getJson('/pos/products');
        $item2 = collect($posRes2->json('products'))->firstWhere('sku', 'SYNC-TEST-001');
        $this->assertEquals('Amplang Sync Updated', $item2['name']);
        $this->assertEquals(35000, $item2['selling_price']);
    }

    public function test_attendance_clock_in_and_clock_out_use_outlet_real_timezone(): void
    {
        $now = Carbon::now($this->outlet->timezone ?? 'Asia/Makassar');

        $this->actingAs($this->cashier)->post('/attendance/clock-in')->assertRedirect();

        $attendance = Attendance::where('user_id', $this->cashier->id)
            ->whereDate('date', $now->toDateString())
            ->first();

        $this->assertNotNull($attendance);
        $this->assertEquals($now->toDateString(), $attendance->date->toDateString());
        $this->assertEquals($now->format('H:i'), substr($attendance->clock_in_time, 0, 5));

        $this->actingAs($this->cashier)->post('/attendance/clock-out')->assertRedirect();
        $attendance->refresh();
        $this->assertNotNull($attendance->clock_out_time);
        $this->assertEquals($now->format('H:i'), substr($attendance->clock_out_time, 0, 5));
    }

    public function test_attendance_history_is_scoped_per_member_by_default(): void
    {
        $this->actingAs($this->admin)->post('/attendance/clock-in')->assertRedirect();
        $this->actingAs($this->cashier)->post('/attendance/clock-in')->assertRedirect();

        // Admin default view shows only Admin's own attendance, not Cashier's
        $adminRes = $this->actingAs($this->admin)->get('/attendance');
        $adminRes->assertStatus(200);
        $adminRes->assertSee($this->admin->name);
        $adminRes->assertDontSee($this->cashier->name);

        // Cashier default view (and even ?scope=team) shows only Cashier's own attendance
        $cashierRes = $this->actingAs($this->cashier)->get('/attendance?scope=team');
        $cashierRes->assertStatus(200);
        $cashierRes->assertSee($this->cashier->name);
        $cashierRes->assertDontSee($this->admin->name);

        // Admin/Supervisor can view team recap when explicitly choosing scope=team
        $teamRes = $this->actingAs($this->supervisor)->get('/attendance?scope=team');
        $teamRes->assertStatus(200);
        $teamRes->assertSee($this->admin->name);
        $teamRes->assertSee($this->cashier->name);
    }

    public function test_attendance_saves_and_displays_selfie_for_admin_supervisor_and_cashier(): void
    {
        $pngBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        foreach ([$this->admin, $this->supervisor, $this->cashier] as $member) {
            $this->actingAs($member)->post('/attendance/clock-in', [
                'selfie_image' => $pngBase64,
                'latitude' => -0.5022,
                'longitude' => 117.1536,
            ])->assertRedirect();

            $att = Attendance::where('user_id', $member->id)->latest('id')->firstOrFail();
            $this->assertNotNull($att->clock_in_selfie);
            $this->assertFileExists(public_path($att->clock_in_selfie));

            File::delete(public_path($att->clock_in_selfie));
        }

        $teamRes = $this->actingAs($this->admin)->get('/attendance?scope=team');
        $teamRes->assertStatus(200);
        $teamRes->assertSee('Selfie OK');
    }

    public function test_attendance_marks_present_at_0800_and_late_after_0800_with_1630_checkout(): void
    {
        $tz = $this->outlet->timezone ?? 'Asia/Makassar';

        // Exactly 08:00:00 -> Tepat Waktu (present)
        Carbon::setTestNow(Carbon::create(2026, 12, 3, 8, 0, 0, $tz));
        $this->actingAs($this->cashier)->post('/attendance/clock-in')->assertRedirect();

        $cashierAtt = Attendance::where('user_id', $this->cashier->id)
            ->whereDate('date', '2026-12-03')
            ->firstOrFail();
        $this->assertEquals('present', $cashierAtt->status);
        $this->assertEquals('08:00:00', $cashierAtt->clock_in_time);

        // 08:01:00 -> Terlambat (late)
        Carbon::setTestNow(Carbon::create(2026, 12, 3, 8, 1, 0, $tz));
        $this->actingAs($this->supervisor)->post('/attendance/clock-in')->assertRedirect();

        $supAtt = Attendance::where('user_id', $this->supervisor->id)
            ->whereDate('date', '2026-12-03')
            ->firstOrFail();
        $this->assertEquals('late', $supAtt->status);
        $this->assertEquals('08:01:00', $supAtt->clock_in_time);

        // 16:30:00 -> Clock-out sesuai jadwal
        Carbon::setTestNow(Carbon::create(2026, 12, 3, 16, 30, 0, $tz));
        $this->actingAs($this->cashier)->post('/attendance/clock-out')->assertRedirect();
        $this->assertEquals('16:30:00', $cashierAtt->fresh()->clock_out_time);

        Carbon::setTestNow();
    }

    public function test_pos_terminal_menu_and_route_are_only_for_cashier(): void
    {
        $this->actingAs($this->cashier)->get('/dashboard')
            ->assertSee('Gas Buka Meja Kasir')
            ->assertSee('Meja Kasir Sat-Set');

        $this->actingAs($this->supervisor)->get('/dashboard')
            ->assertDontSee('Gas Buka Meja Kasir')
            ->assertDontSee('Meja Kasir Sat-Set');
        $this->actingAs($this->supervisor)->get('/pos')->assertStatus(403);

        $this->actingAs($this->admin)->get('/dashboard')
            ->assertDontSee('Gas Buka Meja Kasir')
            ->assertDontSee('Meja Kasir Sat-Set');
        $this->actingAs($this->admin)->get('/pos')->assertStatus(403);
    }

    public function test_pos_only_loads_currently_valid_promotions_for_outlet(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 3, 14, 30, 0, config('app.timezone')));

        $otherOutlet = $this->outlet->replicate();
        $otherOutlet->name = 'Outlet Cabang';
        $otherOutlet->code = 'CAB-02';
        $otherOutlet->invoice_prefix = 'CAB2';
        $otherOutlet->save();

        Promotion::create([
            'outlet_id' => $this->outlet->id,
            'name' => 'Diskon Valid Outlet',
            'code' => 'VALID10',
            'type' => 'discount_percent',
            'min_purchase' => 50000,
            'discount_value' => 10,
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
            'is_active' => true,
        ]);

        Promotion::create([
            'outlet_id' => null,
            'name' => 'Happy Hour Siang',
            'code' => 'HAPPY14',
            'type' => 'happy_hour',
            'min_purchase' => 0,
            'discount_value' => 15,
            'start_time' => '13:00:00',
            'end_time' => '16:00:00',
            'is_active' => true,
        ]);

        Promotion::create([
            'outlet_id' => null,
            'name' => 'Promo Nonaktif',
            'code' => 'INACTIVE',
            'type' => 'discount_percent',
            'min_purchase' => 0,
            'discount_value' => 20,
            'is_active' => false,
        ]);

        Promotion::create([
            'outlet_id' => null,
            'name' => 'Promo Kedaluwarsa',
            'code' => 'EXPIRED',
            'type' => 'discount_fixed',
            'min_purchase' => 0,
            'discount_value' => 10000,
            'start_date' => '2026-11-01',
            'end_date' => '2026-12-02',
            'is_active' => true,
        ]);

        Promotion::create([
            'outlet_id' => null,
            'name' => 'Promo Belum Mulai',
            'code' => 'FUTURE',
            'type' => 'discount_fixed',
            'min_purchase' => 0,
            'discount_value' => 10000,
            'start_date' => '2026-12-05',
            'end_date' => '2026-12-10',
            'is_active' => true,
        ]);

        Promotion::create([
            'outlet_id' => null,
            'name' => 'Promo Malam Saja',
            'code' => 'NIGHTONLY',
            'type' => 'discount_percent',
            'min_purchase' => 0,
            'discount_value' => 10,
            'start_time' => '18:00:00',
            'end_time' => '22:00:00',
            'is_active' => true,
        ]);

        Promotion::create([
            'outlet_id' => $otherOutlet->id,
            'name' => 'Promo Outlet Lain',
            'code' => 'OTHEROUT',
            'type' => 'discount_percent',
            'min_purchase' => 0,
            'discount_value' => 10,
            'is_active' => true,
        ]);

        $posResponse = $this->actingAs($this->cashier)->get('/pos');
        $posResponse->assertStatus(200);
        $posResponse->assertSee('Filter promo dan diskon berlaku');
        $posResponse->assertSee('Siap Pakai');
        $posResponse->assertViewHas('promotions', function ($promotions) {
            $codes = collect($promotions)->pluck('code')->all();

            return in_array('VALID10', $codes, true)
                && in_array('HAPPY14', $codes, true)
                && ! in_array('INACTIVE', $codes, true)
                && ! in_array('EXPIRED', $codes, true)
                && ! in_array('FUTURE', $codes, true)
                && ! in_array('NIGHTONLY', $codes, true)
                && ! in_array('OTHEROUT', $codes, true);
        });

        $jsonResponse = $this->actingAs($this->cashier)->getJson('/pos/products');
        $jsonResponse->assertStatus(200)
            ->assertJsonFragment(['code' => 'VALID10'])
            ->assertJsonFragment(['code' => 'HAPPY14'])
            ->assertJsonMissing(['code' => 'INACTIVE'])
            ->assertJsonMissing(['code' => 'EXPIRED'])
            ->assertJsonMissing(['code' => 'FUTURE'])
            ->assertJsonMissing(['code' => 'NIGHTONLY'])
            ->assertJsonMissing(['code' => 'OTHEROUT']);

        Carbon::setTestNow();
    }

    public function test_promo_code_normalization_and_checkout_validation_stay_consistent(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 3, 14, 30, 0, config('app.timezone')));

        // 1. Mixed-case code saved via controller is normalized uppercase
        $this->actingAs($this->supervisor)->post('/promotions', [
            'name' => 'Tahun Baru',
            'code' => '  Tahun baru  ',
            'type' => 'happy_hour',
            'discount_value' => 10,
            'max_discount' => 250000,
            'min_purchase' => 20000,
            'is_active' => 1,
        ])->assertRedirect('/promotions');

        $savedPromo = Promotion::where('name', 'Tahun Baru')->firstOrFail();
        $this->assertEquals('TAHUN BARU', $savedPromo->code);

        // 2. Legacy mixed-case DB code still matches case-insensitively at POS & checkout
        $legacyPromo = Promotion::create([
            'outlet_id' => $this->outlet->id,
            'name' => 'Promo Lama Mixed Case',
            'code' => 'Campur Kode',
            'type' => 'discount_fixed',
            'min_purchase' => 10000,
            'discount_value' => 5000,
            'is_active' => true,
        ]);

        // Open shift & pick a product with enough stock & price
        $this->actingAs($this->cashier)->postJson('/pos/start-shift', [
            'start_cash' => 500000,
        ])->assertStatus(200);

        $unitPrice = (float) $this->product->selling_price;
        $qty = max(1, (int) ceil(20000 / $unitPrice));
        $subtotal = $unitPrice * $qty;
        $taxRate = (float) $this->outlet->tax_percentage;
        $serviceRate = (float) $this->outlet->service_charge_percentage;

        $expectedDiscount = 5000.0;
        $taxable = max(0, $subtotal - $expectedDiscount);
        $service = $serviceRate > 0 ? round(($taxable * $serviceRate) / 100, 2) : 0;
        $tax = $taxRate > 0 ? round(($taxable * $taxRate) / 100, 2) : 0;
        $expectedTotal = $this->outlet->is_tax_inclusive
            ? round($taxable + $service)
            : round($taxable + $service + $tax);

        // Checkout using uppercase variant of legacy code
        $checkoutRes = $this->actingAs($this->cashier)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->product->id, 'qty' => $qty],
            ],
            'promo_code' => 'CAMPUR KODE',
            'payment_method' => 'cash',
            'paid_amount' => $expectedTotal,
        ]);

        $checkoutRes->assertStatus(200)
            ->assertJson(['success' => true]);
        $this->assertEquals($expectedDiscount, (float) $checkoutRes->json('order.discount_amount'));
        $this->assertEquals($expectedTotal, (float) $checkoutRes->json('order.total'));

        // 3. Submitting an expired / minimum-not-met promo code fails explicitly instead of silently charging full price
        $highMinPromo = Promotion::create([
            'outlet_id' => $this->outlet->id,
            'name' => 'Minimal Besar',
            'code' => 'BIGMIN',
            'type' => 'discount_fixed',
            'min_purchase' => $subtotal + 100000,
            'discount_value' => 5000,
            'is_active' => true,
        ]);

        $failMinRes = $this->actingAs($this->cashier)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->product->id, 'qty' => $qty],
            ],
            'promo_code' => $highMinPromo->code,
            'payment_method' => 'cash',
            'paid_amount' => $expectedTotal + 50000,
        ]);

        $failMinRes->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertNotNull($legacyPromo->id);
        Carbon::setTestNow();
    }

    public function test_cashier_has_read_only_access_to_product_catalog(): void
    {
        // Cashier can view catalog page, without create/edit/delete/barcode controls
        $this->actingAs($this->cashier)->get('/products')
            ->assertStatus(200)
            ->assertSee($this->product->name)
            ->assertDontSee('+ Tambah Menu Baru')
            ->assertDontSee('Edit Menu')
            ->assertDontSee('Cetak Barcode Label');

        // Cashier POS terminal also hides "+ Menu Baru" shortcut
        $this->actingAs($this->cashier)->get('/pos')
            ->assertStatus(200)
            ->assertDontSee('+ Menu Baru')
            ->assertDontSee('Produk & Varian Baru');

        // Cashier is blocked from mutating catalog routes
        $this->actingAs($this->cashier)->get('/products/create')->assertStatus(403);
        $this->actingAs($this->cashier)->post('/products', [])->assertStatus(403);
        $this->actingAs($this->cashier)->get('/products/'.$this->product->id.'/edit')->assertStatus(403);
        $this->actingAs($this->cashier)->put('/products/'.$this->product->id, [])->assertStatus(403);
        $this->actingAs($this->cashier)->delete('/products/'.$this->product->id)->assertStatus(403);
        $this->actingAs($this->cashier)->get('/products/'.$this->product->id.'/barcode')->assertStatus(403);

        // Supervisor & Admin still have full access to view and modify catalog
        foreach ([$this->supervisor, $this->admin] as $manager) {
            $this->actingAs($manager)->get('/products')
                ->assertStatus(200)
                ->assertSee('+ Tambah Menu Baru')
                ->assertSee('Edit Menu');
            $this->actingAs($manager)->get('/products/create')->assertStatus(200);
            $this->actingAs($manager)->get('/products/'.$this->product->id.'/edit')->assertStatus(200);
        }
    }

    public function test_monthly_report_and_bookkeeping_is_exclusive_to_admin_and_supervisor(): void
    {
        $warehouse = User::where('email', 'gudang@poszya.com')->firstOrFail();

        // Cashier & Warehouse cannot see or access monthly report routes
        $this->actingAs($this->cashier)->get('/dashboard')->assertDontSee('Laporan & Pembukuan', false);
        $this->actingAs($this->cashier)->get('/reports/monthly')->assertStatus(403);
        $this->actingAs($this->cashier)->get('/reports/monthly/export')->assertStatus(403);
        $this->actingAs($warehouse)->get('/reports/monthly')->assertStatus(403);

        $targetMonth = '2026-12';
        Carbon::setTestNow(Carbon::create(2026, 12, 3, 15, 0, 0, config('app.timezone')));

        $cashOrder = Order::create([
            'invoice_number' => 'INV-RPT-CASH-01',
            'outlet_id' => $this->outlet->id,
            'user_id' => $this->cashier->id,
            'subtotal' => 100000,
            'discount_amount' => 0,
            'tax_amount' => 11000,
            'total' => 111000,
            'paid_amount' => 120000,
            'change_amount' => 9000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
        ]);

        $testProduct = Product::where('has_variant', false)
            ->where('id', '!=', $this->product->id)
            ->firstOrFail();

        OrderItem::create([
            'order_id' => $cashOrder->id,
            'product_id' => $testProduct->id,
            'qty' => 2,
            'cogs' => 15000,
            'unit_price' => 50000,
            'discount_amount' => 0,
            'total_price' => 100000,
        ]);

        $qrisOrder = Order::create([
            'invoice_number' => 'INV-RPT-QRIS-01',
            'outlet_id' => $this->outlet->id,
            'user_id' => $this->cashier->id,
            'subtotal' => 200000,
            'discount_amount' => 10000,
            'discount_type' => 'Voucher: ETHAM10',
            'tax_amount' => 20900,
            'total' => 210900,
            'paid_amount' => 210900,
            'change_amount' => 0,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'payment_reference' => 'QRIS-REF-8899',
        ]);

        OrderItem::create([
            'order_id' => $qrisOrder->id,
            'product_id' => $testProduct->id,
            'qty' => 3,
            'cogs' => 15000,
            'unit_price' => 66666,
            'discount_amount' => 0,
            'total_price' => 200000,
        ]);

        foreach ([$this->supervisor, $this->admin] as $manager) {
            $this->actingAs($manager)->get('/dashboard')->assertSee('Laporan & Pembukuan', false);

            $this->actingAs($manager)->get("/reports/monthly?month={$targetMonth}")
                ->assertStatus(200)
                ->assertSee('Laporan & Pembukuan Bulanan', false)
                ->assertSee('Buku Besar Transaksi Barang & Pembayaran', false)
                ->assertSee('Modal HPP & Laba', false)
                ->assertSee('Tunai (Cash)')
                ->assertSee('QRIS')
                ->assertDontSee('Kasbon / Piutang')
                ->assertSee($testProduct->name)
                ->assertSee('2 '.$testProduct->unit)
                ->assertSee('3 '.$testProduct->unit)
                ->assertSee($cashOrder->invoice_number)
                ->assertSee($qrisOrder->invoice_number)
                ->assertSee('QRIS-REF-8899');
        }

        // Filter by QRIS only excludes cash invoice from ledger
        $this->actingAs($this->supervisor)
            ->get("/reports/monthly?month={$targetMonth}&payment_method=qris")
            ->assertStatus(200)
            ->assertSee($qrisOrder->invoice_number)
            ->assertDontSee($cashOrder->invoice_number);

        // CSV Export succeeds with ledger & product items data
        $exportRes = $this->actingAs($this->admin)
            ->get("/reports/monthly/export?month={$targetMonth}");
        $exportRes->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $exportRes->headers->get('content-type'));
        $csvContent = $exportRes->streamedContent();
        $this->assertStringContainsString('INV-RPT-CASH-01', $csvContent);
        $this->assertStringContainsString('INV-RPT-QRIS-01', $csvContent);
        $this->assertStringContainsString('Daftar Barang', $csvContent);
        $this->assertStringContainsString($testProduct->name, $csvContent);
        $this->assertStringContainsString('QRIS', $csvContent);

        // Kasbon payment method is disabled at POS UI & checkout API
        $this->actingAs($this->cashier)->get('/pos')
            ->assertStatus(200)
            ->assertDontSee("paymentForm.method = 'kasbon'", false)
            ->assertSee("paymentForm.method = 'transfer'", false);

        $this->actingAs($this->cashier)->postJson('/pos/checkout', [
            'items' => [
                ['product_id' => $this->product->id, 'qty' => 1],
            ],
            'payment_method' => 'kasbon',
            'paid_amount' => 50000,
        ])->assertStatus(422);

        Carbon::setTestNow();
    }

    public function test_multi_variant_products_are_separated_in_catalog_and_pos(): void
    {
        $amplang = Product::where('sku', 'OLH-AMP-001')->with('variants')->firstOrFail();
        $v1 = $amplang->variants->firstWhere('sku', 'OLH-AMP-001-100G');
        $v2 = $amplang->variants->firstWhere('sku', 'OLH-AMP-001-250G');

        $this->assertNotNull($v1);
        $this->assertNotNull($v2);

        // Set distinct stocks per variant so they are verified separately
        ProductStock::where('product_id', $amplang->id)
            ->where('variant_id', $v1->id)
            ->where('outlet_id', $this->outlet->id)
            ->update(['stock' => 0]);
        ProductStock::where('product_id', $amplang->id)
            ->where('variant_id', $v2->id)
            ->where('outlet_id', $this->outlet->id)
            ->update(['stock' => 42]);

        // Catalog renders separate rows per variant with individual SKU, prices, and stock
        $this->actingAs($this->supervisor)->get('/products')
            ->assertStatus(200)
            ->assertSee('Amplang Tenggiri Samarinda — '.$v1->name, false)
            ->assertSee('Amplang Tenggiri Samarinda — '.$v2->name, false)
            ->assertSee($v1->sku)
            ->assertSee($v2->sku)
            ->assertSee('Rp 25.000')
            ->assertSee('Rp 45.000')
            ->assertSee('• 0 Pack', false)
            ->assertSee('• 42 Pack', false)
            ->assertDontSee('2 Varian');

        // POS endpoint returns each variant as its own item with independent stock and price
        $posRes = $this->actingAs($this->cashier)->getJson('/pos/products');
        $posRes->assertStatus(200);
        $posProducts = collect($posRes->json('products'));

        $posV1 = $posProducts->firstWhere('sku', $v1->sku);
        $posV2 = $posProducts->firstWhere('sku', $v2->sku);

        $this->assertNotNull($posV1);
        $this->assertNotNull($posV2);
        $this->assertEquals($v1->id, $posV1['variant_id']);
        $this->assertEquals(0, $posV1['stock']);
        $this->assertEquals(25000, $posV1['selling_price']);
        $this->assertEquals($v2->id, $posV2['variant_id']);
        $this->assertEquals(42, $posV2['stock']);
        $this->assertEquals(45000, $posV2['selling_price']);
    }

    public function test_purchase_order_syncs_with_variant_outlet_stock_and_cross_menu_links(): void
    {
        $supplier = Supplier::firstOrFail();
        $amplang = Product::where('sku', 'OLH-AMP-001')->with('variants')->firstOrFail();
        $v1 = $amplang->variants->firstWhere('sku', 'OLH-AMP-001-100G');

        $stockRowV1 = ProductStock::where('product_id', $amplang->id)
            ->where('variant_id', $v1->id)
            ->where('outlet_id', $this->outlet->id)
            ->firstOrFail();
        $stockRowV1->update(['stock' => 2]);

        // Inventory & catalog expose Restok PO link for exact variant
        $this->actingAs($this->supervisor)->get('/inventory')
            ->assertStatus(200)
            ->assertSee('+ Restok PO')
            ->assertSee('Belanja Kulakan (PO)');

        // PO create page preselects variant, supplier, and embeds current outlet stock
        $createRes = $this->actingAs($this->supervisor)
            ->get('/purchases/create?product_id='.$amplang->id.'&variant_id='.$v1->id);
        $createRes->assertStatus(200)
            ->assertViewHas('preselectedKey', $amplang->id.'-'.$v1->id)
            ->assertViewHas('preselectedSupplierId', $amplang->supplier_id)
            ->assertViewHas('catalogItems', function ($items) use ($amplang, $v1) {
                $row = collect($items)->firstWhere('key', $amplang->id.'-'.$v1->id);

                return $row !== null
                    && $row['current_stock'] === 2
                    && $row['is_low_stock'] === true
                    && $row['supplier_id'] === $amplang->supplier_id;
            });

        $sarung = Product::where('sku', 'BTK-SRG-001')->with(['variants', 'supplier'])->firstOrFail();
        $sarungV1 = $sarung->variants->firstOrFail();
        $this->assertNotEquals($amplang->supplier_id, $sarung->supplier_id);
        $this->assertEquals('Koperasi Pengrajin Tenun & Kriya Kaltim', $sarung->supplier?->name);

        $this->actingAs($this->supervisor)
            ->get('/purchases/create?product_id='.$sarung->id.'&variant_id='.$sarungV1->id)
            ->assertStatus(200)
            ->assertViewHas('preselectedKey', $sarung->id.'-'.$sarungV1->id)
            ->assertViewHas('preselectedSupplierId', $sarung->supplier_id)
            ->assertSee('onSelectSupplier()', false)
            ->assertSee('filteredCatalogItems', false)
            ->assertViewHas('catalogItems', function ($items) use ($amplang, $sarung) {
                $amplangItems = collect($items)->where('supplier_id', $amplang->supplier_id);
                $sarungItems = collect($items)->where('supplier_id', $sarung->supplier_id);

                return $amplangItems->contains('product_id', $amplang->id)
                    && ! $amplangItems->contains('product_id', $sarung->id)
                    && $sarungItems->contains('product_id', $sarung->id)
                    && ! $sarungItems->contains('product_id', $amplang->id);
            });

        // Submitting multi-variant product without variant_id is rejected to prevent ghost stock
        $this->actingAs($this->supervisor)->post('/purchases', [
            'supplier_id' => $supplier->id,
            'items' => [
                [
                    'product_id' => $amplang->id,
                    'variant_id' => null,
                    'qty_ordered' => 15,
                    'unit_cost' => 16000,
                ],
            ],
        ])->assertSessionHasErrors('items.0.product_id');

        // Creating PO with exact variant succeeds
        $storeRes = $this->actingAs($this->supervisor)->post('/purchases', [
            'supplier_id' => $supplier->id,
            'notes' => 'Restok Kemasan 100g',
            'items' => [
                [
                    'product_id' => $amplang->id,
                    'variant_id' => $v1->id,
                    'qty_ordered' => 15,
                    'unit_cost' => 16000,
                ],
            ],
        ]);

        $po = PurchaseOrder::latest('id')->firstOrFail();
        $storeRes->assertRedirect(route('purchases.show', $po->id));

        // Goods receipt page pre-populates automatic batch number yet remains editable for manual input
        $poItem = $po->items()->firstOrFail();
        $expectedAutoBatch = 'BATCH-'.$po->ordered_at->format('Ymd').'-'.Str::afterLast($po->po_number, '-').'-01';
        $showRes = $this->actingAs($this->supervisor)->get('/purchases/'.$po->id);
        $showRes->assertStatus(200)
            ->assertViewHas('autoBatchNumbers', function ($batches) use ($poItem, $expectedAutoBatch) {
                return ($batches[$poItem->id] ?? null) === $expectedAutoBatch;
            })
            ->assertSee($expectedAutoBatch);
        $this->assertStringNotContainsString('readonly', $showRes->getContent());

        // Receiving goods without manual batch_number automatically records generated batch number
        $this->actingAs($this->supervisor)->post('/purchases/'.$po->id.'/receive', [
            'items' => [
                [
                    'item_id' => $poItem->id,
                    'qty_received' => 15,
                    'batch_number' => '',
                    'expired_date' => '2027-06-01',
                ],
            ],
        ])->assertRedirect(route('purchases.show', $po->id));

        $this->assertEquals($expectedAutoBatch, $poItem->fresh()->batch_number);
        $this->assertDatabaseHas('product_batches', [
            'product_id' => $amplang->id,
            'variant_id' => $v1->id,
            'batch_number' => $expectedAutoBatch,
            'qty_received' => 15,
        ]);

        $this->assertEquals(17, $stockRowV1->fresh()->stock);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $amplang->id,
            'variant_id' => $v1->id,
            'type' => 'in_purchase',
            'reference_number' => $po->po_number,
            'quantity' => 15,
            'stock_before' => 2,
            'stock_after' => 17,
        ]);

        $this->actingAs($this->supervisor)->get('/purchases')
            ->assertStatus(200)
            ->assertSee($amplang->name)
            ->assertSee($v1->name);

        $this->actingAs($this->supervisor)->get('/purchases/'.$po->id)
            ->assertStatus(200)
            ->assertSee('Amplang Tenggiri Samarinda — '.$v1->name, false)
            ->assertSee('17 Pack');

        $this->assertTrue(InventoryMovement::where('reference_number', $po->po_number)->exists());

        // Manual custom batch number typed by user is preserved on another PO
        $this->actingAs($this->supervisor)->post('/purchases', [
            'supplier_id' => $supplier->id,
            'items' => [
                [
                    'product_id' => $amplang->id,
                    'variant_id' => $v1->id,
                    'qty_ordered' => 5,
                    'unit_cost' => 16000,
                ],
            ],
        ]);
        $manualPo = PurchaseOrder::latest('id')->firstOrFail();
        $manualPoItem = $manualPo->items()->firstOrFail();
        $this->actingAs($this->supervisor)->post('/purchases/'.$manualPo->id.'/receive', [
            'items' => [
                [
                    'item_id' => $manualPoItem->id,
                    'qty_received' => 5,
                    'batch_number' => 'MANUAL-BATCH-99',
                    'expired_date' => '2027-08-01',
                ],
            ],
        ])->assertRedirect(route('purchases.show', $manualPo->id));
        $this->assertEquals('MANUAL-BATCH-99', $manualPoItem->fresh()->batch_number);
        $this->assertDatabaseHas('product_batches', [
            'product_id' => $amplang->id,
            'variant_id' => $v1->id,
            'batch_number' => 'MANUAL-BATCH-99',
            'qty_received' => 5,
        ]);
    }

    public function test_product_supplier_relation_persists_from_catalog(): void
    {
        $category = Category::firstOrFail();
        $koperasi = Supplier::where('name', 'Koperasi Pengrajin Tenun & Kriya Kaltim')->firstOrFail();

        $this->actingAs($this->supervisor)->post('/products', [
            'name' => 'Selendang Tenun Ulin',
            'category_id' => $category->id,
            'supplier_id' => $koperasi->id,
            'brand' => 'Kriya Nusantara Kaltim',
            'unit' => 'Pcs',
            'sku' => 'BTK-SLD-999',
            'cogs' => 90000,
            'selling_price' => 145000,
            'initial_stock' => 6,
        ])->assertRedirect('/products');

        $product = Product::where('sku', 'BTK-SLD-999')->firstOrFail();
        $this->assertEquals($koperasi->id, $product->supplier_id);

        $this->actingAs($this->supervisor)
            ->get('/purchases/create?product_id='.$product->id)
            ->assertStatus(200)
            ->assertViewHas('preselectedSupplierId', $koperasi->id);
    }
}
