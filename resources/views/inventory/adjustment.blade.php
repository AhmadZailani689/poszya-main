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
                            Penyesuaian Stok & Write-Off Barang
                        </h2>
                        <span class="cute-pill bg-pastel-peach-100 text-pastel-peach-800 text-[10px]">
                            Koreksi Stok <i class="fa-solid fa-sliders ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Catat opname fisik, barang kedaluwarsa, atau barang rusak agar data stok tetap presisi.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('inventory.adjustment.store') }}" method="POST" class="cute-card p-6 sm:p-8 space-y-6">
            @csrf

            <div class="p-4 bg-pastel-peach-50 rounded-2xl border border-pastel-peach-200/80 text-xs text-pastel-peach-900 flex items-start gap-3">
                <div class="w-7 h-7 rounded-full bg-pastel-peach-200 text-pastel-peach-800 flex items-center justify-center text-xs shrink-0 mt-0.5">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div class="text-[11px] leading-relaxed">
                    Setiap aksi koreksi stok atau pemusnahan barang (write-off) otomatis tercatat ke kartu stok dan log audit sistem.
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Produk yang Dikoreksi *</label>
                <select name="product_id" required class="cute-input">
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} (SKU: {{ $p->sku }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Penyesuaian *</label>
                <select name="type" required class="cute-input">
                    <option value="adjustment_add">Tambah Stok Manual (Ditemukan saat Stok Opname)</option>
                    <option value="adjustment_sub">Kurangi Stok Manual (Selisih Kurang Stok)</option>
                    <option value="write_off_expired">Write-Off Barang Kedaluwarsa (Expired)</option>
                    <option value="write_off_damaged">Write-Off Barang Rusak / Pecah (Damaged)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Kuantitas (Qty) *</label>
                <input type="number" name="quantity" min="1" required placeholder="Contoh: 5" class="cute-input text-base font-black">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Penyesuaian / Keterangan *</label>
                <textarea name="reason" rows="3" required placeholder="Jelaskan alasan pemusnahan atau penyesuaian stok ini..." class="cute-input"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('inventory.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-peach-500 hover:bg-pastel-peach-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check"></i>
                    <span>Eksekusi Koreksi Stok Sat-Set!</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
