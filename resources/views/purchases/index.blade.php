<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Pembelian & Penerimaan Barang
                    </h2>
                    <span class="cute-pill bg-pastel-sky-100 text-pastel-sky-800 text-[10px]">
                        Supplier & HPP <i class="fa-solid fa-truck-ramp-box ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Kelola Purchase Order dari supplier, verifikasi barang masuk, dan alokasi batch FEFO.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if ($lowStockCount > 0)
                    <a href="{{ route('inventory.index', ['low_stock' => 1]) }}" class="px-4 py-2.5 bg-pastel-peach-100 hover:bg-pastel-peach-200 text-pastel-peach-900 rounded-full text-xs font-bold shadow-xs transition flex items-center gap-1.5">
                        <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                        <span>{{ $lowStockCount }} Stok Kritis</span>
                    </a>
                @endif
                <a href="{{ route('inventory.index') }}" class="px-4 py-2.5 bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-full text-xs font-bold shadow-2xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-boxes-stacked text-emerald-700 text-xs"></i>
                    <span>Stok FEFO</span>
                </a>
                <a href="{{ route('products.index') }}" class="px-4 py-2.5 bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-full text-xs font-bold shadow-2xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-utensils text-emerald-700 text-xs"></i>
                    <span>Katalog</span>
                </a>
                <a href="{{ route('purchases.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-bold shadow-md shadow-emerald-700/20 transition-all hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Buat PO Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] text-white flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-white">Daftar Purchase Order Kulakan</h3>
                        <p class="text-[11px] text-emerald-50/90">Pantau status pesanan ke rekanan supplier dan verifikasi barang masuk gudang.</p>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/80 uppercase text-[10px] font-bold text-emerald-900 border-b border-emerald-100">
                        <tr>
                            <th class="py-3.5 px-5">No. PO</th>
                            <th class="py-3.5 px-4">Tanggal Order</th>
                            <th class="py-3.5 px-4">Supplier</th>
                            <th class="py-3.5 px-4">Barang Dipesan</th>
                            <th class="py-3.5 px-4">Dibuat Oleh</th>
                            <th class="py-3.5 px-4 text-right">Nilai Total</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($orders as $po)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5 font-mono font-bold text-pastel-mint-900">{{ $po->po_number }}</td>
                                <td class="py-3.5 px-4 text-slate-500">{{ $po->ordered_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-800">{{ $po->supplier->name }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="space-y-0.5 text-[11px]">
                                        @foreach ($po->items as $poItem)
                                            <div>
                                                <span class="font-bold text-slate-800">{{ $poItem->qty_ordered }} {{ $poItem->product?->unit ?? 'pcs' }}</span>
                                                <span class="text-slate-600">{{ $poItem->product?->name ?? 'Produk' }}</span>
                                                @if ($poItem->variant)
                                                    <span class="text-slate-400">({{ $poItem->variant->name }})</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">{{ $po->user->name }}</td>
                                <td class="py-3.5 px-4 text-right font-black text-slate-900">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="cute-pill text-[10px] font-bold uppercase {{ $po->status === 'received' ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-pastel-peach-100 text-pastel-peach-800' }}">
                                        {{ $po->status === 'received' ? 'Diterima' : 'Dipesan' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <a href="{{ route('purchases.show', $po->id) }}" class="cute-pill bg-slate-100 hover:bg-pastel-mint-100 text-slate-700 hover:text-pastel-mint-900 text-[10px] font-bold transition">
                                        Detail & Terima &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-pastel-sky-100 text-pastel-sky-700 flex items-center justify-center text-xl mx-auto mb-2">
                                        <i class="fa-solid fa-truck-ramp-box"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Belum ada Purchase Order.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-4 border-t border-slate-100 bg-[#FAF8F5]/50">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
