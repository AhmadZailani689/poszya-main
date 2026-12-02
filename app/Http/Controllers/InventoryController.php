<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\InventoryMovement;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductStock;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryController extends Controller
{
    /**
     * Stock Overview & Low Stock List
     */
    public function index(Request $request): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

        $validStockScope = function ($q) {
            $q->whereNotNull('variant_id')
                ->orWhereHas('product', fn ($p) => $p->where('has_variant', false));
        };

        $stocks = ProductStock::where('outlet_id', $outletId)
            ->where($validStockScope)
            ->with(['product.category', 'variant'])
            ->when($request->filled('low_stock'), function ($q) {
                $q->whereRaw('stock <= min_stock');
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->whereHas('product', function ($p) use ($s) {
                    $p->where('name', 'like', "%{$s}%")->orWhere('sku', 'like', "%{$s}%");
                });
            })
            ->paginate(15);

        // Low stock count
        $lowStockTotal = ProductStock::where('outlet_id', $outletId)
            ->where($validStockScope)
            ->whereRaw('stock <= min_stock')
            ->count();

        // Expiring batches in next 30 days
        $expiringBatches = ProductBatch::where('outlet_id', $outletId)
            ->where('qty_remaining', '>', 0)
            ->where('expired_date', '<=', Carbon::now()->addDays(30))
            ->with(['product', 'variant'])
            ->orderBy('expired_date')
            ->take(10)
            ->get();

        return view('inventory.index', compact('stocks', 'lowStockTotal', 'expiringBatches', 'outletId'));
    }

    /**
     * Stock Movement Audit Trail (Stock Card)
     */
    public function movements(Request $request): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

        $query = InventoryMovement::where('outlet_id', $outletId)
            ->with(['product', 'variant', 'user']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $movements = $query->latest()->paginate(20)->withQueryString();
        $products = Product::orderBy('name')->get();

        return view('inventory.movements', compact('movements', 'products'));
    }

    /**
     * Show Stock Adjustment / Write-Off Form
     */
    public function createAdjustment(Request $request): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

        $products = Product::where('is_active', true)
            ->with([
                'variants',
                'stocks' => fn ($q) => $q->where('outlet_id', $outletId),
            ])
            ->orderBy('name')
            ->get();

        $stockItems = [];
        foreach ($products as $product) {
            if ($product->has_variant && $product->variants->isNotEmpty()) {
                foreach ($product->variants as $variant) {
                    $qty = (int) ($product->stocks->where('variant_id', $variant->id)->first()?->stock ?? 0);
                    $stockItems[] = [
                        'key' => $product->id.'-'.$variant->id,
                        'product_id' => $product->id,
                        'variant_id' => $variant->id,
                        'label' => "{$product->name} ({$variant->name}) — SKU: {$variant->sku}",
                        'stock' => $qty,
                    ];
                }
            } else {
                $qty = (int) ($product->stocks->whereNull('variant_id')->first()?->stock ?? 0);
                $stockItems[] = [
                    'key' => $product->id.'-0',
                    'product_id' => $product->id,
                    'variant_id' => null,
                    'label' => "{$product->name} — SKU: {$product->sku}",
                    'stock' => $qty,
                ];
            }
        }

        return view('inventory.adjustment', compact('products', 'stockItems'));
    }

    /**
     * Process Stock Adjustment / Write-Off
     */
    public function storeAdjustment(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'type' => 'required|in:adjustment_add,adjustment_sub,write_off_expired,write_off_damaged',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
        ]);

        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;
        $user = $request->user();

        DB::transaction(function () use ($request, $outletId, $user) {
            $productId = (int) $request->product_id;
            $variantId = $request->filled('variant_id') ? (int) $request->variant_id : null;
            $qty = (int) $request->quantity;
            $isAdd = ($request->type === 'adjustment_add');

            $product = Product::findOrFail($productId);
            if ($product->has_variant && is_null($variantId)) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk ini memiliki varian. Silakan pilih varian produk terlebih dahulu.',
                ]);
            }

            $stock = ProductStock::where('product_id', $productId)
                ->where('variant_id', $variantId)
                ->where('outlet_id', $outletId)
                ->lockForUpdate()
                ->first();

            if (! $isAdd) {
                $available = $stock ? (int) $stock->stock : 0;
                if ($available <= 0) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok barang saat ini 0, tidak dapat dilakukan penarikan atau write-off.',
                    ]);
                }
                if ($qty > $available) {
                    throw ValidationException::withMessages([
                        'quantity' => "Jumlah penarikan/write-off ({$qty}) melebihi stok tersedia ({$available}).",
                    ]);
                }
            }

            if (! $stock) {
                $stock = ProductStock::create([
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'outlet_id' => $outletId,
                    'stock' => 0,
                    'min_stock' => 5,
                ]);
            }

            $stockBefore = $stock->stock;

            if ($isAdd) {
                $stock->increment('stock', $qty);
                $movementType = 'adjustment';
            } else {
                $stock->decrement('stock', $qty);

                $batches = ProductBatch::where('product_id', $productId)
                    ->where('variant_id', $variantId)
                    ->where('outlet_id', $outletId)
                    ->where('qty_remaining', '>', 0)
                    ->orderByRaw('expired_date IS NULL, expired_date ASC')
                    ->lockForUpdate()
                    ->get();

                $remaining = $qty;
                foreach ($batches as $batch) {
                    if ($remaining <= 0) {
                        break;
                    }
                    $take = min($batch->qty_remaining, $remaining);
                    $batch->decrement('qty_remaining', $take);
                    $remaining -= $take;
                }

                $movementType = match ($request->type) {
                    'write_off_expired' => 'write_off_expired',
                    'write_off_damaged' => 'write_off_damaged',
                    default => 'adjustment',
                };
            }

            $stockAfter = $stock->fresh()->stock;
            $finalQty = $stockAfter - $stockBefore;

            InventoryMovement::create([
                'product_id' => $productId,
                'variant_id' => $variantId,
                'outlet_id' => $outletId,
                'type' => $movementType,
                'reference_number' => 'ADJ-'.date('YmdHis'),
                'quantity' => $finalQty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'user_id' => $user->id,
                'notes' => $request->reason,
            ]);

            AuditLog::log('inventory.adjustment', ProductStock::class, $stock->id, [
                'stock_before' => $stockBefore,
            ], [
                'stock_after' => $stockAfter,
                'type' => $request->type,
                'reason' => $request->reason,
            ]);
        });

        return redirect()->route('inventory.index')->with('success', 'Penyesuaian stok berhasil disimpan.');
    }
}
