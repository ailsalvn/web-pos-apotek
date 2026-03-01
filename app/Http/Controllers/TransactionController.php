<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
        public function index(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        }

        $transactions = $query->latest()->paginate(15);
        
        $user   = auth()->user();
        $layout = $user->isKasir() ? 'cashier.layouts.main' : ($user->isManager() ? 'manager.layouts.main' : 'admin.layouts.main');
        
        return view('transactions.index', compact('transactions', 'layout'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('details.product', 'user');
        
        $user   = auth()->user();
        $layout = $user->isKasir() ? 'cashier.layouts.main' : ($user->isManager() ? 'manager.layouts.main' : 'admin.layouts.main');
        
        return view('transactions.show', compact('transaction', 'layout'));
    }

    public function printInvoice(Transaction $transaction)
    {
        // Minimal load for printing
        $transaction->load('details');
        return view('invoices.print', compact('transaction'));
    }
}



