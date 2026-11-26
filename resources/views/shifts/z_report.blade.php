<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Z-Report Shift #{{ $shift->id }}</title>
    <style>
        @page { size: auto; margin: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 8px;
            width: 72mm;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .dashed { border-bottom: 1px dashed #000; margin: 6px 0; }
        .solid { border-bottom: 1px solid #000; margin: 6px 0; }
        .flex { display: flex; justify-content: space-between; }
        .small { font-size: 85%; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 12px; text-align: center;">
        <button onclick="window.print()" style="padding: 6px 12px; background: #4f46e5; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Cetak Ulang Z-Report
        </button>
    </div>

    <div class="text-center font-bold" style="font-size: 120%;">*** LAPORAN Z-REPORT ***</div>
    <div class="text-center font-bold">{{ strtoupper($shift->outlet->name) }}</div>
    <div class="text-center small">Shift #{{ $shift->id }} ({{ $shift->status === 'closed' ? 'FINAL' : 'DRAFT' }})</div>

    <div class="dashed"></div>

    <div class="flex small">
        <span>Kasir:</span>
        <span class="font-bold">{{ $shift->user->name }}</span>
    </div>
    <div class="flex small">
        <span>Buka:</span>
        <span>{{ $shift->opened_at->format('d/m/y H:i') }}</span>
    </div>
    <div class="flex small">
        <span>Tutup:</span>
        <span>{{ $shift->closed_at ? $shift->closed_at->format('d/m/y H:i') : 'Aktif' }}</span>
    </div>

    <div class="dashed"></div>

    <div class="font-bold">RINGKASAN KAS LACI:</div>
    <div class="flex small">
        <span>Modal Kas Awal</span>
        <span>Rp {{ number_format($shift->start_cash, 0, ',', '.') }}</span>
    </div>

    @php
        $cashSales = (float) $shift->orders->where('payment_status', 'paid')->where('payment_method', 'cash')->sum('total');
        $paidIn = (float) $shift->cashTransactions->where('type', 'paid_in')->sum('amount');
        $paidOut = (float) $shift->cashTransactions->where('type', 'paid_out')->sum('amount');
    @endphp

    <div class="flex small">
        <span>(+) Total Jual Tunai</span>
        <span>Rp {{ number_format($cashSales, 0, ',', '.') }}</span>
    </div>
    <div class="flex small">
        <span>(+) Kas Masuk (Paid-In)</span>
        <span>Rp {{ number_format($paidIn, 0, ',', '.') }}</span>
    </div>
    <div class="flex small">
        <span>(-) Kas Keluar (Paid-Out)</span>
        <span>Rp {{ number_format($paidOut, 0, ',', '.') }}</span>
    </div>

    <div class="solid"></div>

    <div class="flex font-bold">
        <span>EKSPEKTASI KAS SISTEM:</span>
        <span>Rp {{ number_format($expectedCash, 0, ',', '.') }}</span>
    </div>

    <div class="flex font-bold" style="font-size: 110%; margin-top: 4px;">
        <span>FISIK UANG DIHITUNG:</span>
        <span>{{ $shift->end_cash_actual !== null ? 'Rp ' . number_format($shift->end_cash_actual, 0, ',', '.') : '-' }}</span>
    </div>

    <div class="flex font-bold" style="margin-top: 4px;">
        <span>SELISIH (VARIANCE):</span>
        <span>{{ $shift->variance !== null ? ($shift->variance > 0 ? '+' : '') . 'Rp ' . number_format($shift->variance, 0, ',', '.') : '-' }}</span>
    </div>

    <div class="dashed"></div>

    <div class="font-bold">PENJUALAN NON-TUNAI:</div>
    @php
        $nonCashOrders = $shift->orders->where('payment_status', 'paid')->where('payment_method', '!=', 'cash');
        $byMethod = $nonCashOrders->groupBy('payment_method');
    @endphp
    @foreach ($byMethod as $m => $ords)
        <div class="flex small">
            <span class="uppercase">{{ $m }} ({{ $ords->count() }} trx)</span>
            <span>Rp {{ number_format($ords->sum('total'), 0, ',', '.') }}</span>
        </div>
    @endforeach

    <div class="dashed"></div>

    <div class="flex small">
        <span>Total Semua Order:</span>
        <span class="font-bold">{{ $shift->orders->where('payment_status', 'paid')->count() }}</span>
    </div>
    <div class="flex small font-bold">
        <span>TOTAL OMSET SHIFT:</span>
        <span>Rp {{ number_format($shift->orders->where('payment_status', 'paid')->sum('total'), 0, ',', '.') }}</span>
    </div>

    <div class="dashed"></div>
    <div class="text-center small" style="margin-top: 8px;">Tanda Tangan Kasir & Supervisor</div>
    <br><br>
    <div class="flex small" style="padding: 0 10px;">
        <span>( {{ $shift->user->name }} )</span>
        <span>( Supervisor )</span>
    </div>

</body>
</html>
