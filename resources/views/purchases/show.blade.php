<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('purchases.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Detail PO: {{ $purchase->po_number }}
                        </h2>
                        <span class="cute-pill bg-pastel-sky-100 text-pastel-sky-800 text-[10px]">
                            Dokumen PO <i class="fa-solid fa-file-invoice ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Supplier: <strong class="text-slate-700">{{ $purchase->supplier->name }}</strong> | Tanggal Pesan: {{ $purchase->ordered_at?->format('d/m/Y H:i') ?? '-' }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Status Card -->
        <div class="cute-card p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-3xl {{ $purchase->status === 'received' ? 'bg-pastel-mint-100 text-pastel-mint-700' : 'bg-pastel-peach-100 text-pastel-peach-700' }} flex items-center justify-center text-xl shadow-xs shrink-0">
                    <i class="fa-solid {{ $purchase->status === 'received' ? 'fa-circle-check' : 'fa-clock' }}"></i>
                </div>
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Status Dokumen</span>
                    <h3 class="font-black text-slate-900 text-base mt-0.5">
                        {{ $purchase->status === 'received' ? 'Barang Sudah Tiba & Stok Bertambah' : 'Menunggu Pengiriman Supplier' }}
                    </h3>
                </div>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Total Nilai Tagihan PO</span>
                <span class="text-xl font-black text-slate-900">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Inbound Verification Form -->
        @if ($purchase->status !== 'received')
            <form action="{{ route('purchases.receive', $purchase->id) }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
                @csrf
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-boxes-packing"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Bongkar & Terima Muatan Barang (Goods Receipt)</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Cek jumlah fisik dan kedaluwarsa untuk rotasi FEFO. Nomor batch otomatis terisi dan tetap bisa diubah manual.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-3.5">
                    @foreach ($purchase->items as $idx => $item)
                        @php
                            $currentStock = $item->variant_id
                                ? (int) ($item->product->stocks->where('variant_id', $item->variant_id)->first()?->stock ?? 0)
                                : (int) ($item->product->stocks->whereNull('variant_id')->first()?->stock ?? 0);
                            $itemSku = $item->variant?->sku ?? $item->product->sku;
                        @endphp
                        <div class="p-4 bg-slate-50/70 border border-slate-200/80 rounded-2xl space-y-3">
                            <input type="hidden" name="items[{{ $idx }}][item_id]" value="{{ $item->id }}">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center text-xs gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-black text-slate-900 text-sm">
                                        {{ $item->product->name }}{{ $item->variant ? ' — '.$item->variant->name : '' }}
                                    </span>
                                    <span class="cute-pill bg-slate-200/70 text-slate-700 font-mono text-[10px]">{{ $itemSku }}</span>
                                    <span class="cute-pill bg-pastel-sky-100 text-pastel-sky-800 text-[10px] font-bold">
                                        Stok Outlet: {{ $currentStock }} {{ $item->product->unit ?? 'pcs' }}
                                    </span>
                                </div>
                                <span class="font-medium text-slate-600">
                                    Dipesan: <strong class="text-slate-900 font-black">{{ $item->qty_ordered }} {{ $item->product->unit ?? 'pcs' }}</strong> | Harga Beli: <strong>Rp {{ number_format($item->unit_cost, 0, ',', '.') }}</strong>
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Jumlah Fisik Diterima *</label>
                                    <input type="number" name="items[{{ $idx }}][qty_received]" value="{{ $item->qty_ordered }}" min="1" required class="cute-input py-1.5 font-bold text-xs">
                                </div>
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[10px] font-bold text-slate-600">Nomor Batch (Auto / Manual)</label>
                                        <span class="px-1.5 py-0.5 rounded bg-pastel-mint-100 text-pastel-mint-800 text-[9px] font-bold">Auto · Bisa Edit</span>
                                    </div>
                                    <input
                                        type="text"
                                        name="items[{{ $idx }}][batch_number]"
                                        value="{{ old("items.{$idx}.batch_number", $autoBatchNumbers[$item->id] ?? '') }}"
                                        placeholder="Kosongkan untuk kode otomatis"
                                        class="cute-input py-1.5 font-mono text-xs"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-600 mb-1">Tanggal Kedaluwarsa</label>
                                    <input type="date" name="items[{{ $idx }}][expired_date]" class="cute-input py-1.5 text-xs">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('purchases.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                        Kembali
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                        <i class="fa-solid fa-boxes-packing"></i>
                        <span>Verifikasi Penerimaan & Masukkan ke Stok Sat-Set!</span>
                    </button>
                </div>
            </form>
        @else
            <!-- Received Items View -->
            <div class="cute-card overflow-hidden">
                <div class="p-4 bg-slate-50/70 border-b border-slate-100 text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-check text-pastel-mint-600"></i>
                    <span>Daftar Barang yang Sudah Masuk Gudang</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/70 uppercase text-[10px] font-bold text-slate-400 border-b border-slate-100">
                            <tr>
                                <th class="py-3.5 px-5">Produk / Varian</th>
                                <th class="py-3.5 px-4 font-mono">Batch</th>
                                <th class="py-3.5 px-4">Kedaluwarsa</th>
                                <th class="py-3.5 px-4 text-center">Qty Dipesan</th>
                                <th class="py-3.5 px-4 text-center">Qty Diterima</th>
                                <th class="py-3.5 px-4 text-center">Stok Outlet Kini</th>
                                <th class="py-3.5 px-4 text-right">Harga Beli</th>
                                <th class="py-3.5 px-4 text-right">Subtotal</th>
                                <th class="py-3.5 px-5 text-right">Relasi Menu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach ($purchase->items as $item)
                                @php
                                    $currentStock = $item->variant_id
                                        ? (int) ($item->product->stocks->where('variant_id', $item->variant_id)->first()?->stock ?? 0)
                                        : (int) ($item->product->stocks->whereNull('variant_id')->first()?->stock ?? 0);
                                @endphp
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-3.5 px-5">
                                        <div class="font-bold text-slate-900">
                                            {{ $item->product->name }}{{ $item->variant ? ' — '.$item->variant->name : '' }}
                                        </div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $item->variant?->sku ?? $item->product->sku }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 font-mono font-bold text-pastel-mint-900">{{ $item->batch_number ?? '-' }}</td>
                                    <td class="py-3.5 px-4 text-slate-500 font-medium">{{ $item->expired_date?->format('d/m/Y') ?? 'Tidak ada' }}</td>
                                    <td class="py-3.5 px-4 text-center">{{ $item->qty_ordered }} {{ $item->product->unit ?? 'pcs' }}</td>
                                    <td class="py-3.5 px-4 text-center font-black text-pastel-mint-800">{{ $item->qty_received }} {{ $item->product->unit ?? 'pcs' }}</td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 text-[10px] font-bold">
                                            {{ $currentStock }} {{ $item->product->unit ?? 'pcs' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">Rp {{ number_format($item->unit_cost, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-4 text-right font-black text-slate-900">Rp {{ number_format($item->total_cost, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-1">
                                        <a href="{{ route('inventory.movements', ['product_id' => $item->product_id]) }}" class="cute-pill bg-slate-100 hover:bg-pastel-sky-100 text-slate-700 text-[10px] font-bold transition">
                                            Kartu Stok
                                        </a>
                                        @hasanyrole('admin|supervisor')
                                            <a href="{{ route('products.edit', $item->product_id) }}" class="cute-pill bg-slate-100 hover:bg-pastel-mint-100 text-slate-700 text-[10px] font-bold transition">
                                                Katalog
                                            </a>
                                        @endhasanyrole
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
