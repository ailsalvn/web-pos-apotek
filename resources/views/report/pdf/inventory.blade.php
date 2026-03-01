<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 10px; color: #333; }
    h1 { color: #059669; font-size: 18px; margin-bottom: 2px; }
    .subtitle { color: #6b7280; font-size: 10px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; }
    thead { background: #059669; color: white; }
    th { padding: 7px 8px; text-align: left; font-size: 8px; text-transform: uppercase; }
    td { padding: 6px 8px; border-bottom: 1px solid #f3f4f6; }
    tr:nth-child(even) { background: #f9fafb; }
    .ok { color: #059669; font-weight: bold; }
    .low { color: #d97706; font-weight: bold; }
    .out { color: #dc2626; font-weight: bold; }
    .footer { margin-top: 20px; text-align: center; color: #9ca3af; font-size: 9px; }
</style>
</head>
<body>
<h1>Laporan Stok Obat</h1>
<p class="subtitle">Per tanggal {{ now()->format('d M Y H:i') }}</p>
<table>
    <thead><tr><th>SKU</th><th>Nama Produk</th><th>Kategori</th><th>Stok</th><th>Min</th><th>Satuan</th><th style="text-align:right">Nilai Stok</th><th>Expired</th><th>Status</th></tr></thead>
    <tbody>
        @foreach($products as $p)
        @php $status = $p->stock<=0?'HABIS':($p->stock<=$p->minimum_stock?'MENIPIS':'OK'); $cls=$p->stock<=0?'out':($p->stock<=$p->minimum_stock?'low':'ok'); @endphp
        <tr>
            <td>{{ $p->sku }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category->name??'-' }}</td>
            <td>{{ $p->stock }}</td>
            <td>{{ $p->minimum_stock }}</td>
            <td>{{ $p->unit }}</td>
            <td style="text-align:right">Rp {{ number_format($p->stock*$p->purchase_price,0,',','.') }}</td>
            <td>{{ $p->expired_date?$p->expired_date->format('d/m/Y'):'-' }}</td>
            <td class="{{ $cls }}">{{ $status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="footer">POS Apotek — Laporan Stok Obat</div>
</body>
</html>
