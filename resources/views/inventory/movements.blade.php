<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('inventory.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Kartu Stok & Jejak Alur Mutasi Barang
                        </h2>
                        <span class="cute-pill bg-pastel-lavender-100 text-pastel-lavender-800 text-[10px]">
                            Audit Trail <i class="fa-solid fa-clock-rotate-left ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Catatan jejak audit setiap aliran barang masuk PO, jualan kasir, retur, hingga write-off.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

        <!-- Filter Form -->
        <div class="cute-card p-4 flex flex-wrap items-center gap-3">
            <form action="{{ route('inventory.movements') }}" method="GET" class="flex-1 flex flex-wrap items-center gap-3">
                <select name="product_id" class="cute-input w-64 py-2 text-xs">
                    <option value="">Semua Produk</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>

                <select name="type" class="cute-input w-52 py-2 text-xs">
                    <option value="">Semua Tipe Alur</option>
                    <option value="out_sale" {{ request('type') == 'out_sale' ? 'selected' : '' }}>Penjualan Kasir (out_sale)</option>
                    <option value="in_purchase" {{ request('type') == 'in_purchase' ? 'selected' : '' }}>Penerimaan PO (in_purchase)</option>
                    <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian (adjustment)</option>
                    <option value="write_off_expired" {{ request('type') == 'write_off_expired' ? 'selected' : '' }}>Kedaluwarsa (write_off_expired)</option>
                    <option value="write_off_damaged" {{ request('type') == 'write_off_damaged' ? 'selected' : '' }}>Barang Rusak (write_off_damaged)</option>
                    <option value="refund_in" {{ request('type') == 'refund_in' ? 'selected' : '' }}>Pembalian Void/Refund</option>
                </select>

                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-full text-xs font-bold shadow-cute transition">
                    Filter Mutasi
                </button>
                @if (request()->hasAny(['product_id', 'type']))
                    <a href="{{ route('inventory.movements') }}" class="text-xs text-slate-400 hover:text-slate-700 font-semibold ml-2">Reset Filter</a>
                @endif
            </form>
        </div>

        <!-- Movements Table -->
        <div class="cute-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/70 uppercase text-[10px] font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-5">Waktu</th>
                            <th class="py-3.5 px-4">Produk</th>
                            <th class="py-3.5 px-4">Tipe Alur Transaksi</th>
                            <th class="py-3.5 px-4 font-mono">No. Referensi</th>
                            <th class="py-3.5 px-4 text-center">Stok Awal</th>
                            <th class="py-3.5 px-4 text-center">Perubahan</th>
                            <th class="py-3.5 px-4 text-center">Stok Akhir</th>
                            <th class="py-3.5 px-5">User Pelaksana</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($movements as $m)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5 text-slate-400 text-[11px]">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">
                                    {{ $m->product->name }}
                                    @if ($m->variant)
                                        <span class="cute-pill bg-pastel-lavender-50 text-pastel-lavender-800 text-[10px] ml-1">({{ $m->variant->name }})</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="cute-pill text-[10px] font-bold uppercase
                                        @if ($m->type === 'out_sale') bg-pastel-sky-100 text-pastel-sky-800
                                        @elseif ($m->type === 'in_purchase') bg-pastel-mint-100 text-pastel-mint-800
                                        @elseif (str_contains($m->type, 'write_off')) bg-pastel-coral-100 text-pastel-coral-800
                                        @elseif ($m->type === 'refund_in') bg-pastel-lavender-100 text-pastel-lavender-800
                                        @else bg-slate-100 text-slate-700 @endif
                                    ">
                                        {{ str_replace('_', ' ', $m->type) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-slate-700">{{ $m->reference_number ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-center text-slate-500 font-medium">{{ $m->stock_before }}</td>
                                <td class="py-3.5 px-4 text-center font-black {{ $m->quantity > 0 ? 'text-pastel-mint-800' : 'text-pastel-coral-800' }}">
                                    {{ $m->quantity > 0 ? '+' . $m->quantity : $m->quantity }}
                                </td>
                                <td class="py-3.5 px-4 text-center font-black text-slate-900">{{ $m->stock_after }}</td>
                                <td class="py-3.5 px-5 text-slate-600 font-medium">{{ $m->user->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-pastel-lavender-100 text-pastel-lavender-700 flex items-center justify-center text-xl mx-auto mb-2">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Belum ada riwayat mutasi stok barang.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($movements->hasPages())
                <div class="p-4 border-t border-slate-100 bg-[#FAF8F5]/50">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
