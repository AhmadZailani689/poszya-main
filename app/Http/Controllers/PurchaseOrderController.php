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
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function index(Request $request): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

        $orders = PurchaseOrder::where('outlet_id', $outletId)
            ->with(['supplier', 'user', 'items.product'])
            ->latest()
            ->paginate(15);

        return view('purchases.index', compact('orders'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::where('is_active', true)->with('variants')->orderBy('name')->get();

        return view('purchases.create', compact('suppliers', 'products'));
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
                    'variant_id' => $item['variant_id'] ?? null,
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
        $purchase->load(['supplier', 'outlet', 'user', 'items.product', 'items.variant']);

        return view('purchases.show', compact('purchase'));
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
            foreach ($request->items as $receivedItem) {
                $poItem = PurchaseOrderItem::where('purchase_order_id', $purchase->id)
                    ->findOrFail($receivedItem['item_id']);
                $qty = (int) $receivedItem['qty_received'];
                $batchNumber = $receivedItem['batch_number'] ?: ('BATCH-'.strtoupper(Str::random(6)));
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
}
