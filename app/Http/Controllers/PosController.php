<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Shift;
use App\Services\PosService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PosController extends Controller
{
    public function __construct(
        protected PosService $posService
    ) {}

    /**
     * Display POS Terminal
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;
        $outlet = Outlet::findOrFail($outletId);

        // Check active shift for current user
        $activeShift = Shift::with('user')
            ->where('user_id', $user->id)
            ->where('outlet_id', $outletId)
            ->where('status', 'open')
            ->latest()
            ->first();

        // Get categories
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        // Get products with stocks for current outlet
        $products = $this->formatProductsForPos($outletId);

        // Customers
        $customers = Customer::orderBy('name')->get();

        // Active & currently valid promotions for this outlet
        $promotions = $this->getValidPromotionsForOutlet($outletId);

        // Parked orders count
        $parkedCount = Order::where('outlet_id', $outletId)
            ->where('payment_status', 'parked')
            ->count();

        return view('pos.terminal', compact(
            'outlet',
            'activeShift',
            'categories',
            'products',
            'customers',
            'promotions',
            'parkedCount'
        ));
    }

    /**
     * Fetch latest catalog, outlet stocks, and valid promotions for POS synchronization
     */
    public function getProducts(Request $request): JsonResponse
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

        return response()->json([
            'success' => true,
            'products' => $this->formatProductsForPos($outletId),
            'promotions' => $this->getValidPromotionsForOutlet($outletId),
        ]);
    }

    /**
     * Fetch active promotions valid for the given outlet, date, and time window.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function getValidPromotionsForOutlet(int $outletId)
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        return Promotion::where('is_active', true)
            ->where(function ($q) use ($outletId) {
                $q->whereNull('outlet_id')->orWhere('outlet_id', $outletId);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')->orWhereDate('start_date', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
            })
            ->get()
            ->filter(function (Promotion $promo) use ($currentTime): bool {
                return (! $promo->start_time || $currentTime >= $promo->start_time)
                    && (! $promo->end_time || $currentTime <= $promo->end_time);
            })
            ->sortBy([
                ['min_purchase', 'asc'],
                ['name', 'asc'],
            ])
            ->values()
            ->map(function (Promotion $promo): array {
                return [
                    'id' => $promo->id,
                    'outlet_id' => $promo->outlet_id,
                    'name' => $promo->name,
                    'code' => $promo->code ? strtoupper(trim($promo->code)) : null,
                    'type' => $promo->type,
                    'min_purchase' => (float) $promo->min_purchase,
                    'discount_value' => (float) $promo->discount_value,
                    'max_discount' => $promo->max_discount !== null ? (float) $promo->max_discount : null,
                    'buy_qty' => $promo->buy_qty !== null ? (int) $promo->buy_qty : null,
                    'free_qty' => $promo->free_qty !== null ? (int) $promo->free_qty : null,
                    'free_product_id' => $promo->free_product_id,
                    'start_time' => $promo->start_time,
                    'end_time' => $promo->end_time,
                    'start_date' => $promo->start_date?->toDateString(),
                    'end_date' => $promo->end_date?->toDateString(),
                    'is_active' => (bool) $promo->is_active,
                ];
            });
    }

    private function formatProductsForPos(int $outletId)
    {
        return Product::where('is_active', true)
            ->with([
                'category',
                'variants',
                'stocks' => function ($q) use ($outletId) {
                    $q->where('outlet_id', $outletId);
                },
            ])
            ->orderBy('name')
            ->get()
            ->flatMap(function (Product $product): array {
                $imageUrl = $product->image
                    ? (str_starts_with($product->image, 'http') ? $product->image : asset($product->image))
                    : null;
                $unitSymbol = $product->unit ?? 'pcs';

                if ($product->has_variant && $product->variants->isNotEmpty()) {
                    return $product->variants->map(function ($v) use ($product, $imageUrl, $unitSymbol): array {
                        $variantStock = (int) ($product->stocks->where('variant_id', $v->id)->first()?->stock ?? 0);
                        $variantCogs = (float) ($v->cogs > 0 ? $v->cogs : $product->cogs);
                        $finalPrice = (float) ($product->selling_price + $v->additional_price);

                        return [
                            'key' => $product->id.'-'.$v->id,
                            'id' => $product->id,
                            'variant_id' => $v->id,
                            'variant_name' => $v->name,
                            'base_name' => $product->name,
                            'category_id' => $product->category_id,
                            'name' => $product->name.' — '.$v->name,
                            'sku' => $v->sku,
                            'barcode' => $v->barcode ?? $product->barcode,
                            'unit_symbol' => $unitSymbol,
                            'cogs' => $variantCogs,
                            'selling_price' => $finalPrice,
                            'has_variant' => false,
                            'image' => $imageUrl,
                            'stock' => $variantStock,
                            'total_stock' => $variantStock,
                            'variants' => [],
                        ];
                    })->all();
                }

                $stock = (int) ($product->stocks->whereNull('variant_id')->first()?->stock ?? 0);

                return [[
                    'key' => $product->id.'-0',
                    'id' => $product->id,
                    'variant_id' => null,
                    'variant_name' => null,
                    'base_name' => $product->name,
                    'category_id' => $product->category_id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'barcode' => $product->barcode,
                    'unit_symbol' => $unitSymbol,
                    'cogs' => (float) $product->cogs,
                    'selling_price' => (float) $product->selling_price,
                    'has_variant' => false,
                    'image' => $imageUrl,
                    'stock' => $stock,
                    'total_stock' => $stock,
                    'variants' => [],
                ]];
            })
            ->values();
    }

    /**
     * Handle POS Checkout API
     */
    public function checkout(Request $request): JsonResponse
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.variant_id' => 'nullable|integer|exists:product_variants,id',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'required|string|in:cash,qris,debit,credit,transfer,split',
            'paid_amount' => 'required|numeric|min:0',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'promo_id' => 'nullable|integer|exists:promotions,id',
            'promo_code' => 'nullable|string',
            'manual_discount_amount' => 'nullable|numeric|min:0',
            'payment_reference' => 'nullable|string|max:100',
            'loyalty_points_redeemed' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
            'split_payments' => 'nullable|array',
            'split_payments.*.method' => 'required_with:split_payments|string',
            'split_payments.*.amount' => 'required_with:split_payments|numeric|min:0.01',
        ]);

        try {
            $order = $this->posService->checkout($request->all(), $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses!',
                'order' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Start / Open Shift
     */
    public function startShift(Request $request): JsonResponse
    {
        $request->validate([
            'start_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;

        // Check if shift is already open
        $existing = Shift::where('user_id', $user->id)
            ->where('outlet_id', $outletId)
            ->where('status', 'open')
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki shift kasir yang aktif.',
            ], 422);
        }

        $shift = Shift::create([
            'user_id' => $user->id,
            'outlet_id' => $outletId,
            'start_cash' => $request->start_cash,
            'opened_at' => Carbon::now(),
            'status' => 'open',
            'notes' => $request->notes,
        ]);

        AuditLog::log('shift.opened', Shift::class, $shift->id, null, [
            'start_cash' => $shift->start_cash,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Shift kasir berhasil dibuka.',
            'shift' => $shift->load('user'),
        ]);
    }

    /**
     * Close Shift (Blind Close & Z-Report)
     */
    public function closeShift(Request $request): JsonResponse
    {
        $request->validate([
            'end_cash_actual' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;

        $shift = Shift::where('user_id', $user->id)
            ->where('outlet_id', $outletId)
            ->where('status', 'open')
            ->first();

        if (! $shift) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan shift aktif untuk ditutup.',
            ], 422);
        }

        $expectedCash = $shift->calculateExpectedCash();
        $actualCash = (float) $request->end_cash_actual;
        $variance = $actualCash - $expectedCash;

        $shift->update([
            'end_cash_system' => $expectedCash,
            'end_cash_actual' => $actualCash,
            'variance' => $variance,
            'closed_at' => Carbon::now(),
            'status' => 'closed',
            'notes' => $request->notes,
        ]);

        AuditLog::log('shift.closed', Shift::class, $shift->id, [
            'status' => 'open',
        ], [
            'status' => 'closed',
            'expected_cash' => $expectedCash,
            'actual_cash' => $actualCash,
            'variance' => $variance,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Shift kasir berhasil ditutup.',
            'z_report' => [
                'shift_id' => $shift->id,
                'cashier' => $user->name,
                'outlet' => $shift->outlet->name,
                'opened_at' => $shift->opened_at->format('d/m/Y H:i'),
                'closed_at' => $shift->closed_at->format('d/m/Y H:i'),
                'start_cash' => $shift->start_cash,
                'total_orders' => $shift->orders()->where('payment_status', 'paid')->count(),
                'cash_sales' => (float) $shift->orders()->where('payment_status', 'paid')->where('payment_method', 'cash')->sum('total'),
                'non_cash_sales' => (float) $shift->orders()->where('payment_status', 'paid')->where('payment_method', '!=', 'cash')->sum('total'),
                'paid_in' => $shift->totalCashByType('paid_in'),
                'paid_out' => $shift->totalCashByType('paid_out'),
                'expected_cash' => $expectedCash,
                'actual_cash' => $actualCash,
                'variance' => $variance,
                'variance_status' => $variance == 0 ? 'Balanced' : ($variance > 0 ? 'Overage' : 'Shortage'),
            ],
        ]);
    }

    /**
     * Record Cash Transaction (Paid-In / Paid-Out)
     */
    public function cashTransaction(Request $request): JsonResponse
    {
        $request->validate([
            'type' => 'required|in:paid_in,paid_out',
            'amount' => 'required|numeric|min:1',
            'reason' => 'required|string',
        ]);

        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;

        $shift = Shift::where('user_id', $user->id)
            ->where('outlet_id', $outletId)
            ->where('status', 'open')
            ->first();

        if (! $shift) {
            return response()->json([
                'success' => false,
                'message' => 'Harus membuka shift terlebih dahulu.',
            ], 422);
        }

        $trx = $shift->recordCashTransaction(
            $user->id,
            $user->name,
            $request->type,
            (float) $request->amount,
            $request->reason
        );

        return response()->json([
            'success' => true,
            'message' => ($request->type === 'paid_in' ? 'Kas Masuk' : 'Kas Keluar').' berhasil dicatat.',
            'transaction' => $trx,
            'new_expected_cash' => $shift->calculateExpectedCash(),
        ]);
    }

    /**
     * Park / Hold Active Order
     */
    public function parkOrder(Request $request): JsonResponse
    {
        $request->validate([
            'reference_name' => 'required|string|max:100',
            'cart_data' => 'required|array',
            'customer_id' => 'nullable|integer|exists:customers,id',
        ]);

        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;

        $parked = Order::create([
            'uuid' => (string) Str::uuid(),
            'invoice_number' => 'HOLD-'.Str::upper(Str::random(8)),
            'outlet_id' => $outletId,
            'user_id' => $user->id,
            'customer_id' => $request->customer_id,
            'payment_method' => 'parked',
            'payment_status' => 'parked',
            'reference_name' => $request->reference_name,
            'cart_data' => $request->cart_data,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Order '{$parked->reference_name}' berhasil diparkir/hold.",
            'parked' => $parked,
        ]);
    }

    /**
     * Get Parked Orders
     */
    public function getParkedOrders(Request $request): JsonResponse
    {
        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;

        $parked = Order::where('outlet_id', $outletId)
            ->where('payment_status', 'parked')
            ->with('customer')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $parked,
        ]);
    }

    /**
     * Delete Parked Order
     */
    public function deleteParkedOrder(Request $request, int $id): JsonResponse
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;
        $parked = Order::where('outlet_id', $outletId)
            ->where('payment_status', 'parked')
            ->findOrFail($id);
        $parked->delete();

        return response()->json([
            'success' => true,
            'message' => 'Parked order berhasil dihapus/diterapkan.',
        ]);
    }

    /**
     * Void Order with Supervisor Authorization
     */
    public function voidOrder(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'supervisor_pin' => 'required|string',
            'reason' => 'required|string',
        ]);

        try {
            $order = $this->posService->voidOrder(
                $request->order_id,
                $request->supervisor_pin,
                $request->reason,
                $request->user()
            );

            return response()->json([
                'success' => true,
                'message' => "Order {$order->invoice_number} berhasil di-void/refund.",
                'order' => $order,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get Recent Orders
     */
    public function getRecentOrders(Request $request): JsonResponse
    {
        $user = $request->user();
        $outletId = $user->outlet_id ?? Outlet::first()?->id ?? 1;

        $orders = Order::where('outlet_id', $outletId)
            ->where('payment_status', '!=', 'parked')
            ->with(['items.product', 'items.variant', 'customer', 'user'])
            ->latest()
            ->take(15)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }
}
