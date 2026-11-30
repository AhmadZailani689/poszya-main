<x-guest-layout>
    <!-- Cute Modern Floating Auth Card -->
    <div class="bg-white/90 backdrop-blur-xl rounded-[2.5rem] p-8 sm:p-10 border border-slate-100 shadow-cute-lg relative">
        
        <!-- Header Branding (NO EMOJI - FONTAWESOME) -->
        <div class="text-center mb-8">
            <div class="inline-flex w-14 h-14 rounded-3xl bg-gradient-to-tr from-pastel-mint-400 to-pastel-peach-200 items-center justify-center text-slate-800 shadow-cute mb-4 text-xl">
                <i class="fa-solid fa-mug-hot"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Halo, Selamat Datang!
            </h1>
            <p class="text-xs text-slate-500 mt-2 max-w-xs mx-auto leading-relaxed font-medium">
                Aplikasi Kasir Sat-Set, Anti-Ribet, dan Bikin Jualan Makin Hepi.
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
                        class="w-full pl-11 pr-5 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-full text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 transition-all duration-200"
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
                        class="w-full pl-11 pr-5 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-full text-sm font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-pastel-mint-100 focus:border-pastel-mint-500 transition-all duration-200"
                    />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-500 px-4" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between px-2 pt-1 text-xs">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="w-4 h-4 rounded-full border-slate-300 text-pastel-mint-500 focus:ring-pastel-mint-400" name="remember" checked>
                    <span class="ms-2 text-slate-600 font-bold">Ingat Saya Terus</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-slate-500 hover:text-slate-800 font-bold transition" href="{{ route('password.request') }}">
                        Lupa sandi?
                    </a>
                @endif
            </div>

            <!-- Submit Button (Cute Modern Black Pill) -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-black text-sm tracking-wide shadow-cute transition-all duration-200 hover:-translate-y-0.5 active:scale-95 flex items-center justify-center space-x-2">
                    <span>Gas Masuk ke Aplikasi</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </button>
            </div>

            <!-- Quick Demo 1-Click Accounts -->
            <div class="pt-4 border-t border-slate-100">
                <div class="text-[11px] font-black uppercase tracking-wider text-slate-400 text-center mb-2.5">
                    Pilih Akun Cepat Buat Uji Coba (Tinggal Klik!)
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="fillDemo('admin@poszya.com', 'password')" class="p-2 rounded-2xl bg-pastel-mint-50 hover:bg-pastel-mint-100/80 border border-pastel-mint-200 text-left transition flex items-center space-x-2 group active:scale-95">
                        <div class="w-7 h-7 rounded-xl bg-pastel-mint-200 text-pastel-mint-800 flex items-center justify-center text-xs font-black shrink-0">
                            A
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-black text-pastel-mint-950 group-hover:text-pastel-mint-900 truncate">Admin Toko</div>
                            <div class="text-[10px] text-pastel-mint-700 font-bold">Full Akses</div>
                        </div>
                    </button>

                    <button type="button" @click="fillDemo('kasir@poszya.com', 'password')" class="p-2 rounded-2xl bg-pastel-peach-50 hover:bg-pastel-peach-100/80 border border-pastel-peach-200 text-left transition flex items-center space-x-2 group active:scale-95">
                        <div class="w-7 h-7 rounded-xl bg-pastel-peach-200 text-pastel-peach-800 flex items-center justify-center text-xs font-black shrink-0">
                            K
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-black text-pastel-peach-950 group-hover:text-pastel-peach-900 truncate">Kasir Toko</div>
                            <div class="text-[10px] text-pastel-peach-700 font-bold">Meja Kasir & Shift</div>
                        </div>
                    </button>

                    <button type="button" @click="fillDemo('supervisor@poszya.com', 'password')" class="p-2 rounded-2xl bg-pastel-lavender-50 hover:bg-pastel-lavender-100/80 border border-pastel-lavender-200 text-left transition flex items-center space-x-2 group active:scale-95">
                        <div class="w-7 h-7 rounded-xl bg-pastel-lavender-200 text-pastel-lavender-800 flex items-center justify-center text-xs font-black shrink-0">
                            S
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-black text-pastel-lavender-950 group-hover:text-pastel-lavender-900 truncate">Supervisor</div>
                            <div class="text-[10px] text-pastel-lavender-700 font-bold">PIN Otorisasi & Void</div>
                        </div>
                    </button>

                    <button type="button" @click="fillDemo('gudang@poszya.com', 'password')" class="p-2 rounded-2xl bg-pastel-sky-50 hover:bg-pastel-sky-100/80 border border-pastel-sky-200 text-left transition flex items-center space-x-2 group active:scale-95">
                        <div class="w-7 h-7 rounded-xl bg-pastel-sky-200 text-pastel-sky-800 flex items-center justify-center text-xs font-black shrink-0">
                            G
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-black text-pastel-sky-950 group-hover:text-pastel-sky-900 truncate">Staf Gudang</div>
                            <div class="text-[10px] text-pastel-sky-700 font-bold">FEFO & Opname</div>
                        </div>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Floating Social Proof / Status Pill Card (NO EMOJI) -->
    <div class="mt-4 bg-white/80 backdrop-blur-md rounded-full px-5 py-3 border border-slate-100 shadow-cute flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="flex -space-x-2">
                <div class="w-7 h-7 rounded-full bg-pastel-mint-300 border-2 border-white flex items-center justify-center text-[10px] font-black text-pastel-mint-900">
                    A
                </div>
                <div class="w-7 h-7 rounded-full bg-pastel-peach-300 border-2 border-white flex items-center justify-center text-[10px] font-black text-pastel-peach-900">
                    K
                </div>
                <div class="w-7 h-7 rounded-full bg-pastel-lavender-300 border-2 border-white flex items-center justify-center text-[10px] font-black text-pastel-lavender-900">
                    S
                </div>
            </div>
            <div>
                <div class="text-xs font-black text-slate-800">2 Cabang Toko Lagi Aktif</div>
                <div class="text-[10px] text-slate-400 font-medium">Tim kasir siap tempur melayani</div>
            </div>
        </div>
        <div class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 transition">
            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
        </div>
    </div>
</x-guest-layout>
