    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Struk #{{ $transaction->invoice_number }}</title>
        <style>
            @page {
                size: 80mm 200mm;
                margin: 0;
            }
            body {
                font-family: 'Courier New', Courier, monospace;
                width: 80mm;
                margin: 0;
                padding: 5mm;
                font-size: 12px;
                line-height: 1.2;
            }
            .text-center { text-align: center; }
            .text-right { text-align: right; }
            .divider { border-top: 1px dashed #000; margin: 5px 0; }
            .header { margin-bottom: 10px; }
            .header h1 { font-size: 16px; margin: 0; }
            .header p { margin: 2px 0; font-size: 10px; }
            .item-table { width: 100%; border-collapse: collapse; }
            .item-table td { padding: 2px 0; vertical-align: top; }
            .totals { margin-top: 10px; }
            .totals table { width: 100%; }
            .footer { margin-top: 20px; font-size: 10px; }
            @media print {
                .no-print { display: none; }
            }
        </style>
    </head>
    <body onload="window.print()">
       <div class="no-print" style="background: #fef3c7; padding: 10px; margin-bottom: 10px; border-radius: 5px; font-family: sans-serif;">
            <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">Print Struk</button>
            <button onclick="window.location.href='{{ auth()->user()->role === 'admin' ? route('admin') : route('cashier.index') }}'" style="padding: 5px 15px; cursor: pointer;">Tutup</button>
       </div>

        <div class="header text-center">
            <h1>POS APOTEK</h1>
            <p>Jl. Kesehatan No. 123, Jakarta</p>
            <p>Telp: (021) 12345678</p>
            <div class="divider"></div>
            <p>#{{ $transaction->invoice_number }}</p>
            <p>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</p>
            <p>Kasir: {{ $transaction->user->name ?? 'Kasir' }}</p>
        </div>

        <div class="divider"></div>

        <table class="item-table">
            @foreach($transaction->details as $item)
                <tr>
                    <td colspan="3">{{ $item->product_name }}</td>
                </tr>
                <tr>
                    <td style="width: 40%">{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right" style="width: 60%">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>

        <div class="divider"></div>

        <div class="totals">
            <table>
                <tr>
                    <td>SUBTOTAL</td>
                    <td class="text-right">{{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                </tr>
                @if($transaction->discount_amount > 0)
                    <tr>
                        <td>DISKON</td>
                        <td class="text-right">-{{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
                    </tr>
                @endif
                <tr style="font-weight: bold;">
                    <td>TOTAL</td>
                    <td class="text-right">{{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>BAYAR</td>
                    <td class="text-right">{{ number_format($transaction->amount_paid, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>KEMBALI</td>
                    <td class="text-right">{{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <div class="divider"></div>

        <div class="footer text-center">
            <p>Metode: {{ strtoupper($transaction->payment_method) }}</p>
            <p>Terima Kasih Atas Kunjungan Anda</p>
            <p>Semoga Lekas Sembuh!</p>
        </div>
    </body>
    </html>
