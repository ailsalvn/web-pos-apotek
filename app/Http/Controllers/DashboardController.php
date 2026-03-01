<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalObat = Product::count();
        $transaksiHariIni = Transaction::whereDate('transaction_date', Carbon::today())->count();
        $pendapatanHariIni = Transaction::whereDate('transaction_date', Carbon::today())->sum('total_amount');
        $stokMenipis = Product::lowStock()->count();
        $obatKadaluarsa = Product::where('expired_date', '<=', Carbon::now())->count();
        
        $transaksiTerbaru = Transaction::with('user')->latest()->limit(5)->get();
        
        // Data untuk chart (7 hari terakhir)
        $salesData = [];
        $salesLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $salesLabels[] = $date->format('d M');
            $salesData[] = Transaction::whereDate('transaction_date', $date)->sum('total_amount');
        }

        return view('admin.dashboard.index', compact(
            'totalObat', 
            'transaksiHariIni', 
            'pendapatanHariIni',
            'stokMenipis', 
            'obatKadaluarsa',
            'transaksiTerbaru',
            'salesData',
            'salesLabels'
        ));
    }
}
