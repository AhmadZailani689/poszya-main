<x-guest-layout>
    <!-- Galeri Etham Nusantara Floating Auth Card -->
    <div class="bg-white/95 backdrop-blur-xl rounded-[2.5rem] p-8 sm:p-10 border border-emerald-900/10 shadow-cute-lg relative overflow-hidden">
        <!-- Top Subtle Brand Accent Bar -->
        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-[#0B3B18] via-[#115824] to-emerald-600"></div>

        <!-- Header Branding with Logo -->
        <div class="text-center mb-7">
            <div class="inline-flex w-24 h-24 rounded-full overflow-hidden ring-4 ring-[#115824]/15 shadow-lg shadow-[#115824]/15 mb-4 bg-[#115824]">
                <img
                    src="{{ asset('images/logo-en.jpg') }}"
                    alt="Galeri Etham Nusantara"
                    class="w-full h-full object-cover scale-[1.06]"
                />
            </div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#115824]/10 text-[#115824] text-[10px] font-extrabold uppercase tracking-widest mb-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[#115824]"></span>
                Galeri Etham Nusantara
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Selamat Datang!
            </h1>
            <p class="text-xs text-slate-500 mt-1.5 max-w-xs mx-auto leading-relaxed font-medium">
                Sistem Kasir & Manajemen Galeri — Cepat, Rapi, dan Terintegrasi.
            </p>
        </div>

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
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-sm">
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
                        class="w-full pl-11 pr-5 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-full text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-[#115824]/15 focus:border-[#115824] transition-all duration-200"
                    />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-500 px-4" />
            </div>

            <!-- Password Input -->
            <div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-sm">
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
                        class="w-full pl-11 pr-5 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-full text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-[#115824]/15 focus:border-[#115824] transition-all duration-200"
                    />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-500 px-4" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between px-2 pt-1 text-xs">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="w-4 h-4 rounded-full border-slate-300 text-[#115824] focus:ring-[#115824]/40" name="remember" checked>
                    <span class="ms-2 text-slate-600 font-bold">Ingat Saya Terus</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-[#115824] hover:text-[#0B3B18] font-bold transition" href="{{ route('password.request') }}">
                        Lupa sandi?
                    </a>
                @endif
            </div>

            <!-- Submit Button (Brand Forest Green Pill) -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-gradient-to-r from-[#115824] to-[#166E2E] hover:from-[#0D461C] hover:to-[#115824] text-white font-black text-sm tracking-wide shadow-lg shadow-[#115824]/25 transition-all duration-200 hover:-translate-y-0.5 active:scale-95 flex items-center justify-center space-x-2">
                    <span>Masuk ke Aplikasi</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </button>
            </div>

            <!-- Quick Demo 1-Click Accounts -->
            <div class="pt-4 border-t border-slate-100">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400 text-center mb-2.5">
                    Pilih Akun Cepat Buat Uji Coba (Tinggal Klik!)
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="fillDemo('admin@poszya.com', 'password')" class="p-2 rounded-2xl bg-emerald-50/80 hover:bg-emerald-100/80 border border-emerald-200/80 text-left transition flex items-center space-x-2 group active:scale-95">
                        <div class="w-7 h-7 rounded-xl bg-[#115824] text-white flex items-center justify-center text-xs font-black shrink-0">
                            A
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-black text-emerald-950 truncate">Admin Toko</div>
                            <div class="text-[10px] text-[#115824] font-bold">Full Akses</div>
                        </div>
                    </button>

                    <button type="button" @click="fillDemo('kasir@poszya.com', 'password')" class="p-2 rounded-2xl bg-amber-50/70 hover:bg-amber-100/70 border border-amber-200/80 text-left transition flex items-center space-x-2 group active:scale-95">
                        <div class="w-7 h-7 rounded-xl bg-amber-600 text-white flex items-center justify-center text-xs font-black shrink-0">
                            K
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-black text-amber-950 truncate">Kasir Toko</div>
                            <div class="text-[10px] text-amber-700 font-bold">Meja Kasir & Shift</div>
                        </div>
                    </button>

                    <button type="button" @click="fillDemo('supervisor@poszya.com', 'password')" class="p-2 rounded-2xl bg-teal-50/70 hover:bg-teal-100/70 border border-teal-200/80 text-left transition flex items-center space-x-2 group active:scale-95">
                        <div class="w-7 h-7 rounded-xl bg-teal-700 text-white flex items-center justify-center text-xs font-black shrink-0">
                            S
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-black text-teal-950 truncate">Supervisor</div>
                            <div class="text-[10px] text-teal-700 font-bold">PIN Otorisasi & Void</div>
                        </div>
                    </button>

                    <button type="button" @click="fillDemo('gudang@poszya.com', 'password')" class="p-2 rounded-2xl bg-slate-50 hover:bg-slate-100 border border-slate-200/90 text-left transition flex items-center space-x-2 group active:scale-95">
                        <div class="w-7 h-7 rounded-xl bg-slate-700 text-white flex items-center justify-center text-xs font-black shrink-0">
                            G
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-black text-slate-900 truncate">Staf Gudang</div>
                            <div class="text-[10px] text-slate-600 font-bold">FEFO & Opname</div>
                        </div>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Floating Status Pill Card -->
    <div class="mt-4 bg-white/90 backdrop-blur-md rounded-full px-5 py-3 border border-emerald-900/10 shadow-cute flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="flex -space-x-2">
                <div class="w-7 h-7 rounded-full bg-[#115824] border-2 border-white flex items-center justify-center text-[10px] font-black text-white">
                    A
                </div>
                <div class="w-7 h-7 rounded-full bg-emerald-600 border-2 border-white flex items-center justify-center text-[10px] font-black text-white">
                    K
                </div>
                <div class="w-7 h-7 rounded-full bg-amber-600 border-2 border-white flex items-center justify-center text-[10px] font-black text-white">
                    S
                </div>
            </div>
            <div>
                <div class="text-xs font-black text-slate-800">Galeri Etham Nusantara</div>
                <div class="text-[10px] text-slate-500 font-medium">2 Cabang Aktif • Siap Melayani</div>
            </div>
        </div>
        <div class="w-8 h-8 rounded-full bg-[#115824]/10 text-[#115824] flex items-center justify-center text-xs">
            <i class="fa-solid fa-store"></i>
        </div>
    </div>
</x-guest-layout>
