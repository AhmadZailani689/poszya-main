<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Promosi & Kode Voucher
                    </h2>
                    <span class="cute-pill bg-pastel-coral-100 text-pastel-coral-800 text-[10px]">
                        Diskon Kasir <i class="fa-solid fa-tags ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Kelola diskon bertingkat, kode voucher belanja kasir, dan penawaran waktu tertentu.</p>
            </div>
            @hasanyrole('admin|supervisor')
                <div class="flex items-center gap-2">
                    <a href="{{ route('promotions.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-bold shadow-md shadow-emerald-700/20 transition-all hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="fa-solid fa-plus text-xs"></i>
                        <span>Buat Promo Baru</span>
                    </a>
                </div>
            @endhasanyrole
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] text-white flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div>
                    <h3 class="text-sm font-black text-white">Daftar Promosi & Kode Voucher</h3>
                    <p class="text-[11px] text-emerald-50/90">Promo aktif dan kode diskon yang siap dipakai pelanggan di meja kasir.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/80 uppercase text-[10px] font-bold text-emerald-900 border-b border-emerald-100">
                        <tr>
                            <th class="py-3.5 px-5">Nama Promosi</th>
                            <th class="py-3.5 px-4 font-mono">Kode Voucher</th>
                            <th class="py-3.5 px-4">Tipe Promo</th>
                            <th class="py-3.5 px-4 text-right">Nilai Diskon</th>
                            <th class="py-3.5 px-4 text-right">Min. Belanja</th>
                            <th class="py-3.5 px-4 text-center">Berlaku Cabang</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            @hasanyrole('admin|supervisor')
                                <th class="py-3.5 px-5 text-right">Aksi</th>
                            @endhasanyrole
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($promotions as $promo)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5 font-bold text-slate-900 text-xs">{{ $promo->name }}</td>
                                <td class="py-3.5 px-4">
                                    @if ($promo->code)
                                        <span class="cute-pill bg-pastel-lavender-100 text-pastel-lavender-900 border border-pastel-lavender-200 font-mono text-[11px] font-black tracking-wider">
                                            {{ $promo->code }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-[10px]">Otomatis Kasir</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 uppercase text-[10px] font-bold text-slate-700">
                                    {{ str_replace('_', ' ', $promo->type) }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-black text-pastel-mint-900">
                                    @if (in_array($promo->type, ['discount_percent', 'happy_hour']))
                                        {{ $promo->discount_value }}%
                                        @if ($promo->max_discount)
                                            <span class="text-[10px] text-slate-400 block font-normal">Maks. Rp {{ number_format($promo->max_discount, 0, ',', '.') }}</span>
                                        @endif
                                    @elseif ($promo->type === 'buy_x_get_y')
                                        Beli {{ $promo->buy_qty ?? 1 }} Gratis {{ $promo->free_qty ?? 1 }}
                                    @else
                                        Rp {{ number_format($promo->discount_value, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right text-slate-500 font-medium">
                                    Rp {{ number_format($promo->min_purchase, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="cute-pill bg-slate-100 text-slate-700 text-[10px]">
                                        {{ $promo->outlet?->name ?? 'Semua Cabang' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="cute-pill text-[10px] uppercase font-bold {{ $promo->is_active ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                @hasanyrole('admin|supervisor')
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('promotions.edit', $promo->id) }}" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-pastel-mint-100 text-slate-600 hover:text-pastel-mint-800 flex items-center justify-center transition shadow-xs">
                                                <i class="fa-solid fa-pen text-xs"></i>
                                            </a>
                                            <form action="{{ route('promotions.destroy', $promo->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus promo ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 flex items-center justify-center transition shadow-xs">
                                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endhasanyrole
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()?->hasAnyRole(['admin', 'supervisor']) ? 8 : 7 }}" class="py-10 text-center text-slate-400">
                                    <div class="w-12 h-12 rounded-full bg-pastel-coral-100 text-pastel-coral-700 flex items-center justify-center text-xl mx-auto mb-2">
                                        <i class="fa-solid fa-tags"></i>
                                    </div>
                                    <div class="text-xs font-bold text-slate-600">Belum ada promosi / voucher aktif.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($promotions->hasPages())
                <div class="p-4 border-t border-slate-100 bg-[#FAF8F5]/50">
                    {{ $promotions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
