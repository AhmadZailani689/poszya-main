<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Barcode Label - {{ $product->name }}</title>
    <style>
        @page { size: auto; margin: 5mm; }
        body { font-family: sans-serif; background: #fff; margin: 0; padding: 10px; }
        .label-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .label {
            border: 1px dashed #ccc;
            padding: 8px;
            text-align: center;
            border-radius: 6px;
            page-break-inside: avoid;
        }
        .title { font-size: 11px; font-weight: bold; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .price { font-size: 13px; font-weight: 900; color: #1e1b4b; margin-top: 4px; }
        .sku { font-size: 9px; font-family: monospace; color: #666; margin-top: 2px; }
        .barcode-img { max-height: 40px; margin: 4px auto; display: block; }
        @media print {
            .no-print { display: none; }
            .label { border: 1px solid #ddd; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h3 style="margin: 0;">Cetak Barcode Label: {{ $product->name }}</h3>
            <p style="margin: 2px 0 0 0; font-size: 12px; color: #666;">Klik cetak untuk mencetak stiker barcode rak atau kemasan produk.</p>
        </div>
        <button onclick="window.print()" style="padding: 8px 16px; background: #4f46e5; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Cetak Label Barcode
        </button>
    </div>

    @php
        $barcodeVal = $product->barcode ?: $product->sku;
    @endphp

    <div class="label-grid">
        @for ($i = 0; $i < 12; $i++)
            <div class="label">
                <div class="title">{{ $product->name }}</div>
                <img src="https://barcodeapi.org/api/128/{{ urlencode($barcodeVal) }}" alt="Barcode" class="barcode-img" onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=50x50&data={{ urlencode($barcodeVal) }}'">
                <div class="sku">{{ $barcodeVal }}</div>
                <div class="price">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
            </div>
        @endfor
    </div>

</body>
</html>
