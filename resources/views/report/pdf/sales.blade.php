<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
    h1 { color: #059669; font-size: 18px; margin-bottom: 2px; }
    .subtitle { color: #6b7280; font-size: 10px; margin-bottom: 20px; }
    .summary { display: flex; gap: 20px; margin-bottom: 20px; }
    .card { background: #f0fdf4; border: 1px solid #bbf7d0; padding: 10px 16px; border-radius: 8px; flex: 1; }
    .card-label { font-size: 9px; color: #059669; font-weight: bold; text-transform: uppercase; }
    .card-value { font-size: 15px; font-weight: 900; color: #065f46; margin-top: 2px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    thead { background: #059669; color: white; }
    th { padding: 8px 10px; text-align: left; font-size: 9px; text-transform: uppercase; }
    td { padding: 7px 10px; border-bottom: 1px solid #f3f4f6; }
    tr:nth-child(even) { background: #f9fafb; }
    .footer { margin-top: 20px; text-align: center; color: #9ca3af; font-size: 9px; }
</style>
</head>
<body>
<h1>Laporan Penjualan</h1>
<p class="subtitle">Periode: {{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }} | Dicetak: {{ now()->format('d M Y H:i') }}</p>

<div class="summary">
    <div class="card"><div class="card-label">Total Pendapatan</div><div class="card-value">Rp {{ number_format($totalRevenue,0,',','.') }}</div></div>
    <div class="card"><div class="card-label">Transaksi</div><div class="card-value">{{ $totalTrx }}</div></div>
    <div class="card"><div class="card-label">Total Diskon</div><div class="card-value">Rp {{ number_format($totalDiscount,0,',','.') }}</div></div>
</div>

<table>
    <thead><tr><th>Invoice</th><th>Tanggal</th><th>Kasir</th><th>Metode</th><th style="text-align:right">Total</th></tr></thead>
    <tbody>
        @foreach($transactions as $t)
        <tr>
            <td>{{ $t->invoice_number }}</td>
            <td>{{ $t->transaction_date->format('d/m/Y H:i') }}</td>
            <td>{{ $t->user->name ?? '-' }}</td>
            <td>{{ strtoupper($t->payment_method) }}</td>
            <td style="text-align:right;font-weight:bold">Rp {{ number_format($t->total_amount,0,',','.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="footer">POS Apotek — Laporan Penjualan</div>
</body>
</html>
