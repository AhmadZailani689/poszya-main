<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Transaksi #{{ $order->invoice_number }} - {{ $order->outlet->name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF8F5] font-sans text-slate-800 antialiased p-4 sm:p-6 min-h-screen flex items-center justify-center relative selection:bg-pastel-mint-200">

    <!-- Cute Background Aura Blobs -->
    <div class="fixed top-0 left-1/3 w-80 h-80 bg-pastel-mint-100/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-0 right-1/3 w-80 h-80 bg-pastel-peach-100/40 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-md w-full bg-white rounded-[2.5rem] shadow-cute-lg border border-slate-100 overflow-hidden">
        <!-- Header Banner -->
        <div class="bg-gradient-to-r from-pastel-peach-100/90 via-pastel-peach-50/70 to-pastel-mint-100/80 p-6 sm:p-8 text-center relative border-b border-pastel-peach-200/60">
            <div class="w-14 h-14 bg-white/90 shadow-cute rounded-3xl flex items-center justify-center mx-auto mb-3 text-2xl text-slate-800 border border-slate-100">
                <i class="fa-solid fa-mug-hot text-pastel-peach-600"></i>
            </div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">{{ $order->outlet->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ $order->outlet->address }}</p>
            @if ($order->outlet->phone)
                <p class="text-xs text-slate-400 mt-0.5">Telp: {{ $order->outlet->phone }}</p>
            @endif

            <div class="mt-3.5 inline-flex items-center px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $order->payment_status === 'paid' ? 'bg-pastel-mint-500 text-white shadow-cute' : 'bg-pastel-coral-500 text-white shadow-cute' }}">
                <i class="fa-solid {{ $order->payment_status === 'paid' ? 'fa-check' : 'fa-xmark' }} mr-1.5 text-xs"></i>
                @if ($order->payment_status === 'paid')
                    LUNAS ({{ strtoupper($order->payment_method) }})
                @else
                    {{ strtoupper($order->payment_status) }} ({{ strtoupper($order->payment_method) }})
                @endif
            </div>
        </div>

        <!-- Order Meta Details -->
        <div class="p-6 sm:p-7 space-y-4">
            <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-100">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">No. Invoice</span>
                    <span class="font-black text-slate-900 font-mono text-sm">{{ $order->invoice_number }}</span>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Waktu Transaksi</span>
                    <span class="font-bold text-slate-700">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <div class="flex justify-between items-center text-xs pb-3 border-b border-slate-100">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Kasir</span>
                    <span class="font-bold text-slate-800">{{ $order->user->name }}</span>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Pelanggan</span>
                    <span class="font-bold text-slate-800">{{ $order->customer?->name ?? 'Pelanggan Umum' }}</span>
                </div>
            </div>

            <!-- Items List -->
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider mb-2.5 block">Daftar Menu</span>
                <div class="space-y-2.5">
                    @foreach ($order->items as $item)
                        <div class="flex items-start justify-between text-xs p-2.5 bg-[#FAF8F5] rounded-2xl border border-slate-100/80">
                            <div class="flex-1 pr-3">
                                <div class="font-black text-slate-900">{{ $item->product->name }}</div>
                                @if ($item->variant)
                                    <span class="cute-pill bg-pastel-lavender-100 text-pastel-lavender-900 text-[9px] mt-0.5">{{ $item->variant->name }}</span>
                                @endif
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $item->qty }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                            </div>
                            <div class="font-black text-slate-900 text-right">
                                Rp {{ number_format($item->total_price, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Price Breakdown Calculation -->
            <div class="pt-3 border-t border-slate-100 space-y-1.5 text-xs text-slate-600">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span class="font-bold text-slate-800">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>

                @if ($order->discount_amount > 0)
                    <div class="flex justify-between text-pastel-mint-800 font-bold">
                        <span>Diskon ({{ $order->discount_type }})</span>
                        <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if ($order->loyalty_discount_amount > 0)
                    <div class="flex justify-between text-pastel-peach-800 font-bold">
                        <span>Tukar Poin Loyalty</span>
                        <span>-Rp {{ number_format($order->loyalty_discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if ($order->service_charge_amount > 0)
                    <div class="flex justify-between">
                        <span>Biaya Layanan</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($order->service_charge_amount, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if ($order->tax_amount > 0)
                    <div class="flex justify-between">
                        <span>PPN</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
                    </div>
                @endif

                <div class="flex justify-between items-center text-sm font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                    <span class="uppercase tracking-wider text-xs">Total Tagihan</span>
                    <span class="text-lg font-black text-slate-900">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between text-xs pt-1 text-slate-500">
                    <span>Uang Diterima</span>
                    <span class="font-bold">Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
                </div>

                @if ($order->change_amount > 0)
                    <div class="flex justify-between text-xs text-pastel-mint-800 font-black">
                        <span>Kembalian</span>
                        <span>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            <!-- Receipt QR & Verification -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block tracking-wider">QR Verifikasi</span>
                    <p class="text-[10px] text-slate-400">Scan untuk validasi keaslian nota</p>
                </div>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data={{ urlencode(route('invoice.public', $order->uuid)) }}" alt="QR Code" class="w-14 h-14 rounded-2xl border border-slate-100 p-1 bg-white shadow-xs">
            </div>

            <!-- Footer Message -->
            @if ($order->outlet->receipt_footer)
                <div class="text-center text-[10px] text-slate-400 whitespace-pre-line pt-2">
                    {{ $order->outlet->receipt_footer }}
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="pt-3 grid grid-cols-2 gap-2.5">
                <a href="{{ route('invoice.print', $order->uuid) }}" target="_blank" class="py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white rounded-full text-xs font-bold text-center transition flex items-center justify-center gap-2 shadow-cute">
                    <i class="fa-solid fa-print"></i> Cetak Struk
                </a>
                <a href="https://api.whatsapp.com/send?text={{ urlencode('Nota Transaksi ' . $order->invoice_number . ': ' . route('invoice.public', $order->uuid)) }}" target="_blank" class="py-3 px-4 bg-pastel-mint-500 hover:bg-pastel-mint-600 text-white rounded-full text-xs font-bold text-center transition flex items-center justify-center gap-2 shadow-cute">
                    <i class="fa-brands fa-whatsapp text-sm"></i> Share WA
                </a>
            </div>
        </div>
    </div>

</body>
</html>
