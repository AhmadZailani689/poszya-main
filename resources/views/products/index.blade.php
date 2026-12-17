<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-bold text-xl text-slate-900 tracking-tight">
                        Katalog Produk & Menu
                    </h2>
                    <span class="cute-pill bg-emerald-50 text-[#166534] border border-emerald-200 text-[10px] font-bold">
                        Katalog
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    @hasanyrole('admin|supervisor')
                        Kelola daftar produk, varian, modal HPP, harga jual, supplier utama, dan cetak label barcode.
                    @else
                        Daftar produk, varian, harga jual, dan ketersediaan stok outlet aktif.
                    @endhasanyrole
                </p>
            </div>
            <div class="flex items-center gap-2">
                @role('cashier')
                    <a href="{{ route('pos.terminal') }}" class="px-4 py-2 bg-white hover:bg-emerald-50 text-[#166534] border border-emerald-200 rounded-lg text-xs font-semibold transition flex items-center gap-2">
                        <i class="fa-solid fa-cash-register text-[#15803D] text-xs"></i>
                        <span>Buka Terminal Kasir</span>
                    </a>
                @endrole
                @hasanyrole('admin|supervisor')
                    <a href="{{ route('products.create') }}" class="px-4 py-2 bg-gradient-to-r from-[#166534] to-[#15803D] hover:brightness-105 text-white rounded-lg text-xs font-semibold shadow-xs transition flex items-center gap-2">
                        <i class="fa-solid fa-plus text-xs"></i>
                        <span>+ Tambah Menu Baru</span>
                    </a>
                @endhasanyrole
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

        <!-- Search & Filter Bar -->
        <div class="cute-card p-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <form action="{{ route('products.index') }}" method="GET" class="flex-1 flex flex-col sm:flex-row items-center gap-3 w-full">
                <div class="relative w-full sm:w-80">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-600/70 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk, SKU, atau barcode..." class="w-full pl-9 pr-4 py-2 bg-white border border-slate-300 rounded-lg text-xs font-medium focus:ring-2 focus:ring-[#15803D]/15 focus:border-[#15803D]">
                </div>

                <select name="category_id" class="w-full sm:w-56 py-2 px-3.5 bg-white border border-slate-300 rounded-lg text-xs font-semibold focus:ring-2 focus:ring-[#15803D]/15 focus:border-[#15803D]">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-[#166534] to-[#15803D] hover:brightness-105 text-white rounded-lg text-xs font-semibold transition">
                    Filter Menu
                </button>
                @if (request()->hasAny(['search', 'category_id']))
                    <a href="{{ route('products.index') }}" class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-semibold transition">Reset</a>
                @endif
            </form>
        </div>

        <!-- Products Table Card -->
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-3.5 bg-gradient-to-r from-emerald-50/80 via-white to-emerald-50/30 border-b border-emerald-200/75 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Produk & Varian</h3>
                    <p class="text-[11px] text-slate-500">Tersinkronisasi otomatis dengan stok outlet, HPP, supplier, dan kasir.</p>
                </div>
                <span class="cute-pill bg-emerald-50 text-[#166534] border border-emerald-200 text-[11px] font-semibold shrink-0 whitespace-nowrap">
                    {{ $products->total() }} Produk Terdaftar
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/60 uppercase text-[10px] font-bold text-[#166534] border-b border-emerald-200/80">
                        <tr>
                            <th class="py-3 px-5">Produk</th>
                            <th class="py-3 px-4">Kategori & Supplier</th>
                            <th class="py-3 px-4">SKU & Barcode</th>
                            <th class="py-3 px-4 text-right whitespace-nowrap">Modal HPP</th>
                            <th class="py-3 px-4 text-right whitespace-nowrap">Harga Jual</th>
                            <th class="py-3 px-4 text-center whitespace-nowrap">Stok Outlet</th>
                            <th class="py-3 px-4 text-center whitespace-nowrap">Status</th>
                            @hasanyrole('admin|supervisor')
                                <th class="py-3 px-5 text-right whitespace-nowrap">Aksi</th>
                            @endhasanyrole
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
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
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3">
                                            @if ($p->image)
                                                <img src="{{ asset($p->image) }}" alt="{{ $row->name }}" class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200/80 flex items-center justify-center text-sm text-slate-500 shrink-0">
                                                    <i class="fa-solid fa-box"></i>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="font-semibold text-slate-900 text-xs">{{ $row->name }}</div>
                                                @if ($row->variant_label)
                                                    <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] mt-0.5 font-medium whitespace-nowrap">
                                                        Varian: {{ $row->variant_label }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="text-slate-800 font-semibold">{{ $p->category?->name ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $p->brand ?? '-' }}</div>
                                        @if ($p->supplier)
                                            <div class="text-[11px] text-[#154326] font-medium mt-0.5 truncate max-w-[180px]" title="{{ $p->supplier->name }}">
                                                <i class="fa-solid fa-truck-field text-[9px] mr-1"></i>{{ $p->supplier->name }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-mono text-[11px] font-semibold text-slate-700">{{ $row->sku }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $row->barcode ?? '-' }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-medium text-slate-500 whitespace-nowrap tabular-nums">
                                        Rp {{ number_format($row->cogs, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-bold text-slate-900 whitespace-nowrap tabular-nums">
                                        Rp {{ number_format($row->selling_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        <span class="cute-pill {{ $row->stock > 5 ? 'bg-emerald-50 text-[#154326] border-emerald-200' : ($row->stock > 0 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-rose-50 text-rose-800 border-rose-200') }} border text-[11px] font-semibold whitespace-nowrap tabular-nums">
                                            • {{ $row->stock }} {{ $p->unit ?? 'pcs' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if ($p->is_active)
                                            <span class="cute-pill bg-emerald-50 text-[#154326] border border-emerald-200 text-[10px] font-semibold whitespace-nowrap">Aktif</span>
                                        @else
                                            <span class="cute-pill bg-slate-100 text-slate-500 text-[10px] font-semibold whitespace-nowrap">Non-aktif</span>
                                        @endif
                                    </td>
                                    @hasanyrole('admin|supervisor')
                                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <a href="{{ route('purchases.create', ['product_id' => $p->id, 'variant_id' => $row->variant?->id]) }}" title="Buat PO Restok" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 flex items-center justify-center transition">
                                                    <i class="fa-solid fa-truck-ramp-box text-xs"></i>
                                                </a>
                                                <a href="{{ route('inventory.movements', ['product_id' => $p->id]) }}" title="Kartu Stok" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 flex items-center justify-center transition">
                                                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                                                </a>
                                                <a href="{{ route('products.barcode', $p->id) }}" target="_blank" title="Cetak Barcode Label" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 flex items-center justify-center transition">
                                                    <i class="fa-solid fa-barcode text-xs"></i>
                                                </a>
                                                <a href="{{ route('products.edit', $p->id) }}" title="Edit Menu" class="w-8 h-8 rounded-lg bg-[#154326] hover:bg-[#10351D] text-white flex items-center justify-center transition">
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
                                    <div class="text-xs font-semibold text-slate-700">Belum ada produk terdaftar</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        @hasanyrole('admin|supervisor')
                                            Klik Tambah Menu Baru untuk mulai mengisi katalog produk.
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
                <div class="p-4 border-t border-slate-200 bg-slate-50/70">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
