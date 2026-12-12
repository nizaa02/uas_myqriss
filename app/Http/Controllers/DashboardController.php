<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Capital;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $incomeTotal = Transaction::where('type', 'income')
            ->sum('amount');
        $expenseTotal = Transaction::where('type', 'expense')
            ->sum('amount');
        $balance = $incomeTotal - $expenseTotal;
        $totalCapital = Capital::sum('amount');

        $transactions = Transaction::with('business')
            ->latest('transaction_date')
            ->take(5)
            ->get();
        
        return view('dashboard.index', compact(
            'incomeTotal',
            'expenseTotal',
            'balance',
            'transactions',
            'totalCapital'
        ));
    }
}
