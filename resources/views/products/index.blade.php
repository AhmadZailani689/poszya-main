<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Katalog Menu & Produk Jualan
                    </h2>
                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 text-[10px] font-black">
                        <i class="fa-solid fa-utensils text-[9px] mr-1 text-pastel-mint-700"></i> Katalog
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">
                    @hasanyrole('admin|supervisor')
                        Kelola seluruh produk, varian rasa/ukuran, modal HPP produk, dan cetak label barcode siap tempel.
                    @else
                        Lihat daftar menu, varian, harga jual, dan ketersediaan stok outlet aktif.
                    @endhasanyrole
                </p>
            </div>
            <div class="flex items-center gap-2">
                @role('cashier')
                    <a href="{{ route('pos.terminal') }}" class="px-4 py-2.5 bg-white hover:bg-emerald-50 text-emerald-900 border border-emerald-200 rounded-full text-xs font-black shadow-xs transition flex items-center gap-2 active:scale-95">
                        <i class="fa-solid fa-cash-register text-emerald-700 text-xs"></i>
                        <span>Buka Meja Kasir</span>
                    </a>
                @endrole
                @hasanyrole('admin|supervisor')
                    <a href="{{ route('products.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-black shadow-md shadow-emerald-700/20 transition-all hover:-translate-y-0.5 active:scale-95 flex items-center gap-2">
                        <i class="fa-solid fa-plus text-xs"></i>
                        <span>+ Tambah Menu Baru</span>
                    </a>
                @endhasanyrole
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

        <!-- Search & Filter Bar -->
        <div class="rounded-3xl p-4 bg-gradient-to-r from-white via-[#F8FCF9] to-emerald-50/70 border border-emerald-200/80 shadow-[0_10px_28px_-8px_rgba(22,101,52,0.08)] flex flex-col sm:flex-row items-center justify-between gap-3">
            <form action="{{ route('products.index') }}" method="GET" class="flex-1 flex flex-col sm:flex-row items-center gap-3 w-full">
                <div class="relative w-full sm:w-80">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-600/70 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu, SKU, barcode..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-emerald-200/80 rounded-full text-xs font-medium focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs">
                </div>

                <select name="category_id" class="w-full sm:w-56 py-2.5 px-4 bg-white border border-emerald-200/80 rounded-full text-xs font-bold focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs">
                    <option value="">Semua Kategori Menu</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-black shadow-md shadow-emerald-700/20 transition active:scale-95">
                    Filter Menu
                </button>
                @if (request()->hasAny(['search', 'category_id']))
                    <a href="{{ route('products.index') }}" class="px-4 py-2.5 rounded-full bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold transition">Reset</a>
                @endif
            </form>
        </div>

        <!-- Products Table Card -->
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-white">Daftar Menu & Varian Produk</h3>
                        <p class="text-[11px] text-emerald-50/90">Terhubung otomatis dengan stok outlet, modal HPP, supplier, dan meja kasir.</p>
                    </div>
                </div>
                <span class="cute-pill bg-white/15 backdrop-blur-xs text-white border border-white/25 text-[10px] font-bold shrink-0">
                    {{ $products->total() }} Produk Terdaftar
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/80 uppercase text-[10px] font-bold text-emerald-900 border-b border-emerald-100">
                        <tr>
                            <th class="py-3.5 px-5">Info Menu</th>
                            <th class="py-3.5 px-4">Kategori / Brand</th>
                            <th class="py-3.5 px-4">SKU & Barcode</th>
                            <th class="py-3.5 px-4 text-right">Modal HPP</th>
                            <th class="py-3.5 px-4 text-right">Harga Jual</th>
                            <th class="py-3.5 px-4 text-center">Stok Outlet</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            @hasanyrole('admin|supervisor')
                                <th class="py-3.5 px-5 text-right">Aksi</th>
                            @endhasanyrole
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-100/70 font-medium">
                        @forelse ($products as $p)
                            @php
                                $displayRows = ($p->has_variant && $p->variants->isNotEmpty())
                                    ? $p->variants->map(function ($v) use ($p) {
                                        return (object) [
                                            'product' => $p,
                                            'variant' => $v,
                                            'name' => $p->name.' — '.$v->name,
                                            'variant_label' => $v->name,
                                            'sku' => $v->sku,
                                            'barcode' => $v->barcode ?? $p->barcode,
                                            'cogs' => (float) ($v->cogs > 0 ? $v->cogs : $p->cogs),
                                            'selling_price' => (float) ($p->selling_price + $v->additional_price),
                                            'stock' => (int) ($p->stocks->where('variant_id', $v->id)->first()?->stock ?? 0),
                                        ];
                                    })
                                    : collect([(object) [
                                        'product' => $p,
                                        'variant' => null,
                                        'name' => $p->name,
                                        'variant_label' => null,
                                        'sku' => $p->sku,
                                        'barcode' => $p->barcode,
                                        'cogs' => (float) $p->cogs,
                                        'selling_price' => (float) $p->selling_price,
                                        'stock' => (int) ($p->stocks->whereNull('variant_id')->first()?->stock ?? 0),
                                    ]]);
                            @endphp
                            @foreach ($displayRows as $row)
                                <tr class="hover:bg-emerald-50/40 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3">
                                            @if ($p->image)
                                                <img src="{{ asset($p->image) }}" alt="{{ $row->name }}" class="w-10 h-10 rounded-2xl object-cover border border-emerald-100 shrink-0 shadow-xs">
                                            @else
                                                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100/90 border border-emerald-200/70 flex items-center justify-center text-sm text-emerald-700 shrink-0 shadow-xs">
                                                    <i class="fa-solid fa-utensils"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-extrabold text-emerald-950 text-xs">{{ $row->name }}</div>
                                                @if ($row->variant_label)
                                                    <span class="cute-pill bg-emerald-50 text-emerald-800 border border-emerald-200 text-[9px] mt-0.5 font-bold">
                                                        Varian: {{ $row->variant_label }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="text-slate-800 font-bold">{{ $p->category?->name ?? '-' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $p->brand ?? 'No Brand' }}</div>
                                        @if ($p->supplier)
                                            <div class="text-[10px] text-emerald-700 font-semibold mt-0.5 truncate max-w-[160px]" title="{{ $p->supplier->name }}">
                                                <i class="fa-solid fa-truck-field text-[9px] mr-0.5"></i>{{ $p->supplier->name }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-mono text-[11px] font-bold text-slate-700">{{ $row->sku }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $row->barcode ?? '-' }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-medium text-slate-500">
                                        Rp {{ number_format($row->cogs, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-black text-emerald-950">
                                        Rp {{ number_format($row->selling_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="cute-pill {{ $row->stock > 5 ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($row->stock > 0 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-rose-50 text-rose-800 border-rose-200') }} border text-[10px] font-bold">
                                            • {{ $row->stock }} {{ $p->unit ?? 'pcs' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @if ($p->is_active)
                                            <span class="cute-pill bg-gradient-to-r from-emerald-100 to-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">Aktif Jualan</span>
                                        @else
                                            <span class="cute-pill bg-slate-100 text-slate-500 text-[10px] font-bold">Non-aktif</span>
                                        @endif
                                    </td>
                                    @hasanyrole('admin|supervisor')
                                        <td class="py-3.5 px-5 text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a href="{{ route('purchases.create', ['product_id' => $p->id, 'variant_id' => $row->variant?->id]) }}" title="Order Restok PO" class="w-8 h-8 rounded-full bg-emerald-50/80 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200/70 flex items-center justify-center transition shadow-2xs active:scale-90">
                                                    <i class="fa-solid fa-truck-ramp-box text-xs"></i>
                                                </a>
                                                <a href="{{ route('inventory.movements', ['product_id' => $p->id]) }}" title="Kartu Stok" class="w-8 h-8 rounded-full bg-emerald-50/80 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200/70 flex items-center justify-center transition shadow-2xs active:scale-90">
                                                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                                                </a>
                                                <a href="{{ route('products.barcode', $p->id) }}" target="_blank" title="Cetak Barcode Label" class="w-8 h-8 rounded-full bg-emerald-50/80 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200/70 flex items-center justify-center transition shadow-2xs active:scale-90">
                                                    <i class="fa-solid fa-barcode text-xs"></i>
                                                </a>
                                                <a href="{{ route('products.edit', $p->id) }}" title="Edit Menu" class="w-8 h-8 rounded-full bg-gradient-to-br from-[#166534] to-[#22C55E] hover:brightness-110 text-white flex items-center justify-center transition shadow-xs active:scale-90">
                                                    <i class="fa-solid fa-pen text-xs"></i>
                                                </a>
                                            </div>
                                        </td>
                                    @endhasanyrole
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->hasAnyRole(['admin', 'supervisor']) ? 8 : 7 }}" class="text-center py-10 text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mx-auto text-lg mb-2">
                                        <i class="fa-solid fa-utensils"></i>
                                    </div>
                                    <div class="text-xs font-black text-slate-700">Belum ada menu jualan nih</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        @hasanyrole('admin|supervisor')
                                            Yuk klik tombol Tambah Menu Baru buat mulai ngisi katalog.
                                        @else
                                            Belum ada produk yang tersedia di katalog saat ini.
                                        @endhasanyrole
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($products->hasPages())
                <div class="p-4 border-t border-emerald-100 bg-emerald-50/40">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
