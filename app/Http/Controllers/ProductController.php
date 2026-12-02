<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductStock;
use App\Models\ProductVariant;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'brand',
            'unit',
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
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        return view('products.index', compact('products', 'categories', 'outletId'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $outlets = Outlet::where('is_active', true)->get();

        return view('products.create', compact('categories', 'brands', 'units', 'outlets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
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
        $hasVariant = $request->boolean('has_variant');
        $validated['has_variant'] = $hasVariant;
        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeProductImage($request);
        } else {
            unset($validated['image']);
        }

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
            }
        }

        AuditLog::log('product.created', Product::class, $product->id, null, $product->toArray());

        return redirect()->route('products.index')->with('success', "Produk '{$product->name}' berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $product->load(['variants', 'stocks']);

        return view('products.edit', compact('product', 'categories', 'brands', 'units'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'unit_id' => 'nullable|exists:units,id',
            'sku' => "required|string|unique:products,sku,{$product->id}",
            'barcode' => "nullable|string|unique:products,barcode,{$product->id}",
            'cogs' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeProductImage($request, $product->image);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteProductImage($product->image);
            $validated['image'] = null;
        } else {
            unset($validated['image']);
        }

        $oldData = $product->toArray();
        $product->update($validated);

        AuditLog::log('product.updated', Product::class, $product->id, $oldData, $product->toArray());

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
}
