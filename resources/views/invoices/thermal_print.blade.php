<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk #{{ $order->invoice_number }}</title>
    <style>
        @page {
            margin: 0;
            size: {{ $order->outlet->printer_type === 'thermal_58mm' ? '58mm auto' : '80mm auto' }};
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: {{ $order->outlet->printer_type === 'thermal_58mm' ? '10px' : '12px' }};
            color: #000;
            background: #fff;
            margin: 0;
            padding: 8px;
            width: {{ $order->outlet->printer_type === 'thermal_58mm' ? '48mm' : '72mm' }};
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .dashed { border-bottom: 1px dashed #000; margin: 6px 0; }
        .solid { border-bottom: 1px solid #000; margin: 6px 0; }
        .flex { display: flex; justify-content: space-between; }
        .small { font-size: 85%; }
        .mb-1 { margin-bottom: 4px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 12px; text-align: center;">
        <button onclick="window.print()" style="padding: 6px 12px; background: #4f46e5; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Cetak Ulang Struk
        </button>
    </div>

    <div class="text-center font-bold" style="font-size: 110%;">{{ strtoupper($order->outlet->name) }}</div>
    @if ($order->outlet->address)
        <div class="text-center small">{{ $order->outlet->address }}</div>
    @endif
    @if ($order->outlet->phone)
        <div class="text-center small">Telp: {{ $order->outlet->phone }}</div>
    @endif

    <div class="dashed"></div>

    <div class="flex small">
        <span>No: {{ $order->invoice_number }}</span>
        <span>{{ $order->created_at->format('d/m/y H:i') }}</span>
    </div>
    <div class="flex small">
        <span>Kasir: {{ $order->user->name }}</span>
        <span>{{ $order->customer?->name ?? 'Umum' }}</span>
    </div>

    <div class="dashed"></div>

    @foreach ($order->items as $item)
        <div class="mb-1">
            <div class="font-bold">{{ $item->product->name }}{{ $item->variant ? ' (' . $item->variant->name . ')' : '' }}</div>
            <div class="flex small">
                <span>{{ $item->qty }} x {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                <span>{{ number_format($item->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach

    <div class="dashed"></div>

    <div class="flex small">
        <span>Subtotal</span>
        <span>{{ number_format($order->subtotal, 0, ',', '.') }}</span>
    </div>

    @if ($order->discount_amount > 0)
        <div class="flex small">
            <span>Diskon</span>
            <span>-{{ number_format($order->discount_amount, 0, ',', '.') }}</span>
        </div>
    @endif

    @if ($order->loyalty_discount_amount > 0)
        <div class="flex small">
            <span>Poin Loyalty</span>
            <span>-{{ number_format($order->loyalty_discount_amount, 0, ',', '.') }}</span>
        </div>
    @endif

    @if ($order->service_charge_amount > 0)
        <div class="flex small">
            <span>Layanan</span>
            <span>{{ number_format($order->service_charge_amount, 0, ',', '.') }}</span>
        </div>
    @endif

    @if ($order->tax_amount > 0)
        <div class="flex small">
            <span>PPN</span>
            <span>{{ number_format($order->tax_amount, 0, ',', '.') }}</span>
        </div>
    @endif

    <div class="solid"></div>

    <div class="flex font-bold">
        <span>TOTAL</span>
        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
    </div>

    <div class="flex small">
        <span>Bayar ({{ strtoupper($order->payment_method) }})</span>
        <span>{{ number_format($order->paid_amount, 0, ',', '.') }}</span>
    </div>

    @if ($order->change_amount > 0)
        <div class="flex small">
            <span>Kembali</span>
            <span>{{ number_format($order->change_amount, 0, ',', '.') }}</span>
        </div>
    @endif

    <div class="dashed"></div>

    @if ($order->outlet->receipt_footer)
        <div class="text-center small" style="white-space: pre-line;">{{ $order->outlet->receipt_footer }}</div>
    @endif

    <div class="text-center small" style="margin-top: 6px;">*** TERIMA KASIH ***</div>

</body>
</html>
