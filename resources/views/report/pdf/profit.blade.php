<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
    h1 { color: #059669; font-size: 18px; margin-bottom: 2px; }
    .subtitle { color: #6b7280; font-size: 10px; margin-bottom: 16px; }
    .pl-table { width: 60%; margin: 0 auto 20px; border-collapse: collapse; }
    .pl-table td { padding: 8px 12px; border-bottom: 1px solid #e5e7eb; }
    .pl-table .total-row { background: #f0fdf4; font-weight: 900; font-size: 13px; color: #059669; }
    table { width: 100%; border-collapse: collapse; }
    thead { background: #059669; color: white; }
    th { padding: 7px 10px; text-align: left; font-size: 9px; text-transform: uppercase; }
    td { padding: 6px 10px; border-bottom: 1px solid #f3f4f6; }
    tr:nth-child(even) { background: #f9fafb; }
    .footer { margin-top: 20px; text-align: center; color: #9ca3af; font-size: 9px; }
</style>
</head>
<body>
<h1>Laporan Profit / Laba</h1>
<p class="subtitle">Periode: {{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}</p>

<table class="pl-table">
    <tr><td>Total Pendapatan</td><td style="text-align:right">Rp {{ number_format($totalRevenue,0,',','.') }}</td></tr>
    <tr><td>(-) HPP</td><td style="text-align:right;color:#dc2626">Rp {{ number_format($totalCost,0,',','.') }}</td></tr>
    <tr><td>= Laba Kotor</td><td style="text-align:right;font-weight:bold">Rp {{ number_format($totalProfit,0,',','.') }}</td></tr>
    <tr class="total-row"><td>= LABA BERSIH</td><td style="text-align:right">Rp {{ number_format($totalProfit,0,',','.') }}</td></tr>
</table>

<table>
    <thead><tr><th>Tanggal</th><th style="text-align:right">Pendapatan</th><th style="text-align:right">HPP</th><th style="text-align:right">Profit</th><th style="text-align:right">Margin</th></tr></thead>
    <tbody>
        @foreach($dailyProfit as $d)
        @php $margin = $d->revenue>0?round(($d->profit/$d->revenue)*100,1):0; @endphp
        <tr>
            <td>{{ \Carbon\Carbon::parse($d->date)->format('d M Y') }}</td>
            <td style="text-align:right">Rp {{ number_format($d->revenue,0,',','.') }}</td>
            <td style="text-align:right;color:#dc2626">Rp {{ number_format($d->cost,0,',','.') }}</td>
            <td style="text-align:right;color:#059669;font-weight:bold">Rp {{ number_format($d->profit,0,',','.') }}</td>
            <td style="text-align:right">{{ $margin }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="footer">POS Apotek — Laporan Profit</div>
</body>
</html>
