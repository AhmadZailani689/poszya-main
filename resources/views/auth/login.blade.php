<x-guest-layout>
    <div x-data="{
        showPassword: false,
        fillAccount(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }
    }">
        <div class="mb-7">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                Masuk ke Sistem
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Silakan masuk menggunakan akun karyawan atau pengelola cabang Anda.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Alamat Email
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="nama@galerietham.id"
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/15 transition"
                    />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-600" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-semibold text-slate-700">
                        Kata Sandi
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-xs font-medium text-[#15803D] hover:text-[#166534] hover:underline transition" href="{{ route('password.request') }}">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-xs">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="w-full pl-10 pr-10 py-2.5 bg-white border border-slate-300 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:border-[#15803D] focus:ring-2 focus:ring-[#15803D]/15 transition"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 text-xs transition"
                    >
                        <i :class="showPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-600" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center pt-0.5">
                <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-[#15803D] focus:ring-[#15803D]/25">
                    <span class="ms-2 text-xs font-medium text-slate-600">Pertahankan sesi masuk</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-1">
                <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-gradient-to-r from-[#166534] to-[#15803D] hover:from-[#14532D] hover:to-[#166534] text-white font-semibold text-sm shadow-sm transition active:scale-[0.99]">
                    Masuk
                </button>
            </div>
        </form>

        <!-- Discreet Staff Quick Fill -->
        <div class="mt-7 pt-5 border-t border-slate-100">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-[11px] font-medium text-slate-400">Isi cepat akun staf:</span>
                <div class="flex flex-wrap items-center gap-1.5">
                    <button
                        type="button"
                        @click="fillAccount('admin@poszya.com', 'password')"
                        class="px-2.5 py-1 rounded-md border border-slate-200 hover:border-[#174A2B]/40 hover:bg-emerald-50/50 text-[11px] font-medium text-slate-700 transition"
                    >
                        Admin
                    </button>
                    <button
                        type="button"
                        @click="fillAccount('supervisor@poszya.com', 'password')"
                        class="px-2.5 py-1 rounded-md border border-slate-200 hover:border-[#174A2B]/40 hover:bg-emerald-50/50 text-[11px] font-medium text-slate-700 transition"
                    >
                        Supervisor
                    </button>
                    <button
                        type="button"
                        @click="fillAccount('kasir@poszya.com', 'password')"
                        class="px-2.5 py-1 rounded-md border border-slate-200 hover:border-[#174A2B]/40 hover:bg-emerald-50/50 text-[11px] font-medium text-slate-700 transition"
                    >
                        Kasir
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
