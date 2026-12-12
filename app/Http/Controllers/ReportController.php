<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Capital;
use App\Models\Business;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        // Query transaksi
        $transactionQuery = Transaction::with('business');

        // Query modal
        $capitalQuery = Capital::with('business');

        // Filter tanggal awal dan akhir
        if ($request->filled('start_date')) {
            $transactionQuery->whereDate(
                'transaction_date',
                '>=',
                $request->start_date
            );

            $capitalQuery->whereDate(
                'capital_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {
            $transactionQuery->whereDate(
                'transaction_date',
                '<=',
                $request->end_date
            );

            $capitalQuery->whereDate(
                'capital_date',
                '<=',
                $request->end_date
            );
        }

        // Filter berdasarkan bisnis
        if ($request->filled('business_id')) {
            $transactionQuery->where(
                'business_id',
                $request->business_id
            );

            $capitalQuery->where(
                'business_id',
                $request->business_id
            );
        }

        // Ambil data
        $transactions = $transactionQuery
            ->latest('transaction_date')
            ->get();

        $capitals = $capitalQuery
            ->latest('capital_date')
            ->get();

        // Hitung pemasukan dan pengeluaran
        $incomeTotal = (clone $transactionQuery)
            ->where('type', 'income')
            ->sum('amount');

        $expenseTotal = (clone $transactionQuery)
            ->where('type', 'expense')
            ->sum('amount');

        // Hitung laba/rugi
        $profitLoss = $incomeTotal - $expenseTotal;

        // Hitung total modal
        $totalCapital = (clone $capitalQuery)->sum('amount');

        $businesses = Business::all();

        return view('reports.index', compact(
            'transactions',
            'capitals',
            'incomeTotal',
            'expenseTotal',
            'profitLoss',
            'totalCapital',
            'businesses'
        ));
    }
}
