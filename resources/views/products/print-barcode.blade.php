<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Barcode - {{ $product->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f3f4f6; }

        .toolbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 999;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }

        .toolbar-title { font-weight: bold; font-size: 15px; color: #1f2937; }
        .toolbar-sub { font-size: 12px; color: #6b7280; margin-top: 2px; }

        .toolbar-actions { display: flex; gap: 10px; }

        .btn-print {
            background: #059669;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-close {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #e5e7eb;
            padding: 9px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .page {
            margin-top: 70px;
            padding: 15mm;
        }

        .label-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 5mm;
        }

        .label {
            background: white;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 4mm 3mm;
            text-align: center;
            page-break-inside: avoid;
        }

        .label-unit {
            font-size: 6.5pt;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1.5mm;
        }

        .label-name {
            font-size: 8.5pt;
            font-weight: bold;
            color: #111827;
            margin-bottom: 2mm;
            line-height: 1.3;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .label-barcode {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5mm;
        }

        .label-barcode svg {
            width: 100% !important;
            height: 14mm !important;
        }

        .label-sku {
            font-size: 6.5pt;
            font-family: monospace;
            color: #374151;
            letter-spacing: 1px;
            margin-bottom: 1mm;
        }

        .label-price {
            font-size: 9pt;
            font-weight: bold;
            color: #059669;
        }

        @media print {
            body { background: white; }
            .toolbar { display: none !important; }
            .page { margin-top: 0; padding: 8mm; }
            .label { border: 1px solid #ccc; }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <div>
            <div class="toolbar-title">{{ $product->name }}</div>
            <div class="toolbar-sub">{{ $qty }} label • SKU: {{ $product->sku }}</div>
        </div>
        <div class="toolbar-actions">
            <button class="btn-close" onclick="window.close()">✕ Tutup</button>
            <button class="btn-print" onclick="window.print()">🖨️ Print Sekarang</button>
        </div>
    </div>

    <div class="page">
        <div class="label-grid">
            @for($i = 0; $i < $qty; $i++)
            <div class="label">
                <div class="label-unit">{{ $product->unit }}</div>
                <div class="label-name">{{ $product->name }}</div>
                <div class="label-barcode">
                    {!! $barcodeImage !!}
                </div>
                <div class="label-sku">{{ $product->sku }}</div>
                <div class="label-price">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
            </div>
            @endfor
        </div>
    </div>

</body>
</html>