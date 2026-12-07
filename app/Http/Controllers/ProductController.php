<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductStock;
use App\Models\ProductVariant;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;
        $categories = Category::orderBy('name')->get();

        $query = Product::with([
            'category',
            'supplier',
            'variants',
            'stocks' => function ($q) use ($outletId) {
                $q->where('outlet_id', $outletId);
            },
        ]);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%")
                    ->orWhereHas('variants', function ($vq) use ($search) {
                        $vq->where('name', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%")
                            ->orWhere('barcode', 'like', "%{$search}%");
                    });
            });
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        return view('products.index', compact('products', 'categories', 'outletId'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $brands = $this->getAvailableBrands();
        $units = $this->getAvailableUnits();
        $outlets = Outlet::where('is_active', true)->get();

        return view('products.create', compact('categories', 'suppliers', 'brands', 'units', 'outlets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'brand' => 'nullable|string|max:100',
            'unit' => 'nullable|string|max:30',
            'sku' => 'required|string|unique:products,sku',
            'barcode' => 'nullable|string|unique:products,barcode',
            'cogs' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'has_variant' => 'boolean',
            'initial_stock' => 'nullable|integer|min:0',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required_with:variants|string',
            'variants.*.sku' => 'required_with:variants|string|unique:product_variants,sku',
            'variants.*.additional_price' => 'nullable|numeric|min:0',
            'variants.*.cogs' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['brand'] = filled($validated['brand'] ?? null) ? trim($validated['brand']) : null;
        $validated['unit'] = filled($validated['unit'] ?? null) ? trim($validated['unit']) : 'pcs';
        $hasVariant = $request->boolean('has_variant');
        $validated['has_variant'] = $hasVariant;
        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeProductImage($request);
        } else {
            unset($validated['image']);
        }

        $product = DB::transaction(function () use ($request, $validated, $hasVariant) {
            $product = Product::create($validated);
            $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;

            if ($hasVariant && ! empty($request->variants)) {
                foreach ($request->variants as $v) {
                    $variant = ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $v['name'],
                        'sku' => $v['sku'],
                        'barcode' => $v['barcode'] ?? null,
                        'additional_price' => $v['additional_price'] ?? 0,
                        'cogs' => $v['cogs'] ?? $product->cogs,
                    ]);

                    $varStock = (int) ($v['stock'] ?? 0);
                    ProductStock::create([
                        'product_id' => $product->id,
                        'variant_id' => $variant->id,
                        'outlet_id' => $outletId,
                        'stock' => $varStock,
                        'min_stock' => 5,
                    ]);

                    if ($varStock > 0) {
                        ProductBatch::create([
                            'product_id' => $product->id,
                            'variant_id' => $variant->id,
                            'outlet_id' => $outletId,
                            'batch_number' => 'INIT-'.strtoupper(Str::random(5)),
                            'expired_date' => Carbon::now()->addYear()->toDateString(),
                            'qty_received' => $varStock,
                            'qty_remaining' => $varStock,
                            'buy_price' => $variant->cogs,
                        ]);

                        InventoryMovement::create([
                            'product_id' => $product->id,
                            'variant_id' => $variant->id,
                            'outlet_id' => $outletId,
                            'user_id' => $request->user()->id,
                            'type' => 'in_purchase',
                            'reference_number' => 'INIT-'.$variant->sku,
                            'quantity' => $varStock,
                            'stock_before' => 0,
                            'stock_after' => $varStock,
                            'notes' => 'Stok awal produk baru dari Katalog',
                        ]);
                    }
                }
            } else {
                $stock = (int) ($request->initial_stock ?? 0);
                ProductStock::create([
                    'product_id' => $product->id,
                    'variant_id' => null,
                    'outlet_id' => $outletId,
                    'stock' => $stock,
                    'min_stock' => 5,
                ]);

                if ($stock > 0) {
                    ProductBatch::create([
                        'product_id' => $product->id,
                        'variant_id' => null,
                        'outlet_id' => $outletId,
                        'batch_number' => 'INIT-'.strtoupper(Str::random(5)),
                        'expired_date' => Carbon::now()->addYear()->toDateString(),
                        'qty_received' => $stock,
                        'qty_remaining' => $stock,
                        'buy_price' => $product->cogs,
                    ]);

                    InventoryMovement::create([
                        'product_id' => $product->id,
                        'variant_id' => null,
                        'outlet_id' => $outletId,
                        'user_id' => $request->user()->id,
                        'type' => 'in_purchase',
                        'reference_number' => 'INIT-'.$product->sku,
                        'quantity' => $stock,
                        'stock_before' => 0,
                        'stock_after' => $stock,
                        'notes' => 'Stok awal produk baru dari Katalog',
                    ]);
                }
            }

            return $product;
        });

        AuditLog::log('product.created', Product::class, $product->id, null, $product->toArray());

        return redirect()->route('products.index')->with('success', "Produk '{$product->name}' berhasil ditambahkan.");
    }

    public function edit(Request $request, Product $product): View
    {
        $outletId = $request->user()->outlet_id ?? Outlet::first()?->id ?? 1;
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $brands = $this->getAvailableBrands();
        $units = $this->getAvailableUnits();
        $product->load([
            'supplier',
            'variants',
            'stocks' => fn ($q) => $q->where('outlet_id', $outletId),
        ]);

        return view('products.edit', compact('product', 'categories', 'suppliers', 'brands', 'units'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'brand' => 'nullable|string|max:100',
            'unit' => 'nullable|string|max:30',
            'sku' => "required|string|unique:products,sku,{$product->id}",
            'barcode' => "nullable|string|unique:products,barcode,{$product->id}",
            'cogs' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'boolean',
            'variants' => 'nullable|array',
            'variants.*.id' => 'required|integer|exists:product_variants,id',
            'variants.*.name' => 'required|string|max:255',
            'variants.*.additional_price' => 'required|numeric|min:0',
            'variants.*.cogs' => 'nullable|numeric|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['brand'] = filled($validated['brand'] ?? null) ? trim($validated['brand']) : null;
        $validated['unit'] = filled($validated['unit'] ?? null) ? trim($validated['unit']) : 'pcs';
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeProductImage($request, $product->image);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteProductImage($product->image);
            $validated['image'] = null;
        } else {
            unset($validated['image']);
        }

        unset($validated['variants']);

        $oldData = $product->toArray();

        DB::transaction(function () use ($request, $product, $validated) {
            $product->update($validated);

            if ($product->has_variant && ! empty($request->variants)) {
                foreach ($request->variants as $variantData) {
                    ProductVariant::where('product_id', $product->id)
                        ->where('id', $variantData['id'])
                        ->update([
                            'name' => $variantData['name'],
                            'additional_price' => $variantData['additional_price'] ?? 0,
                            'cogs' => $variantData['cogs'] ?? $product->cogs,
                        ]);
                }
            }
        });

        AuditLog::log('product.updated', Product::class, $product->id, $oldData, $product->fresh()->toArray());

        return redirect()->route('products.index')->with('success', "Produk '{$product->name}' berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $imagePath = $product->image;

        try {
            $product->delete();
        } catch (QueryException $e) {
            return redirect()->route('products.index')
                ->with('error', "Produk '{$name}' tidak dapat dihapus karena masih terikat riwayat transaksi atau stok.");
        }

        $this->deleteProductImage($imagePath);

        AuditLog::log('product.deleted', Product::class, $product->id, ['name' => $name]);

        return redirect()->route('products.index')->with('success', "Produk '{$name}' berhasil dihapus.");
    }

    private function storeProductImage(Request $request, ?string $existingPath = null): string
    {
        $this->deleteProductImage($existingPath);

        $dir = public_path('uploads/products');
        File::ensureDirectoryExists($dir);

        $file = $request->file('image');
        $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/products/'.$filename;
    }

    private function deleteProductImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            File::delete(public_path($path));
        }
    }

    /**
     * Print Barcode Labels View
     */
    public function barcode(Product $product): View
    {
        $product->load('variants');

        return view('products.barcode', compact('product'));
    }

    /**
     * @return Collection<int, string>
     */
    private function getAvailableBrands()
    {
        $defaults = collect([
            'UMKM Kaltim Pilihan',
            'Kriya Nusantara Kaltim',
            'Etham Roastery & Kafe',
        ]);

        return Product::whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->pluck('brand')
            ->merge($defaults)
            ->unique()
            ->sort()
            ->values();
    }

    /**
     * @return Collection<int, string>
     */
    private function getAvailableUnits()
    {
        $defaults = collect(['Pcs', 'Pack', 'Cup', 'Box', 'Botol', 'Porsi', 'Kg']);

        return Product::whereNotNull('unit')
            ->where('unit', '!=', '')
            ->distinct()
            ->pluck('unit')
            ->merge($defaults)
            ->unique()
            ->values();
    }
}
