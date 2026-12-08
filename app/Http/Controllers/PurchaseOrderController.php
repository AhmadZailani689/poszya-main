<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\InventoryMovement;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductStock;
use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function index(Request $request): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

        $orders = PurchaseOrder::where('outlet_id', $outletId)
            ->with(['supplier', 'user', 'outlet', 'items.product', 'items.variant'])
            ->latest()
            ->paginate(15);

        $lowStockCount = ProductStock::where('outlet_id', $outletId)
            ->where(function ($q) {
                $q->whereNotNull('variant_id')
                    ->orWhereHas('product', fn ($p) => $p->where('has_variant', false));
            })
            ->whereRaw('stock <= min_stock')
            ->count();

        $pendingCount = PurchaseOrder::where('outlet_id', $outletId)
            ->where('status', '!=', 'received')
            ->count();

        return view('purchases.index', compact('orders', 'lowStockCount', 'pendingCount'));
    }

    public function create(Request $request): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;
        $outlet = Outlet::find($outletId);
        $suppliers = Supplier::orderBy('name')->get();

        $products = Product::where('is_active', true)
            ->with([
                'category',
                'supplier',
                'variants',
                'stocks' => fn ($q) => $q->where('outlet_id', $outletId),
            ])
            ->orderBy('name')
            ->get();

        $catalogItems = $products->flatMap(function (Product $product): array {
            $unit = $product->unit ?? 'pcs';

            if ($product->has_variant && $product->variants->isNotEmpty()) {
                return $product->variants->map(function (ProductVariant $variant) use ($product, $unit): array {
                    $stockRow = $product->stocks->where('variant_id', $variant->id)->first();
                    $currentStock = (int) ($stockRow?->stock ?? 0);
                    $minStock = (int) ($stockRow?->min_stock ?? 5);
                    $cogs = (float) ($variant->cogs > 0 ? $variant->cogs : $product->cogs);

                    return [
                        'key' => $product->id.'-'.$variant->id,
                        'product_id' => $product->id,
                        'variant_id' => $variant->id,
                        'supplier_id' => $product->supplier_id,
                        'supplier_name' => $product->supplier?->name,
                        'name' => $product->name.' — '.$variant->name,
                        'sku' => $variant->sku,
                        'category' => $product->category?->name ?? '-',
                        'unit' => $unit,
                        'cogs' => $cogs,
                        'selling_price' => (float) ($product->selling_price + $variant->additional_price),
                        'current_stock' => $currentStock,
                        'min_stock' => $minStock,
                        'is_low_stock' => $currentStock <= $minStock,
                    ];
                })->all();
            }

            $stockRow = $product->stocks->whereNull('variant_id')->first();
            $currentStock = (int) ($stockRow?->stock ?? 0);
            $minStock = (int) ($stockRow?->min_stock ?? 5);

            return [[
                'key' => $product->id.'-0',
                'product_id' => $product->id,
                'variant_id' => null,
                'supplier_id' => $product->supplier_id,
                'supplier_name' => $product->supplier?->name,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category?->name ?? '-',
                'unit' => $unit,
                'cogs' => (float) $product->cogs,
                'selling_price' => (float) $product->selling_price,
                'current_stock' => $currentStock,
                'min_stock' => $minStock,
                'is_low_stock' => $currentStock <= $minStock,
            ]];
        })->values();

        $preselectedKey = null;
        if ($request->filled('product_id')) {
            $reqProdId = (int) $request->input('product_id');
            $reqVarId = $request->filled('variant_id') ? (int) $request->input('variant_id') : 0;
            $candidateKey = $reqProdId.'-'.$reqVarId;
            if ($catalogItems->contains('key', $candidateKey)) {
                $preselectedKey = $candidateKey;
            } else {
                $firstForProduct = $catalogItems->firstWhere('product_id', $reqProdId);
                $preselectedKey = $firstForProduct['key'] ?? null;
            }
        }

        $preselectedSupplierId = $preselectedKey
            ? ($catalogItems->firstWhere('key', $preselectedKey)['supplier_id'] ?? null)
            : null;

        return view('purchases.create', compact('suppliers', 'catalogItems', 'outlet', 'preselectedKey', 'preselectedSupplierId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.variant_id' => 'nullable|exists:product_variants,id',
            'items.*.qty_ordered' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        foreach ($request->items as $idx => $item) {
            $product = Product::with('variants')->findOrFail($item['product_id']);
            $variantId = ! empty($item['variant_id']) ? (int) $item['variant_id'] : null;

            if ($variantId !== null && ! $product->variants->contains('id', $variantId)) {
                throw ValidationException::withMessages([
                    "items.{$idx}.variant_id" => 'Varian tidak sesuai dengan produk yang dipilih.',
                ]);
            }

            if ($product->has_variant && $product->variants->isNotEmpty() && $variantId === null) {
                throw ValidationException::withMessages([
                    "items.{$idx}.product_id" => "Pilih varian spesifik untuk produk '{$product->name}'.",
                ]);
            }
        }

        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

        $po = DB::transaction(function () use ($request, $outletId) {
            $countToday = PurchaseOrder::whereDate('created_at', Carbon::today())->count() + 1;
            $poNumber = sprintf('PO-%s-%04d', date('Ymd'), $countToday);

            $totalAmount = 0;
            foreach ($request->items as $item) {
                $totalAmount += $item['qty_ordered'] * $item['unit_cost'];
            }

            $purchaseOrder = PurchaseOrder::create([
                'po_number' => $poNumber,
                'supplier_id' => $request->supplier_id,
                'outlet_id' => $outletId,
                'user_id' => $request->user()->id,
                'total_amount' => $totalAmount,
                'status' => 'ordered',
                'notes' => $request->notes,
                'ordered_at' => Carbon::now(),
            ]);

            foreach ($request->items as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => ! empty($item['variant_id']) ? (int) $item['variant_id'] : null,
                    'qty_ordered' => $item['qty_ordered'],
                    'qty_received' => 0,
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $item['qty_ordered'] * $item['unit_cost'],
                ]);
            }

            return $purchaseOrder;
        });

        return redirect()->route('purchases.show', $po->id)->with('success', "Purchase Order {$po->po_number} berhasil dibuat.");
    }

    public function show(PurchaseOrder $purchase): View
    {
        $purchase->load([
            'supplier',
            'outlet',
            'user',
            'items.product.stocks' => fn ($q) => $q->where('outlet_id', $purchase->outlet_id),
            'items.variant',
        ]);

        $autoBatchNumbers = [];
        foreach ($purchase->items->values() as $idx => $item) {
            $autoBatchNumbers[$item->id] = $this->generateBatchNumber($purchase, $idx + 1);
        }

        return view('purchases.show', compact('purchase', 'autoBatchNumbers'));
    }

    /**
     * Receive Inbound Goods (Goods Receipt & FEFO Batches)
     */
    public function receiveGoods(Request $request, PurchaseOrder $purchase): RedirectResponse
    {
        if ($purchase->status === 'received') {
            return back()->with('error', "Purchase Order {$purchase->po_number} sudah diterima sebelumnya.");
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:purchase_order_items,id',
            'items.*.qty_received' => 'required|integer|min:1',
            'items.*.batch_number' => 'nullable|string',
            'items.*.expired_date' => 'nullable|date',
        ]);

        $user = $request->user();

        DB::transaction(function () use ($request, $purchase, $user) {
            foreach (array_values($request->items) as $idx => $receivedItem) {
                $poItem = PurchaseOrderItem::where('purchase_order_id', $purchase->id)
                    ->findOrFail($receivedItem['item_id']);
                $qty = (int) $receivedItem['qty_received'];
                $batchInput = trim((string) ($receivedItem['batch_number'] ?? ''));
                $batchNumber = $batchInput !== '' ? $batchInput : $this->generateBatchNumber($purchase, $idx + 1);
                $expiredDate = $receivedItem['expired_date'] ?: null;

                $poItem->update([
                    'qty_received' => $poItem->qty_received + $qty,
                    'batch_number' => $batchNumber,
                    'expired_date' => $expiredDate,
                ]);

                // Update or Create Product Stock
                $stock = ProductStock::firstOrCreate(
                    [
                        'product_id' => $poItem->product_id,
                        'variant_id' => $poItem->variant_id,
                        'outlet_id' => $purchase->outlet_id,
                    ],
                    ['stock' => 0, 'min_stock' => 5]
                );

                $stockBefore = $stock->stock;

                // Weighted Average COGS Calculation (Variant-aware)
                $product = Product::findOrFail($poItem->product_id);
                $variant = $poItem->variant_id ? ProductVariant::find($poItem->variant_id) : null;
                $oldCogs = $variant ? (float) $variant->cogs : (float) $product->cogs;
                $newBuyPrice = (float) $poItem->unit_cost;

                if ($stockBefore + $qty > 0) {
                    $newCogs = round((($stockBefore * $oldCogs) + ($qty * $newBuyPrice)) / ($stockBefore + $qty), 2);
                    if ($variant) {
                        $variant->update(['cogs' => $newCogs]);
                    } else {
                        $product->update(['cogs' => $newCogs]);
                    }
                }

                $stock->increment('stock', $qty);
                $stockAfter = $stock->fresh()->stock;

                // Create Batch Record for FEFO
                ProductBatch::create([
                    'product_id' => $poItem->product_id,
                    'variant_id' => $poItem->variant_id,
                    'outlet_id' => $purchase->outlet_id,
                    'batch_number' => $batchNumber,
                    'expired_date' => $expiredDate,
                    'qty_received' => $qty,
                    'qty_remaining' => $qty,
                    'buy_price' => $poItem->unit_cost,
                ]);

                // Inventory Movement Audit Log
                InventoryMovement::create([
                    'product_id' => $poItem->product_id,
                    'variant_id' => $poItem->variant_id,
                    'outlet_id' => $purchase->outlet_id,
                    'type' => 'in_purchase',
                    'reference_number' => $purchase->po_number,
                    'quantity' => $qty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'user_id' => $user->id,
                    'notes' => "Penerimaan PO {$purchase->po_number} - Batch: {$batchNumber}",
                ]);
            }

            $purchase->update([
                'status' => 'received',
                'received_at' => Carbon::now(),
            ]);

            AuditLog::log('purchase.received', PurchaseOrder::class, $purchase->id, [
                'status' => 'ordered',
            ], [
                'status' => 'received',
            ]);
        });

        return redirect()->route('purchases.show', $purchase->id)->with('success', 'Barang berhasil diterima, batch dicatat, dan stok bertambah.');
    }

    /**
     * Generate structured automatic batch code based on PO date, number, and item sequence.
     */
    private function generateBatchNumber(PurchaseOrder $purchase, int $itemPosition): string
    {
        $datePart = ($purchase->ordered_at ?? Carbon::now())->format('Ymd');
        $poDigits = preg_replace('/[^A-Z0-9]/i', '', Str::afterLast($purchase->po_number, '-'));
        $poSuffix = $poDigits !== '' ? strtoupper($poDigits) : str_pad((string) $purchase->id, 4, '0', STR_PAD_LEFT);
        $seqPart = str_pad((string) $itemPosition, 2, '0', STR_PAD_LEFT);

        return "BATCH-{$datePart}-{$poSuffix}-{$seqPart}";
    }
}
