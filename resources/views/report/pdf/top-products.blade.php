<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
    h1 { color: #059669; font-size: 18px; margin-bottom: 2px; }
    .subtitle { color: #6b7280; font-size: 10px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; }
    thead { background: #059669; color: white; }
    th { padding: 8px 10px; text-align: left; font-size: 9px; text-transform: uppercase; }
    td { padding: 7px 10px; border-bottom: 1px solid #f3f4f6; }
    tr:nth-child(even) { background: #f9fafb; }
    .footer { margin-top: 20px; text-align: center; color: #9ca3af; font-size: 9px; }
</style>
</head>
<body>
<h1>Laporan Obat Terlaris</h1>
<p class="subtitle">Periode: {{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}</p>
<table>
    <thead><tr><th>#</th><th>Produk</th><th>SKU</th><th style="text-align:center">Qty</th><th style="text-align:right">Pendapatan</th><th style="text-align:right">Profit</th></tr></thead>
    <tbody>
        @foreach($topProducts as $i => $p)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->sku }}</td>
            <td style="text-align:center;font-weight:bold">{{ number_format($p->total_qty) }}</td>
            <td style="text-align:right">Rp {{ number_format($p->total_revenue,0,',','.') }}</td>
            <td style="text-align:right;color:#059669;font-weight:bold">Rp {{ number_format($p->total_profit,0,',','.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="footer">POS Apotek — Laporan Obat Terlaris</div>
</body>
</html>
