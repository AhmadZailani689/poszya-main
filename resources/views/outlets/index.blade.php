<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Manajemen Cabang Toko
                    </h2>
                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 text-[10px]">
                        Cabang Toko <i class="fa-solid fa-store ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Pengaturan profil cabang, pajak PPN/PB1, biaya layanan, dan printer thermal 58mm atau 80mm.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('outlets.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-bold shadow-md shadow-emerald-700/20 transition-all hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-store text-xs"></i>
                    <span>Tambah Cabang Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($outlets as $outlet)
                <div class="cute-card p-6 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-3">
                                <div class="w-12 h-12 rounded-3xl bg-pastel-sky-100 text-pastel-sky-700 flex items-center justify-center text-xl shadow-xs shrink-0">
                                    <i class="fa-solid fa-store"></i>
                                </div>
                                <div>
                                    <span class="cute-pill bg-pastel-sky-50 text-pastel-sky-800 border border-pastel-sky-200 font-mono text-[10px] font-bold uppercase">
                                        {{ $outlet->code }}
                                    </span>
                                    <h3 class="font-black text-slate-900 text-lg mt-1">{{ $outlet->name }}</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $outlet->address ?? 'Alamat belum diatur' }}</p>
                                </div>
                            </div>
                            <span class="cute-pill uppercase text-[10px] font-bold {{ $outlet->is_active ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $outlet->is_active ? 'Aktif' : 'Tutup' }}
                            </span>
                        </div>

                        <!-- Configuration Specs Grid -->
                        <div class="grid grid-cols-2 gap-3 mt-5 pt-3.5 border-t border-slate-100 text-xs">
                            <div>
                                <span class="text-slate-400 text-[10px] uppercase font-bold block mb-1">Pajak & Layanan</span>
                                <span class="font-extrabold text-slate-800">PPN {{ $outlet->tax_percentage }}% ({{ $outlet->is_tax_inclusive ? 'Inclusive' : 'Exclusive' }})</span>
                                <span class="text-slate-400 block text-[11px] mt-0.5">Layanan: {{ $outlet->service_charge_percentage }}%</span>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[10px] uppercase font-bold block mb-1">Perangkat Struk</span>
                                <span class="font-extrabold text-slate-800 flex items-center gap-1.5">
                                    <i class="fa-solid fa-print text-slate-400"></i>
                                    {{ $outlet->printer_type === 'thermal_58mm' ? 'Thermal 58mm' : 'Thermal 80mm' }}
                                </span>
                                <span class="text-slate-400 block text-[11px] font-mono mt-0.5">Prefix: {{ $outlet->invoice_prefix }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between">
                        <div class="text-[11px] text-slate-400 font-medium">
                            <strong class="text-slate-700">{{ $outlet->users_count }}</strong> Karyawan | <strong class="text-slate-700">{{ $outlet->orders_count }}</strong> Transaksi
                        </div>
                        <a href="{{ route('outlets.edit', $outlet->id) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-full text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-gear text-xs"></i>
                            <span>Pengaturan</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
