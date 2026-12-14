<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Capital;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $businessIds = $request->user()
            ->businesses()
            ->select('businesses.id');

        $incomeTotal = Transaction::whereIn('business_id', $businessIds)
            ->where('type', 'income')
            ->where('status', 'success')
            ->sum('amount');

        $expenseTotal = Transaction::whereIn('business_id', $businessIds)
            ->where('type', 'expense')
            ->where('status', 'success')
            ->sum('amount');

        $balance = $incomeTotal - $expenseTotal;

        $totalCapital = Capital::whereIn('business_id', $businessIds)
            ->sum('amount');

        $transactions = Transaction::with('business')
            ->whereIn('business_id', $businessIds)
            ->where('status', 'success')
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
