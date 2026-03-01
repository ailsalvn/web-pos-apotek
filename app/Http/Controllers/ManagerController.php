<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ManagerController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();
        $last7Days    = Carbon::now()->subDays(6)->startOfDay();

        // Today stats
        $todayRevenue = Transaction::whereDate('transaction_date', $today)->sum('total_amount');
        $todayTrx     = Transaction::whereDate('transaction_date', $today)->count();

        // Month stats
        $monthRevenue = Transaction::whereBetween('transaction_date', [$startOfMonth, $endOfMonth])->sum('total_amount');
        $monthTrx     = Transaction::whereBetween('transaction_date', [$startOfMonth, $endOfMonth])->count();

        // Profit bulan ini
        $profitData = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('SUM(transaction_details.subtotal) as revenue, SUM(transaction_details.quantity * products.purchase_price) as cost')
            ->first();

        $monthProfit  = ($profitData->revenue ?? 0) - ($profitData->cost ?? 0);
        $profitMargin = ($profitData->revenue ?? 0) > 0 ? ($monthProfit / $profitData->revenue) * 100 : 0;

        // Stok menipis
        $lowStockCount = Product::whereRaw('stock <= minimum_stock AND stock > 0')->count();

        // Weekly chart (7 hari terakhir)
        $weeklyChart = Transaction::whereBetween('transaction_date', [$last7Days, Carbon::now()])
            ->selectRaw('DATE(transaction_date) as date, SUM(total_amount) as total, COUNT(*) as count')
            ->groupByRaw('DATE(transaction_date)')
            ->orderBy('date')
            ->get();

        // Top 5 produk bulan ini
        $topProducts = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->whereBetween('transactions.transaction_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('products.name, SUM(transaction_details.quantity) as total_qty, SUM(transaction_details.subtotal) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('manager.dashboard', compact(
            'todayRevenue', 'todayTrx',
            'monthRevenue', 'monthTrx',
            'monthProfit', 'profitMargin',
            'lowStockCount', 'weeklyChart', 'topProducts'
        ));
    }
}
