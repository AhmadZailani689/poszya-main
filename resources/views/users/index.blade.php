<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                        Manajemen Karyawan & Otorisasi Peran
                    </h2>
                    <span class="cute-pill bg-pastel-lavender-100 text-pastel-lavender-800 text-[10px]">
                        Staff Toko <i class="fa-solid fa-users ml-1"></i>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">Kelola hak akses peran Admin, Supervisor, Kasir, dan Gudang, penetapan cabang, serta 6-digit PIN otorisasi.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('users.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white rounded-full text-xs font-bold shadow-md shadow-emerald-700/20 transition-all hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-user-plus text-xs"></i>
                    <span>Tambah Karyawan Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="cute-card overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] text-white flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h3 class="text-sm font-black text-white">Daftar Akun Tim & Pengelola</h3>
                    <p class="text-[11px] text-emerald-50/90">Atur akses peran dan penempatan cabang seluruh tim.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-emerald-50/80 uppercase text-[10px] font-bold text-emerald-900 border-b border-emerald-100">
                        <tr>
                            <th class="py-3.5 px-5">Nama Karyawan</th>
                            <th class="py-3.5 px-4">Email / Akun</th>
                            <th class="py-3.5 px-4">Peran</th>
                            <th class="py-3.5 px-4">Penempatan Cabang</th>
                            <th class="py-3.5 px-4 text-center">PIN Otorisasi</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse ($users as $u)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-pastel-peach-200 text-slate-800 flex items-center justify-center font-bold text-xs shadow-xs">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-slate-900 text-xs">{{ $u->name }}</div>
                                            <div class="text-[10px] text-slate-400">{{ $u->phone ?? 'Tanpa no. telepon' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-slate-500">{{ $u->email }}</td>
                                <td class="py-3.5 px-4">
                                    @php
                                        $roleName = $u->role ?? 'staff';
                                        $roleColor = match($roleName) {
                                            'admin' => 'bg-pastel-coral-100 text-pastel-coral-800 border-pastel-coral-200',
                                            'supervisor' => 'bg-pastel-lavender-100 text-pastel-lavender-800 border-pastel-lavender-200',
                                            'cashier' => 'bg-pastel-mint-100 text-pastel-mint-800 border-pastel-mint-200',
                                            default => 'bg-pastel-sky-100 text-pastel-sky-800 border-pastel-sky-200',
                                        };
                                    @endphp
                                    <span class="cute-pill {{ $roleColor }} border text-[9px] uppercase font-bold">
                                        {{ $roleName }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-700">{{ $u->outlet?->name ?? 'Semua Cabang' }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if ($u->pin_code)
                                        <span class="cute-pill bg-pastel-mint-50 text-pastel-mint-800 border border-pastel-mint-200 text-[10px] font-bold flex items-center justify-center gap-1">
                                            <i class="fa-solid fa-key text-[10px]"></i>
                                            <span>Terpasang</span>
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-[10px]">Belum diatur</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="cute-pill text-[10px] uppercase font-bold {{ $u->is_active ? 'bg-pastel-mint-100 text-pastel-mint-800' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <a href="{{ route('users.edit', $u->id) }}" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-pastel-mint-100 text-slate-600 hover:text-pastel-mint-800 inline-flex items-center justify-center transition shadow-xs">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400">Belum ada karyawan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="p-4 border-t border-slate-100 bg-[#FAF8F5]/50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
