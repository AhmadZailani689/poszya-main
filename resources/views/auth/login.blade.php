<x-guest-layout>
    <!-- Green & White Gradient Floating Auth Card -->
    <div class="bg-gradient-to-b from-white via-[#FAFDFB] to-[#F1FAF3] backdrop-blur-xl rounded-[2.5rem] border border-emerald-200/80 shadow-[0_24px_60px_-15px_rgba(22,101,52,0.18)] overflow-hidden relative">

        <!-- Header Branding Banner -->
        <div class="relative overflow-hidden bg-gradient-to-br from-[#14532D] via-[#166534] to-[#22C55E] px-8 pt-8 pb-7 text-center text-white">
            <!-- Subtle White Geometric Ornament -->
            <svg class="absolute -right-6 -bottom-6 w-32 h-32 text-white/10 pointer-events-none" viewBox="0 0 80 80" fill="currentColor" aria-hidden="true">
                <path d="M40 6L52 24L70 36L52 48L40 66L28 48L10 36L28 24Z" />
                <circle cx="40" cy="36" r="6" fill="#FFFFFF" opacity="0.3" />
            </svg>
            <div class="absolute -left-8 -top-8 w-28 h-28 rounded-full bg-white/10 pointer-events-none"></div>

            <div class="relative z-10 flex flex-col items-center">
                <div class="w-20 h-20 rounded-full overflow-hidden ring-4 ring-white/40 bg-white shadow-lg mb-3.5">
                    <img src="{{ asset('images/logo-en.png') }}" alt="Galeri Etham Nusantara" class="w-full h-full object-cover object-center scale-105">
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black tracking-wider bg-white/15 text-emerald-50 border border-white/25 uppercase mb-2">
                    Galeri Etham Nusantara · Kaltim
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    Halo, Selamat Datang!
                </h1>
                <p class="text-xs text-emerald-50/90 mt-1.5 max-w-xs mx-auto leading-relaxed font-medium">
                    Aplikasi Kasir Sat-Set, Anti-Ribet, dan Bikin Jualan Makin Hepi.
                </p>
            </div>
        </div>

        <div class="px-8 sm:px-10 py-7">
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{
                fillDemo(email, pass) {
                    document.getElementById('email').value = email;
                    document.getElementById('password').value = pass;
                }
            }">
                @csrf

                <!-- Email Address Input -->
                <div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-emerald-600/70 text-sm">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            :value="old('email', 'admin@poszya.com')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Alamat Email Akun..."
                            class="w-full pl-11 pr-5 py-3.5 bg-white border border-emerald-200/90 rounded-full text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs transition-all duration-200"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-500 px-4" />
                </div>

                <!-- Password Input -->
                <div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-emerald-600/70 text-sm">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            value="password"
                            required
                            autocomplete="current-password"
                            placeholder="Kata Sandi..."
                            class="w-full pl-11 pr-5 py-3.5 bg-white border border-emerald-200/90 rounded-full text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-100 focus:border-emerald-600 shadow-2xs transition-all duration-200"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-500 px-4" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between px-2 pt-1 text-xs">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="w-4 h-4 rounded-full border-emerald-300 text-emerald-600 focus:ring-emerald-500" name="remember" checked>
                        <span class="ms-2 text-slate-600 font-bold">Ingat Saya Terus</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-emerald-700 hover:text-emerald-950 font-bold transition" href="{{ route('password.request') }}">
                            Lupa sandi?
                        </a>
                    @endif
                </div>

                <!-- Submit Button (Green Gradient Pill) -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-gradient-to-r from-[#14532D] via-[#166534] to-[#22C55E] hover:brightness-105 text-white font-black text-sm tracking-wide shadow-lg shadow-emerald-700/25 transition-all duration-200 hover:-translate-y-0.5 active:scale-95 flex items-center justify-center space-x-2">
                        <span>Gas Masuk ke Aplikasi</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>

                <!-- Quick Demo 1-Click Accounts -->
                <div class="pt-4 border-t border-emerald-100">
                    <div class="text-[11px] font-black uppercase tracking-wider text-emerald-800/70 text-center mb-2.5">
                        Pilih Akun Cepat Buat Uji Coba
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" @click="fillDemo('admin@poszya.com', 'password')" class="p-2.5 rounded-2xl bg-gradient-to-br from-emerald-50 to-white hover:from-emerald-100 hover:to-emerald-50 border border-emerald-200/80 text-left transition flex items-center space-x-2 group active:scale-95">
                            <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-[#14532D] to-[#22C55E] text-white flex items-center justify-center text-xs font-black shrink-0">
                                A
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-xs font-black text-emerald-950 truncate">Admin Toko</div>
                                <div class="text-[10px] text-emerald-700 font-bold">Full Akses</div>
                            </div>
                        </button>

                        <button type="button" @click="fillDemo('kasir@poszya.com', 'password')" class="p-2.5 rounded-2xl bg-gradient-to-br from-white to-emerald-50/90 hover:from-emerald-100 hover:to-emerald-50 border border-emerald-200/80 text-left transition flex items-center space-x-2 group active:scale-95">
                            <div class="w-7 h-7 rounded-xl bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs font-black shrink-0">
                                K
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-xs font-black text-emerald-950 truncate">Kasir Toko</div>
                                <div class="text-[10px] text-emerald-700 font-bold">Meja Kasir & Shift</div>
                            </div>
                        </button>

                        <button type="button" @click="fillDemo('supervisor@poszya.com', 'password')" class="col-span-2 p-2.5 rounded-2xl bg-gradient-to-r from-emerald-50 via-white to-emerald-50 hover:from-emerald-100 hover:to-emerald-50 border border-emerald-200/80 text-left transition flex items-center justify-center space-x-2.5 group active:scale-95">
                            <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-[#15803D] to-[#4ADE80] text-white flex items-center justify-center text-xs font-black shrink-0">
                                S
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-xs font-black text-emerald-950 truncate">Supervisor</div>
                                <div class="text-[10px] text-emerald-700 font-bold">PIN Otorisasi & Laporan</div>
                            </div>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Floating Outlet Status Card -->
    <div class="mt-4 bg-gradient-to-r from-white to-emerald-50/90 backdrop-blur-md rounded-full px-5 py-3 border border-emerald-200/80 shadow-[0_12px_28px_-8px_rgba(22,101,52,0.12)] flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="flex -space-x-2">
                <div class="w-7 h-7 rounded-full bg-[#14532D] border-2 border-white flex items-center justify-center text-[10px] font-black text-white">
                    A
                </div>
                <div class="w-7 h-7 rounded-full bg-[#16A34A] border-2 border-white flex items-center justify-center text-[10px] font-black text-white">
                    K
                </div>
                <div class="w-7 h-7 rounded-full bg-[#4ADE80] border-2 border-white flex items-center justify-center text-[10px] font-black text-emerald-950">
                    S
                </div>
            </div>
            <div>
                <div class="text-xs font-black text-emerald-950">2 Cabang Toko Lagi Aktif</div>
                <div class="text-[10px] text-emerald-700/80 font-medium">Tim kasir siap tempur melayani</div>
            </div>
        </div>
        <div class="w-8 h-8 rounded-full bg-emerald-100/80 text-emerald-700 flex items-center justify-center">
            <i class="fa-solid fa-store text-xs"></i>
        </div>
    </div>
</x-guest-layout>
