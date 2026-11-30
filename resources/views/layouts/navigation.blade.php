<!-- DESKTOP CUTE MINIMALIST SIDEBAR -->
<aside class="hidden lg:flex w-64 xl:w-72 bg-white/90 backdrop-blur-xl border-r border-slate-100 flex-col h-screen sticky top-0 shrink-0 z-30 shadow-cute select-none justify-between p-4">
    
    <!-- Top Section: Brand & Nav Links -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Cute Brand Logo & Icon (NO EMOJI - FONTAWESOME) -->
        <div class="flex items-center justify-between px-2 pb-4 border-b border-slate-100 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                <div class="w-11 h-11 rounded-full overflow-hidden shadow-cute group-hover:scale-105 transition-transform shrink-0">
                    <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-1.5">
                        <span class="text-slate-900 font-black text-lg tracking-tight">POSZYA</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-pastel-mint-100 text-pastel-mint-900 border border-pastel-mint-200">SAT-SET</span>
                    </div>
                    <span class="text-[10px] font-bold tracking-wider text-slate-400 uppercase -mt-0.5">Aplikasi Kasir Santuy</span>
                </div>
            </a>
        </div>

        <!-- Highlighted Terminal POS Primary Button -->
        <div class="pt-3 pb-2 shrink-0">
            <a href="{{ route('pos.terminal') }}" class="w-full p-3 rounded-2xl transition-all duration-200 flex items-center justify-between group active:scale-95 {{ request()->routeIs('pos.*') ? 'bg-pastel-mint-500 text-white shadow-cute scale-[1.02]' : 'bg-pastel-mint-50 hover:bg-pastel-mint-100/80 text-pastel-mint-950 border border-pastel-mint-200 shadow-xs' }}">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm transition-transform group-hover:scale-110 {{ request()->routeIs('pos.*') ? 'bg-white/20 text-white' : 'bg-white text-pastel-mint-700 shadow-xs' }}">
                        <i class="fa-solid fa-cash-register"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-xs">Meja Kasir Sat-Set</div>
                        <div class="text-[10px] {{ request()->routeIs('pos.*') ? 'text-pastel-mint-100' : 'text-pastel-mint-700' }} font-bold">Gas Layani Order (F9)</div>
                    </div>
                </div>
                <span class="w-2.5 h-2.5 rounded-full {{ request()->routeIs('pos.*') ? 'bg-white' : 'bg-pastel-mint-500' }} animate-pulse"></span>
            </a>
        </div>

        <!-- Scrollable Navigation Menu -->
        <div class="flex-1 overflow-y-auto pr-1 space-y-4 py-2 scrollbar-none">
            
            <!-- GROUP 1: PANTAU BISNIS -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-chart-line text-[9px] text-pastel-peach-500"></i> Pantau Bisnis
                </span>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('dashboard') ? 'bg-white/10 text-pastel-peach-300' : 'bg-pastel-peach-100 text-pastel-peach-700' }}">
                                <i class="fa-solid fa-chart-pie"></i>
                            </div>
                            <span>Cek Cuan & Omzet</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- GROUP 2: KATALOG & GUDANG -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-box text-[9px] text-pastel-mint-500"></i> Katalog & Gudang
                </span>
                <div class="space-y-1">
                    <!-- Produk -->
                    <a href="{{ route('products.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('products.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('products.*') ? 'bg-white/10 text-pastel-mint-300' : 'bg-pastel-mint-100 text-pastel-mint-700' }}">
                                <i class="fa-solid fa-utensils"></i>
                            </div>
                            <span>Katalog Menu Jualan</span>
                        </div>
                    </a>

                    <!-- Inventori FEFO -->
                    <a href="{{ route('inventory.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('inventory.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('inventory.*') ? 'bg-white/10 text-pastel-lavender-300' : 'bg-pastel-lavender-100 text-pastel-lavender-700' }}">
                                <i class="fa-solid fa-boxes-stacked"></i>
                            </div>
                            <span>Stok FEFO & Opname</span>
                        </div>
                    </a>

                    <!-- PO Masuk -->
                    <a href="{{ route('purchases.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('purchases.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('purchases.*') ? 'bg-white/10 text-pastel-sky-300' : 'bg-pastel-sky-100 text-pastel-sky-700' }}">
                                <i class="fa-solid fa-truck-ramp-box"></i>
                            </div>
                            <span>Belanja Kulakan (PO)</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- GROUP 3: OPERASIONAL KASIR -->
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-cash-register text-[9px] text-pastel-butter-600"></i> Operasional Kasir
                </span>
                <div class="space-y-1">
                    <!-- Shift Kasir -->
                    <a href="{{ route('shifts.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('shifts.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('shifts.*') ? 'bg-white/10 text-pastel-butter-300' : 'bg-pastel-butter-100 text-pastel-butter-800' }}">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                            <span>Shift & Rekap Cuan</span>
                        </div>
                    </a>

                    <!-- Presensi Selfie -->
                    <a href="{{ route('attendance.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('attendance.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('attendance.*') ? 'bg-white/10 text-pastel-mint-300' : 'bg-pastel-mint-100 text-pastel-mint-700' }}">
                                <i class="fa-solid fa-camera"></i>
                            </div>
                            <span>Absen Selfie Tim</span>
                        </div>
                    </a>

                    <!-- Pelanggan & Member -->
                    <a href="{{ route('customers.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('customers.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('customers.*') ? 'bg-white/10 text-pastel-peach-300' : 'bg-pastel-peach-100 text-pastel-peach-700' }}">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <span>Langganan & Member</span>
                        </div>
                    </a>

                    <!-- Promo & Voucher -->
                    <a href="{{ route('promotions.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('promotions.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('promotions.*') ? 'bg-white/10 text-pastel-coral-300' : 'bg-pastel-coral-100 text-pastel-coral-700' }}">
                                <i class="fa-solid fa-tags"></i>
                            </div>
                            <span>Voucher & Diskonan</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- GROUP 4: PENGATURAN TOKO -->
            @hasanyrole('admin|supervisor')
            <div>
                <span class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-gear text-[9px] text-slate-400"></i> Pengaturan Toko
                </span>
                <div class="space-y-1">
                    <!-- Cabang Outlet (Admin Only) -->
                    @role('admin')
                    <a href="{{ route('outlets.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('outlets.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('outlets.*') ? 'bg-white/10 text-pastel-sky-300' : 'bg-pastel-sky-100 text-pastel-sky-700' }}">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <span>Daftar Cabang Toko</span>
                        </div>
                    </a>
                    @endrole

                    <!-- Manajemen User (Admin Only) -->
                    @role('admin')
                    <a href="{{ route('users.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('users.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('users.*') ? 'bg-white/10 text-pastel-lavender-300' : 'bg-pastel-lavender-100 text-pastel-lavender-700' }}">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>
                            <span>Kelola Akun Tim</span>
                        </div>
                    </a>
                    @endrole

                    <!-- Audit Log (Admin & Supervisor Only) -->
                    @hasanyrole('admin|supervisor')
                    <a href="{{ route('audit-logs.index') }}" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-2xl text-xs transition-all active:scale-95 {{ request()->routeIs('audit-logs.*') ? 'bg-slate-900 text-white font-extrabold shadow-cute' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70 font-bold' }}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-xl flex items-center justify-center text-xs {{ request()->routeIs('audit-logs.*') ? 'bg-white/10 text-slate-300' : 'bg-slate-100 text-slate-600' }}">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>
                            <span>Jejak Aktivitas (Audit)</span>
                        </div>
                    </a>
                    @endhasanyrole
                </div>
            </div>
            @endhasanyrole

        </div>

        <!-- Motivational Floating Widget (NO EMOJI - FONTAWESOME) -->
        <div class="p-3.5 rounded-3xl bg-gradient-to-br from-pastel-peach-100/90 via-pastel-peach-50 to-pastel-mint-50/60 border border-pastel-peach-200/80 shadow-xs shrink-0 my-2">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-white shadow-cute flex items-center justify-center text-pastel-peach-600 text-base shrink-0">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
                <div>
                    <div class="text-xs font-black text-slate-900 flex items-center gap-1.5">
                        <span>Gaskeun Jualan!</span>
                        <i class="fa-solid fa-fire text-pastel-peach-500 text-[11px]"></i>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-0.5 leading-snug">Layani customer ramah-tamah, cuan auto lancar jaya!</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Section: User Profile & Quick Logout -->
    <div class="pt-3 border-t border-slate-100 shrink-0">
        <div class="flex items-center justify-between p-1 bg-slate-50/80 rounded-3xl border border-slate-100">
            <div class="flex items-center gap-2.5 overflow-hidden pl-1">
                <div class="w-9 h-9 rounded-2xl bg-gradient-to-tr from-pastel-peach-300 to-pastel-coral-300 text-slate-900 flex items-center justify-center font-black text-xs shadow-xs shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-xs font-black text-slate-900 truncate">{{ Auth::user()->name }}</div>
                    <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-900 text-[9px] px-1.5 py-0 mt-0.5 font-bold">
                        <i class="fa-solid fa-circle-check text-[7px] mr-1 text-pastel-mint-600"></i>
                        {{ Auth::user()->roles->pluck('name')->first() ?? 'Staff' }}
                    </span>
                </div>
            </div>

            <!-- Logout Button with Slang Tooltip -->
            <form method="POST" action="{{ route('logout') }}" class="shrink-0 pr-1">
                @csrf
                <button type="submit" title="Cabut / Keluar Akun" class="w-8 h-8 rounded-full hover:bg-pastel-coral-100 text-slate-400 hover:text-pastel-coral-700 flex items-center justify-center transition shadow-xs">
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
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-10 h-10 rounded-full overflow-hidden shadow-cute shrink-0">
                                <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                            </div>
                            <div>
                                <span class="text-slate-900 font-black text-base">POSZYA</span>
                                <p class="text-[10px] text-slate-400 font-bold uppercase">Kasir Sat-Set</p>
                            </div>
                        </div>
                        <button @click="mobileSidebarOpen = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>

                    <!-- Terminal Highlight Mobile -->
                    <div class="py-3">
                        <a href="{{ route('pos.terminal') }}" class="w-full p-3 rounded-2xl bg-pastel-mint-500 text-white font-extrabold text-xs shadow-cute flex items-center justify-between">
                            <span class="flex items-center gap-2"><i class="fa-solid fa-cash-register"></i> Meja Kasir Sat-Set</span>
                            <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        </a>
                    </div>

                    <!-- Mobile Navigation Links -->
                    <div class="space-y-1 overflow-y-auto max-h-[60vh] pr-1 py-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-chart-pie mr-2.5 text-pastel-peach-500"></i> Cek Cuan & Omzet
                        </a>
                        <a href="{{ route('products.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('products.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-utensils mr-2.5 text-pastel-mint-500"></i> Katalog Menu Jualan
                        </a>
                        <a href="{{ route('inventory.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('inventory.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-boxes-stacked mr-2.5 text-pastel-lavender-500"></i> Stok FEFO & Opname
                        </a>
                        <a href="{{ route('purchases.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('purchases.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-truck-ramp-box mr-2.5 text-pastel-sky-500"></i> Belanja Kulakan (PO)
                        </a>
                        <a href="{{ route('shifts.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('shifts.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-receipt mr-2.5 text-pastel-butter-600"></i> Shift & Rekap Cuan
                        </a>
                        <a href="{{ route('attendance.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('attendance.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-camera mr-2.5 text-pastel-mint-500"></i> Absen Selfie Tim
                        </a>
                        <a href="{{ route('customers.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('customers.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-users mr-2.5 text-pastel-peach-500"></i> Langganan & Member
                        </a>
                        <a href="{{ route('promotions.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('promotions.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-tags mr-2.5 text-pastel-coral-500"></i> Voucher & Diskonan
                        </a>
                        @role('admin')
                        <a href="{{ route('outlets.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('outlets.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-store mr-2.5 text-pastel-sky-500"></i> Cabang Outlet
                        </a>
                        @endrole
                        @role('admin')
                        <a href="{{ route('users.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('users.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-user-shield mr-2.5 text-pastel-lavender-500"></i> Kelola Akun Tim
                        </a>
                        @endrole
                        @hasanyrole('admin|supervisor')
                        <a href="{{ route('audit-logs.index') }}" class="flex items-center px-3.5 py-2.5 rounded-2xl text-xs font-bold {{ request()->routeIs('audit-logs.*') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-clock-rotate-left mr-2.5 text-slate-400"></i> Jejak Aktivitas
                        </a>
                        @endhasanyrole
                    </div>
                </div>

                <!-- Mobile User Bottom -->
                <div class="pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-pastel-peach-300 text-slate-800 flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-black text-xs text-slate-900">{{ Auth::user()->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ Auth::user()->roles->pluck('name')->first() ?? 'Staff' }}</div>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2 bg-pastel-coral-50 hover:bg-pastel-coral-100 text-pastel-coral-800 font-bold text-xs rounded-xl transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Cabut Akun
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
