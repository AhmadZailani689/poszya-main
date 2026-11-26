<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('outlets.index') }}" class="w-9 h-9 rounded-full bg-white hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center transition shadow-xs border border-slate-100">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-extrabold text-xl text-slate-900 tracking-tight">
                            Konfigurasi Cabang: {{ $outlet->name }}
                        </h2>
                        <span class="cute-pill bg-pastel-mint-100 text-pastel-mint-800 text-[10px]">
                            Multi-Outlet <i class="fa-solid fa-store ml-1"></i>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">Kelola tarif pajak, biaya layanan, nomor faktur, dan status operasional cabang.</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('outlets.update', $outlet->id) }}" method="POST" class="cute-card p-6 sm:p-8 space-y-7">
            @csrf
            @method('PUT')

            <!-- Identitas Cabang -->
            <div class="space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-full bg-pastel-mint-100 text-pastel-mint-700 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Identitas & Kontak Cabang</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Cabang / Outlet *</label>
                        <input type="text" name="name" value="{{ old('name', $outlet->name) }}" required class="cute-input">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Unik Cabang *</label>
                        <input type="text" name="code" value="{{ old('code', $outlet->code) }}" required class="cute-input font-mono font-bold uppercase">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $outlet->phone) }}" class="cute-input">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Cabang</label>
                        <input type="email" name="email" value="{{ old('email', $outlet->email) }}" class="cute-input">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap Cabang</label>
                        <textarea name="address" rows="2" class="cute-input">{{ old('address', $outlet->address) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Tax, Invoice & Printer Config -->
            <div class="space-y-4 pt-2">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-full bg-pastel-sky-100 text-pastel-sky-700 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-wider">Konfigurasi Struk & Finansial Kasir</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pajak PPN (%) *</label>
                        <input type="number" step="0.01" name="tax_percentage" value="{{ old('tax_percentage', $outlet->tax_percentage) }}" required class="cute-input font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Service Charge (%) *</label>
                        <input type="number" step="0.01" name="service_charge_percentage" value="{{ old('service_charge_percentage', $outlet->service_charge_percentage) }}" required class="cute-input font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Mata Uang *</label>
                        <input type="text" name="currency" value="{{ old('currency', $outlet->currency) }}" required class="cute-input font-bold uppercase">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Prefix Nomor Invoice *</label>
                        <input type="text" name="invoice_prefix" value="{{ old('invoice_prefix', $outlet->invoice_prefix) }}" required class="cute-input font-mono font-bold uppercase">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Ukuran Kertas Printer *</label>
                        <select name="printer_type" required class="cute-input">
                            <option value="thermal_80mm" {{ $outlet->printer_type === 'thermal_80mm' ? 'selected' : '' }}>Thermal 80mm</option>
                            <option value="thermal_58mm" {{ $outlet->printer_type === 'thermal_58mm' ? 'selected' : '' }}>Thermal 58mm</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Sifat Pajak</label>
                        <label class="flex items-center cursor-pointer mt-2.5">
                            <input type="checkbox" name="is_tax_inclusive" value="1" {{ $outlet->is_tax_inclusive ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pastel-mint-500"></div>
                            <span class="ml-2.5 text-xs font-extrabold text-slate-800">Termasuk Pajak</span>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Header Struk (Teks Atas)</label>
                        <textarea name="receipt_header" rows="2" class="cute-input font-mono text-xs">{{ old('receipt_header', $outlet->receipt_header) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Footer Struk (Teks Bawah)</label>
                        <textarea name="receipt_footer" rows="2" class="cute-input font-mono text-xs">{{ old('receipt_footer', $outlet->receipt_footer) }}</textarea>
                    </div>
                </div>

                <div class="pt-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $outlet->is_active ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-pastel-mint-500"></div>
                        <span class="ml-2.5 text-xs font-extrabold text-slate-800">Cabang Beroperasi (Aktif Jualan)</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('outlets.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:text-slate-800 rounded-full hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-black shadow-cute transition-all hover:-translate-y-0.5 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Perubahan Cabang</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
