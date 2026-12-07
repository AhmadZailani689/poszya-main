<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('products.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Edit Menu: {{ $product->name }}
                        </h2>
                        <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 text-[10px]">
                            Update Sat-Set <i class="fa-solid fa-pen-nib ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Sesuaikan detail harga, barcode, atau status keaktifan menu.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" x-data="{ previewUrl: @js($product->image ? asset($product->image) : null), removeImage: false }" class="cute-card p-6 sm:p-8 space-y-7">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-tag"></i>
                        </div>
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Informasi Menu Produk</h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Menu *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="cute-input">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori *</label>
                        <select name="category_id" required class="cute-input">
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Brand / Merk</label>
                        <input type="text" name="brand" list="brand-options" value="{{ old('brand', $product->brand) }}" placeholder="-- Tanpa Brand --" class="cute-input">
                        <datalist id="brand-options">
                            @foreach ($brands as $b)
                                <option value="{{ $b }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Supplier Utama</label>
                        <select name="supplier_id" class="cute-input">
                            <option value="">-- Pilih Supplier Rekanan --</option>
                            @foreach ($suppliers as $s)
                                <option value="{{ $s->id }}" {{ old('supplier_id', $product->supplier_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id') <span class="text-rose-500 text-[11px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Satuan (UoM)</label>
                        <select name="unit" class="cute-input">
                            @foreach ($units as $u)
                                <option value="{{ $u }}" {{ old('unit', $product->unit ?? 'Pcs') == $u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">SKU Unik *</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="cute-input font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Barcode Scanner</label>
                        <div class="relative">
                            <input type="text" name="barcode" value="{{ old('barcode', $product->barcode) }}" class="cute-input font-mono pl-9">
                            <i class="fa-solid fa-barcode text-slate-400 absolute left-3.5 top-3.5 text-xs"></i>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Modal HPP (COGS) *</label>
                        <input type="number" name="cogs" value="{{ old('cogs', $product->cogs) }}" required class="cute-input font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga Jual Normal *</label>
                        <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required class="cute-input font-black text-pastel-mint-900 bg-pastel-mint-50/30">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Produk (Opsional)</label>
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50/70 border border-dashed border-slate-200">
                            <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0 shadow-xs">
                                <template x-if="previewUrl && !removeImage">
                                    <img :src="previewUrl" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!previewUrl || removeImage">
                                    <i class="fa-regular fa-image text-2xl text-slate-300"></i>
                                </template>
                            </div>
                            <div class="flex-1 space-y-2">
                                <input
                                    type="file"
                                    name="image"
                                    accept="image/jpeg,image/png,image/webp"
                                    @change="const f = $event.target.files[0]; if (f) { previewUrl = URL.createObjectURL(f); removeImage = false; }"
                                    class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-pastel-mint-100 file:text-pastel-mint-900 hover:file:bg-pastel-mint-200 cursor-pointer"
                                >
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-[11px] text-slate-400">Format JPG, PNG, atau WEBP (maks. 2 MB).</p>
                                    @if ($product->image)
                                        <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-rose-600 cursor-pointer">
                                            <input type="checkbox" name="remove_image" value="1" x-model="removeImage" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                            <span>Hapus foto saat ini</span>
                                        </label>
                                    @endif
                                </div>
                                @error('image') <span class="text-rose-500 text-[11px] font-bold block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="flex items-center cursor-pointer mt-2">
                            <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pastel-mint-500"></div>
                            <span class="ml-2.5 text-xs font-extrabold text-slate-800">Menu Aktif Siap Jual</span>
                        </label>
                    </div>
                </div>
            </div>

            @if ($product->has_variant && $product->variants->isNotEmpty())
                <div class="space-y-3 pt-2">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Varian Menu & Harga Tambahan</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Perubahan harga & nama varian langsung tersinkron ke Meja Kasir.</p>
                        </div>
                        <a href="{{ route('inventory.adjustment') }}" class="text-[11px] font-bold text-[#3B683A] hover:underline">
                            Atur Stok Varian →
                        </a>
                    </div>

                    <div class="space-y-2.5">
                        @foreach ($product->variants as $idx => $variant)
                            @php
                                $vStock = $product->stocks->where('variant_id', $variant->id)->first()?->stock ?? 0;
                            @endphp
                            <div class="p-3.5 bg-slate-50/70 border border-slate-200/80 rounded-2xl grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                                <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $variant->id }}">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Nama Varian *</label>
                                    <input type="text" name="variants[{{ $idx }}][name]" value="{{ old("variants.{$idx}.name", $variant->name) }}" required class="cute-input py-1.5 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Modal HPP</label>
                                    <input type="number" name="variants[{{ $idx }}][cogs]" value="{{ old("variants.{$idx}.cogs", $variant->cogs) }}" min="0" class="cute-input py-1.5 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Harga Tambahan (+)</label>
                                    <input type="number" name="variants[{{ $idx }}][additional_price]" value="{{ old("variants.{$idx}.additional_price", $variant->additional_price) }}" min="0" required class="cute-input py-1.5 text-xs">
                                </div>
                                <div class="flex items-center justify-between sm:justify-end gap-2 pb-1">
                                    <span class="text-[10px] font-mono text-slate-400">{{ $variant->sku }}</span>
                                    <span class="cute-pill {{ $vStock > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' }} text-[10px] font-bold">
                                        Stok: {{ $vStock }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Description -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi / Catatan Menu</label>
                <textarea name="description" rows="2" class="cute-input">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Perubahan Sat-Set!</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
