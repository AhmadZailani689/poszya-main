<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Inventori & Pemantauan Stok FEFO
                    </h2>
                    <span class="cute-pill bg-pastel-lavender-100 text-pastel-lavender-800 text-[10px]">
                        Stok Realtime <i class="fa-solid fa-boxes-stacked ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Pantau kuantitas fisik, peringatan stok minimum, dan masa kedaluwarsa batch rotasi FEFO.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('purchases.index') }}" class="px-4 py-2 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-bold shadow-md shadow-emerald-700/20 transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-truck-ramp-box text-xs"></i>
                    <span>Belanja Kulakan</span>
                </a>
                <a href="{{ route('inventory.adjustment') }}" class="px-4 py-2 bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-full text-xs font-bold shadow-2xs transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-sliders text-xs text-emerald-700"></i>
                    <span>Penyesuaian Stok</span>
                </a>
                <a href="{{ route('inventory.movements') }}" class="px-4 py-2 bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-full text-xs font-bold shadow-2xs transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-clock-rotate-left text-xs text-emerald-700"></i>
                    <span>Kartu Stok</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Expiring Batches Warning (FEFO) -->
        @if ($expiringBatches->isNotEmpty())
            <div class="cute-card p-5 bg-gradient-to-r from-pastel-peach-50 via-white to-pastel-peach-50/50 border-pastel-peach-200">
                <div class="flex items-center space-x-2 text-pastel-peach-900 font-extrabold text-xs mb-3">
                    <div class="w-6 h-6 rounded-full bg-pastel-peach-200 text-pastel-peach-800 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <span>Peringatan FEFO: Batch Mendekati Kedaluwarsa (<= 30 Hari)</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($expiringBatches as $batch)
                        <div class="bg-white p-3.5 rounded-2xl border border-pastel-peach-100 text-xs shadow-xs">
                            <div class="font-extrabold text-slate-900">{{ $batch->product->name }}</div>
                            <div class="text-[10px] text-slate-400 mt-0.5">Batch: <span class="font-mono font-bold text-slate-700">{{ $batch->batch_number }}</span></div>
                            <div class="flex justify-between items-center mt-2 pt-2 border-t border-slate-50">
                                <span class="text-pastel-coral-800 font-bold text-[11px]">Exp: {{ $batch->expired_date?->format('d M Y') }}</span>
                                <span class="cute-pill bg-pastel-peach-100 text-pastel-peach-900 text-[10px]">Sisa: {{ $batch->qty_remaining }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Filter & Search Bar -->
        <div class="rounded-3xl p-4 bg-gradient-to-r from-white via-[#F8FCF9] to-emerald-50/70 border border-emerald-200/80 shadow-[0_10px_28px_-8px_rgba(22,101,52,0.08)] flex flex-col sm:flex-row items-center justify-between gap-3">
            <form action="{{ route('inventory.index') }}" method="GET" class="flex-1 flex flex-col sm:flex-row items-center gap-3 w-full">
                <div class="relative w-full sm:w-80">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-emerald-600/70 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk atau SKU..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-emerald-200/80 rounded-full text-xs focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs">
                </div>

                <label class="flex items-center space-x-2 text-xs font-bold text-emerald-950 cursor-pointer">
                    <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 rounded-full border-emerald-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Hanya Tampilkan Stok Kritis</span>
                    <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-black">{{ $lowStockTotal }}</span>
                </label>

                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-bold shadow-md shadow-emerald-700/20 transition">
                    Cari
                </button>
                @if (request()->hasAny(['search', 'low_stock']))
                    <a href="{{ route('inventory.index') }}" class="px-4 py-2.5 rounded-full bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">Reset</a>
                @endif
            </form>
        </div>

        <!-- Stock Table Card -->
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] text-white flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-white">Daftar Stok & Pengawasan FEFO</h3>
                        <p class="text-[11px] text-emerald-50/90">Pantau kuantitas fisik dan stok menipis per cabang secara real-time.</p>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/80 uppercase text-[10px] font-bold text-emerald-900 border-b border-emerald-100">
                        <tr>
                            <th class="py-3.5 px-5">Produk</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4 font-mono">SKU</th>
                            <th class="py-3.5 px-4 text-center">Batas Min</th>
                            <th class="py-3.5 px-4 text-center">Stok Saat Ini</th>
                            <th class="py-3.5 px-4 text-center">Kondisi</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($stocks as $stock)
                            @php
                                $isLow = $stock->stock <= $stock->min_stock;
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5 font-bold text-slate-900">
                                    {{ $stock->product->name }}
                                    @if ($stock->variant)
                                        <span class="cute-pill bg-pastel-lavender-50 text-pastel-lavender-700 text-[9px] ml-1">({{ $stock->variant->name }})</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">{{ $stock->product->category->name }}</td>
                                <td class="py-3.5 px-4 font-mono text-slate-400 font-bold">{{ $stock->variant ? $stock->variant->sku : $stock->product->sku }}</td>
                                <td class="py-3.5 px-4 text-center text-slate-500">{{ $stock->min_stock }}</td>
                                <td class="py-3.5 px-4 text-center font-black text-sm {{ $isLow ? 'text-pastel-coral-800' : 'text-slate-900' }}">
                                    {{ $stock->stock }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if ($stock->stock <= 0)
                                        <span class="cute-pill bg-pastel-coral-100 text-pastel-coral-800 text-[10px]">Habis</span>
                                    @elseif ($isLow)
                                        <span class="cute-pill bg-pastel-peach-100 text-pastel-peach-800 text-[10px]">Menipis</span>
                                    @else
                                        <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 text-[10px]">Aman</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1">
                                    <a href="{{ route('purchases.create', ['product_id' => $stock->product_id, 'variant_id' => $stock->variant_id]) }}" class="cute-pill bg-pastel-sky-100 hover:bg-pastel-sky-200 text-pastel-sky-800 text-[10px] font-bold transition">
                                        + Restok PO
                                    </a>
                                    <a href="{{ route('inventory.movements', ['product_id' => $stock->product_id]) }}" class="cute-pill bg-slate-100 hover:bg-pastel-mint-100 text-slate-700 hover:text-pastel-mint-900 text-[10px] font-bold transition">
                                        Kartu Stok &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-pastel-lavender-100 text-pastel-lavender-700 flex items-center justify-center text-xl mx-auto mb-2">
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Belum ada data stok inventori.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($stocks->hasPages())
                <div class="p-4 border-t border-slate-100 bg-[#FAF8F5]/50">
                    {{ $stocks->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
