<!-- DESKTOP SIDEBAR -->
<aside class="hidden lg:flex w-64 xl:w-72 bg-white/95 backdrop-blur-xl border-r border-[#3B683A]/10 flex-col h-screen sticky top-0 shrink-0 z-30 shadow-cute select-none justify-between p-4">

    <!-- Top Section: Brand & Nav Links -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- Brand Logo & Identity -->
        <div class="flex items-center justify-between px-2 pb-4 border-b border-[#3B683A]/10 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                <div class="w-11 h-11 rounded-full overflow-hidden ring-2 ring-[#3B683A]/20 shadow-sm group-hover:scale-105 transition-transform shrink-0">
                    <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                </div>
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="text-[#1F3A1E] font-black text-base tracking-tight">POSZYA</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-[#3B683A]/10 text-[#2F552E] border border-[#3B683A]/20">ETHAM</span>
                    </div>
                    <span class="text-[10px] font-bold tracking-wide text-slate-400 truncate -mt-0.5">Galeri Etham Nusantara</span>
                </div>
            </a>
        </div>

        <!-- Highlighted Terminal POS Primary Button (Cashier Only) -->
        @role('cashier')
        <div class="pt-3.5 pb-2 shrink-0">
            <a href="{{ route('pos.terminal') }}" class="w-full p-3 rounded-2xl transition-all duration-200 flex items-center justify-between group active:scale-95 {{ request()->routeIs('pos.*') ? 'bg-[#3B683A] text-white shadow-md shadow-[#3B683A]/25' : 'bg-[#3B683A]/10 hover:bg-[#3B683A]/15 text-[#1F3A1E] border border-[#3B683A]/20' }}">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm transition-transform group-hover:scale-105 {{ request()->routeIs('pos.*') ? 'bg-white/20 text-white' : 'bg-white text-[#3B683A] shadow-xs' }}">
                        <i class="fa-solid fa-cash-register"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-xs">Meja Kasir Sat-Set</div>
                        <div class="text-[10px] {{ request()->routeIs('pos.*') ? 'text-emerald-100' : 'text-[#3B683A]' }} font-bold">Gas Layani Order (F9)</div>
                    </div>
                </div>
                <span class="w-2 h-2 rounded-full {{ request()->routeIs('pos.*') ? 'bg-white' : 'bg-[#3B683A]' }} animate-pulse"></span>
            </a>
        </div>
        @endrole

        <!-- Scrollable Navigation Menu -->
        <div class="flex-1 overflow-y-auto pr-1 space-y-4 py-2 no-scrollbar">

            <!-- GROUP 1: PANTAU BISNIS -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-[#3B683A]/70 block mb-1.5">
                    Pantau Bisnis
                </span>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('dashboard') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <span>Cek Cuan & Omzet</span>
                    </a>

                    @hasanyrole('admin|supervisor')
                        <a href="{{ route('reports.monthly') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('reports.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('reports.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                            <span>Laporan & Pembukuan</span>
                        </a>
                    @endhasanyrole
                </div>
            </div>

            <!-- GROUP 2: KATALOG & GUDANG -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-[#3B683A]/70 block mb-1.5">
                    Katalog & Gudang
                </span>
                <div class="space-y-1">
                    <a href="{{ route('products.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('products.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('products.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-utensils"></i>
                        </div>
                        <span>Katalog Menu Jualan</span>
                    </a>

                    <a href="{{ route('inventory.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('inventory.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('inventory.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <span>Stok FEFO & Opname</span>
                    </a>

                    <a href="{{ route('purchases.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('purchases.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('purchases.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-truck-ramp-box"></i>
                        </div>
                        <span>Belanja Kulakan (PO)</span>
                    </a>
                </div>
            </div>

            <!-- GROUP 3: OPERASIONAL KASIR -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-[#3B683A]/70 block mb-1.5">
                    Operasional Kasir
                </span>
                <div class="space-y-1">
                    <a href="{{ route('shifts.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('shifts.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('shifts.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <span>Shift & Rekap Cuan</span>
                    </a>

                    <a href="{{ route('attendance.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('attendance.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('attendance.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                        <span>Absen Selfie Tim</span>
                    </a>

                    <a href="{{ route('promotions.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('promotions.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('promotions.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <span>Voucher & Diskonan</span>
                    </a>
                </div>
            </div>

            <!-- GROUP 4: PENGATURAN TOKO -->
            @hasanyrole('admin|supervisor')
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-widest text-[#3B683A]/70 block mb-1.5">
                    Pengaturan Toko
                </span>
                <div class="space-y-1">
                    @hasanyrole('admin|supervisor')
                    <a href="{{ route('outlets.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('outlets.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('outlets.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <span>Daftar Cabang Toko</span>
                    </a>
                    @endhasanyrole

                    @hasanyrole('admin|supervisor')
                    <a href="{{ route('users.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('users.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('users.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <span>Kelola Akun Tim</span>
                    </a>
                    @endhasanyrole

                    @hasanyrole('admin|supervisor')
                    <a href="{{ route('audit-logs.index') }}" class="group w-full flex items-center gap-3 px-3 py-2 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('audit-logs.*') ? 'bg-[#3B683A] text-white font-bold shadow-sm shadow-[#3B683A]/20' : 'text-slate-600 hover:text-[#1F3A1E] hover:bg-[#3B683A]/5 font-semibold' }}">
                        <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs transition-colors {{ request()->routeIs('audit-logs.*') ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500 group-hover:bg-[#3B683A]/10 group-hover:text-[#3B683A]' }}">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <span>Jejak Aktivitas (Audit)</span>
                    </a>
                    @endhasanyrole
                </div>
            </div>
            @endhasanyrole

        </div>

        <!-- Brand Status Card -->
        <div class="p-3 rounded-2xl bg-[#F4F7F4] border border-[#3B683A]/15 shrink-0 my-2">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-[#3B683A] text-white flex items-center justify-center text-xs shrink-0 shadow-xs">
                    <i class="fa-solid fa-leaf"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[11px] font-black text-[#1F3A1E] truncate">Galeri Etham Nusantara</div>
                    <p class="text-[10px] text-slate-500 leading-tight truncate">Pusat Oleh-Oleh Kaltim</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Section: User Profile & Quick Logout -->
    <div class="pt-3 border-t border-[#3B683A]/10 shrink-0">
        <div class="flex items-center justify-between p-1.5 bg-[#F4F7F4] rounded-2xl border border-[#3B683A]/10">
            <div class="flex items-center gap-2.5 overflow-hidden pl-0.5">
                <div class="w-9 h-9 rounded-xl bg-[#3B683A] text-white flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-xs font-black text-slate-900 truncate">{{ Auth::user()->name }}</div>
                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-[#2F552E]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#3B683A]"></span>
                        {{ Auth::user()->role ?? 'Staff' }}
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="shrink-0 pr-0.5">
                @csrf
                <button type="submit" title="Keluar Akun" class="w-8 h-8 rounded-xl hover:bg-rose-100 text-slate-400 hover:text-rose-600 flex items-center justify-center transition">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                </button>
            </form>
        </div>
    </div>

</aside>


<!-- MOBILE SLIDE-OVER SIDEBAR (Responsive Drawer) -->
<div x-show="mobileSidebarOpen" x-cloak class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
    <div x-show="mobileSidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 bg-slate-900/30 backdrop-blur-xs"></div>

    <div class="fixed inset-0 flex z-50">
        <div x-show="mobileSidebarOpen"
             x-transition:enter="transition ease-in-out duration-200 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-200 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative mr-16 flex w-full max-w-xs flex-1">

            <div class="w-full bg-white p-5 flex flex-col justify-between h-full shadow-cute-lg">
                <!-- Mobile Logo & Close Button -->
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-[#3B683A]/10">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-[#3B683A]/20 shadow-sm shrink-0">
                                <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                            </div>
                            <div>
                                <span class="text-[#1F3A1E] font-black text-base">POSZYA</span>
                                <p class="text-[10px] text-slate-400 font-bold">Galeri Etham Nusantara</p>
                            </div>
                        </div>
                        <button @click="mobileSidebarOpen = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>

                    <!-- Terminal Highlight Mobile (Cashier Only) -->
                    @role('cashier')
                    <div class="py-3">
                        <a href="{{ route('pos.terminal') }}" class="w-full p-3 rounded-2xl bg-[#3B683A] text-white font-extrabold text-xs shadow-sm flex items-center justify-between">
                            <span class="flex items-center gap-2"><i class="fa-solid fa-cash-register"></i> Meja Kasir Sat-Set</span>
                            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        </a>
                    </div>
                    @endrole

                    <!-- Mobile Navigation Links -->
                    <div class="space-y-1 overflow-y-auto max-h-[60vh] pr-1 py-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('dashboard') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-chart-pie mr-2.5 w-4 text-center"></i> Cek Cuan & Omzet
                        </a>
                        @hasanyrole('admin|supervisor')
                            <a href="{{ route('reports.monthly') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('reports.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                                <i class="fa-solid fa-book-open mr-2.5 w-4 text-center"></i> Laporan & Pembukuan
                            </a>
                        @endhasanyrole
                        <a href="{{ route('products.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('products.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-utensils mr-2.5 w-4 text-center"></i> Katalog Menu Jualan
                        </a>
                        <a href="{{ route('inventory.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('inventory.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-boxes-stacked mr-2.5 w-4 text-center"></i> Stok FEFO & Opname
                        </a>
                        <a href="{{ route('purchases.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('purchases.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-truck-ramp-box mr-2.5 w-4 text-center"></i> Belanja Kulakan (PO)
                        </a>
                        <a href="{{ route('shifts.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('shifts.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-receipt mr-2.5 w-4 text-center"></i> Shift & Rekap Cuan
                        </a>
                        <a href="{{ route('attendance.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('attendance.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-camera mr-2.5 w-4 text-center"></i> Absen Selfie Tim
                        </a>
                        <a href="{{ route('promotions.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('promotions.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-tags mr-2.5 w-4 text-center"></i> Voucher & Diskonan
                        </a>
                        @hasanyrole('admin|supervisor')
                        <a href="{{ route('outlets.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('outlets.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-store mr-2.5 w-4 text-center"></i> Daftar Cabang Toko
                        </a>
                        @endhasanyrole
                        @hasanyrole('admin|supervisor')
                        <a href="{{ route('users.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('users.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-user-shield mr-2.5 w-4 text-center"></i> Kelola Akun Tim
                        </a>
                        @endhasanyrole
                        @hasanyrole('admin|supervisor')
                        <a href="{{ route('audit-logs.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('audit-logs.*') ? 'bg-[#3B683A] text-white' : 'text-slate-700 hover:bg-[#3B683A]/5' }}">
                            <i class="fa-solid fa-clock-rotate-left mr-2.5 w-4 text-center"></i> Jejak Aktivitas
                        </a>
                        @endhasanyrole
                    </div>
                </div>

                <!-- Mobile User Bottom -->
                <div class="pt-4 border-t border-[#3B683A]/10">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-[#3B683A] text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-black text-xs text-slate-900">{{ Auth::user()->name }}</div>
                                <div class="text-[10px] text-[#3B683A] font-bold">{{ Auth::user()->role ?? 'Staff' }}</div>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar Akun
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
