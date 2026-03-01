<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{

    private function getLayout()
    {
        $user = auth()->user();
        if ($user->isKasir())   return 'cashier.layouts.main';
        if ($user->isManager()) return 'manager.layouts.main';
        return 'admin.layouts.main';
    }

    private function getDateRange(Request $request)
    {
        $period    = $request->get('period', 'monthly');
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');

        if ($startDate && $endDate) {
            return [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
                'custom'
            ];
        }

        return match($period) {
            'today'   => [Carbon::today(), Carbon::today()->endOfDay(), 'today'],
            'weekly'  => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek(), 'weekly'],
            'monthly' => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth(), 'monthly'],
            'yearly'  => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear(), 'yearly'],
            default   => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth(), 'monthly'],
        };
    }

    // ===================== LAPORAN PENJUALAN =====================
    public function sales(Request $request)
    {
        [$startDate, $endDate, $period] = $this->getDateRange($request);

        $transactions = Transaction::with(['details.product', 'user'])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderByDesc('transaction_date')
            ->get();

        $totalRevenue  = $transactions->sum('total_amount');
        $totalDiscount = $transactions->sum('discount_amount');
        $totalTrx      = $transactions->count();
        $avgTrx        = $totalTrx > 0 ? $totalRevenue / $totalTrx : 0;

        // Chart data — group by date
        $chartData = Transaction::whereBetween('transaction_date', [$startDate, $endDate])
            ->selectRaw('DATE(transaction_date) as date, SUM(total_amount) as total, COUNT(*) as count')
            ->groupByRaw('DATE(transaction_date)')
            ->orderBy('date')
            ->get();

        // Payment method breakdown
        $paymentBreakdown = Transaction::whereBetween('transaction_date', [$startDate, $endDate])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->get();

        // Top products untuk tabel di sales view
        $topProducts = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$startDate, $endDate])
            ->selectRaw('products.name as product_name, SUM(transaction_details.quantity) as total_qty, SUM(transaction_details.subtotal) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        // $summary sesuai yang dipakai blade sales.blade.php
        $summary = [
            'total_transactions' => $totalTrx,
            'total_sales'        => $totalRevenue,
            'total_discount'     => $totalDiscount,
            'payment_methods'    => $paymentBreakdown->pluck('count', 'payment_method')->toArray(),
        ];

        $layout = $this->getLayout();

        return view('reports.sales', compact(
            'transactions', 'totalRevenue', 'totalDiscount',
            'totalTrx', 'avgTrx', 'chartData', 'paymentBreakdown',
            'topProducts', 'summary', 'startDate', 'endDate', 'period', 'layout'
        ));
    }

    // ===================== LAPORAN STOK =====================
    public function inventory(Request $request)
    {
        $search     = $request->get('search');
        $categoryId = $request->get('category');
        $filter     = $request->get('filter', 'all');

        $query = Product::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $query = match($filter) {
            'low'      => $query->whereRaw('stock <= minimum_stock AND stock > 0'),
            'out'      => $query->where('stock', '<=', 0),
            'expiring' => $query->whereNotNull('expired_date')
                                ->where('expired_date', '<=', Carbon::now()->addDays(30))
                                ->where('expired_date', '>=', Carbon::today()),
            default    => $query,
        };

        $products   = $query->orderBy('stock')->paginate(20)->withQueryString();
        $categories = Category::all();

        $totalProducts   = Product::count();
        $lowStockCount   = Product::whereRaw('stock <= minimum_stock AND stock > 0')->count();
        $outOfStock      = Product::where('stock', '<=', 0)->count();
        $expiringCount   = Product::whereNotNull('expired_date')
                            ->where('expired_date', '<=', Carbon::now()->addDays(30))
                            ->where('expired_date', '>=', Carbon::today())
                            ->count();
        $totalStockValue = Product::selectRaw('SUM(stock * purchase_price) as value')->value('value') ?? 0;
        $totalStock      = Product::sum('stock');

        // $summary sesuai yang dipakai blade inventory.blade.php
        $summary = [
            'total_items'  => $totalProducts,
            'total_stock'  => $totalStock,
            'low_stock'    => $lowStockCount,
            'total_value'  => $totalStockValue,
        ];

        $layout = $this->getLayout();

        return view('reports.inventory', compact(
            'products', 'categories', 'totalProducts', 'lowStockCount',
            'outOfStock', 'expiringCount', 'totalStockValue',
            'search', 'categoryId', 'filter', 'summary', 'layout'
        ));
    }

    // ===================== LAPORAN OBAT TERLARIS =====================
    public function topProducts(Request $request)
    {
        [$startDate, $endDate, $period] = $this->getDateRange($request);

        $topProducts = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$startDate, $endDate])
            ->selectRaw('
                products.id,
                products.name,
                products.sku,
                products.unit,
                products.selling_price,
                products.purchase_price,
                SUM(transaction_details.quantity) as total_qty,
                SUM(transaction_details.subtotal) as total_revenue,
                SUM(transaction_details.quantity * products.purchase_price) as total_cost,
                SUM(transaction_details.subtotal - (transaction_details.quantity * products.purchase_price)) as total_profit
            ')
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.unit', 'products.selling_price', 'products.purchase_price')
            ->orderByDesc('total_qty')
            ->limit(20)
            ->get();

        $totalRevenue = $topProducts->sum('total_revenue');
        $layout       = $this->getLayout();

        return view('reports.top-products', compact(
            'topProducts', 'totalRevenue', 'startDate', 'endDate', 'period', 'layout'
        ));
    }

    // ===================== LAPORAN PROFIT =====================
    public function profit(Request $request)
    {
        [$startDate, $endDate, $period] = $this->getDateRange($request);

        $profitData = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$startDate, $endDate])
            ->selectRaw('
                SUM(transaction_details.subtotal) as total_revenue,
                SUM(transaction_details.quantity * products.purchase_price) as total_cost,
                SUM(transaction_details.subtotal - (transaction_details.quantity * products.purchase_price)) as total_profit
            ')
            ->first();

        $totalRevenue  = $profitData->total_revenue ?? 0;
        $totalCost     = $profitData->total_cost    ?? 0;
        $totalProfit   = $profitData->total_profit  ?? 0;
        $totalDiscount = Transaction::whereBetween('transaction_date', [$startDate, $endDate])->sum('discount_amount');
        $netProfit     = $totalProfit - $totalDiscount;
        $profitMargin  = $totalRevenue > 0 ? ($netProfit / $totalRevenue) * 100 : 0;

        $dailyProfit = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$startDate, $endDate])
            ->selectRaw('
                DATE(transactions.transaction_date) as date,
                SUM(transaction_details.subtotal) as revenue,
                SUM(transaction_details.quantity * products.purchase_price) as cost,
                SUM(transaction_details.subtotal - (transaction_details.quantity * products.purchase_price)) as profit
            ')
            ->groupByRaw('DATE(transactions.transaction_date)')
            ->orderBy('date')
            ->get();

        $layout = $this->getLayout();

        return view('reports.profit', compact(
            'totalRevenue', 'totalCost', 'totalProfit', 'totalDiscount',
            'netProfit', 'profitMargin', 'dailyProfit',
            'startDate', 'endDate', 'period', 'layout'
        ));
    }

    // ===================== EXPORT PDF =====================
    public function exportPdf(Request $request, string $type)
    {
        [$startDate, $endDate, $period] = $this->getDateRange($request);

        $data = match($type) {
            'sales'        => $this->getSalesData($startDate, $endDate),
            'inventory'    => $this->getInventoryData(),
            'top-products' => $this->getTopProductsData($startDate, $endDate),
            'profit'       => $this->getProfitData($startDate, $endDate),
            default        => abort(404),
        };

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView("reports.pdf.{$type}", array_merge($data, [
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'period'    => $period,
        ]))->setPaper('a4', 'portrait');

        return $pdf->download("laporan-{$type}-" . now()->format('Ymd') . ".pdf");
    }

    // ===================== EXPORT EXCEL =====================
    public function exportExcel(Request $request, string $type)
    {
        [$startDate, $endDate] = $this->getDateRange($request);

        $filename = "laporan-{$type}-" . now()->format('Ymd') . ".xlsx";

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ReportExport($type, $startDate, $endDate),
            $filename
        );
    }

    // ===================== HELPER DATA METHODS =====================
    private function getSalesData($startDate, $endDate): array
    {
        $transactions = Transaction::with(['details.product', 'user'])
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->orderByDesc('transaction_date')->get();

        return [
            'transactions'  => $transactions,
            'totalRevenue'  => $transactions->sum('total_amount'),
            'totalDiscount' => $transactions->sum('discount_amount'),
            'totalTrx'      => $transactions->count(),
        ];
    }

    private function getInventoryData(): array
    {
        return ['products' => Product::with('category')->orderBy('stock')->get()];
    }

    private function getTopProductsData($startDate, $endDate): array
    {
        $topProducts = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$startDate, $endDate])
            ->selectRaw('products.name, products.sku, products.unit, SUM(transaction_details.quantity) as total_qty, SUM(transaction_details.subtotal) as total_revenue')
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.unit')
            ->orderByDesc('total_qty')->limit(20)->get();

        return ['topProducts' => $topProducts];
    }

    private function getProfitData($startDate, $endDate): array
    {
        $data = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$startDate, $endDate])
            ->selectRaw('SUM(transaction_details.subtotal) as total_revenue, SUM(transaction_details.quantity * products.purchase_price) as total_cost, SUM(transaction_details.subtotal - (transaction_details.quantity * products.purchase_price)) as total_profit')
            ->first();

        return [
            'totalRevenue' => $data->total_revenue ?? 0,
            'totalCost'    => $data->total_cost    ?? 0,
            'totalProfit'  => $data->total_profit  ?? 0,
        ];
    }
}