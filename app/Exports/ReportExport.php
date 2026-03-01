<?php

namespace App\Exports;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ReportExport implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function __construct(
        private string $type,
        private $startDate,
        private $endDate
    ) {}

    public function title(): string
    {
        return match($this->type) {
            'sales'        => 'Laporan Penjualan',
            'inventory'    => 'Laporan Stok',
            'top-products' => 'Obat Terlaris',
            'profit'       => 'Laporan Profit',
            default        => 'Laporan',
        };
    }

    public function headings(): array
    {
        return match($this->type) {
            'sales'        => ['No. Invoice', 'Tanggal', 'Kasir', 'Metode', 'Subtotal', 'Diskon', 'Total'],
            'inventory'    => ['SKU', 'Nama Produk', 'Kategori', 'Stok', 'Min. Stok', 'Satuan', 'Harga Beli', 'Harga Jual', 'Nilai Stok', 'Expired', 'Status'],
            'top-products' => ['Rank', 'SKU', 'Nama Produk', 'Satuan', 'Qty Terjual', 'Pendapatan', 'HPP', 'Profit'],
            'profit'       => ['Tanggal', 'Pendapatan', 'HPP', 'Gross Profit', 'Margin (%)'],
            default        => [],
        };
    }

    public function collection()
    {
        return match($this->type) {
            'sales'        => $this->salesData(),
            'inventory'    => $this->inventoryData(),
            'top-products' => $this->topProductsData(),
            'profit'       => $this->profitData(),
            default        => collect(),
        };
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '059669']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $lastRow = $sheet->getHighestRow();
        $lastCol = $sheet->getHighestColumn();
        $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => 'thin', 'color' => ['rgb' => 'E5E7EB']]],
        ]);
        return [];
    }

    private function salesData()
    {
        return Transaction::with('user')
            ->whereBetween('transaction_date', [$this->startDate, $this->endDate])
            ->orderByDesc('transaction_date')
            ->get()
            ->map(fn($t) => [
                $t->invoice_number,
                $t->transaction_date->format('d/m/Y H:i'),
                $t->user->name ?? '-',
                strtoupper($t->payment_method),
                (float) $t->subtotal,
                (float) $t->discount_amount,
                (float) $t->total_amount,
            ]);
    }

    private function inventoryData()
    {
        return Product::with('category')->orderBy('stock')->get()->map(fn($p) => [
            $p->sku,
            $p->name,
            $p->category->name ?? '-',
            $p->stock,
            $p->minimum_stock,
            $p->unit,
            (float) $p->purchase_price,
            (float) $p->selling_price,
            (float) ($p->stock * $p->purchase_price),
            $p->expired_date ? $p->expired_date->format('d/m/Y') : '-',
            $p->stock <= 0 ? 'HABIS' : ($p->stock <= $p->minimum_stock ? 'MENIPIS' : 'OK'),
        ]);
    }

    private function topProductsData()
    {
        return TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$this->startDate, $this->endDate])
            ->selectRaw('products.sku, products.name, products.unit, SUM(transaction_details.quantity) as total_qty, SUM(transaction_details.subtotal) as total_revenue, SUM(transaction_details.quantity * products.purchase_price) as total_cost, SUM(transaction_details.subtotal - (transaction_details.quantity * products.purchase_price)) as total_profit')
            ->groupBy('products.id', 'products.sku', 'products.name', 'products.unit')
            ->orderByDesc('total_qty')
            ->limit(20)
            ->get()
            ->map(fn($p, $i) => [
                $i + 1,
                $p->sku,
                $p->name,
                $p->unit,
                (int) $p->total_qty,
                (float) $p->total_revenue,
                (float) $p->total_cost,
                (float) $p->total_profit,
            ]);
    }

    private function profitData()
    {
        return TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$this->startDate, $this->endDate])
            ->selectRaw('DATE(transactions.transaction_date) as date, SUM(transaction_details.subtotal) as revenue, SUM(transaction_details.quantity * products.purchase_price) as cost, SUM(transaction_details.subtotal - (transaction_details.quantity * products.purchase_price)) as profit')
            ->groupByRaw('DATE(transactions.transaction_date)')
            ->orderBy('date')
            ->get()
            ->map(fn($d) => [
                \Carbon\Carbon::parse($d->date)->format('d/m/Y'),
                (float) $d->revenue,
                (float) $d->cost,
                (float) $d->profit,
                $d->revenue > 0 ? round(($d->profit / $d->revenue) * 100, 1) : 0,
            ]);
    }
}
