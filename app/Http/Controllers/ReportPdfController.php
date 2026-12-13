<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Capital;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportPdfController extends Controller
{
    public function download(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        $transactionQuery = Transaction::with('business');
        $capitalQuery = Capital::with('business');

        if ($request->filled('start_date')) {
            $transactionQuery->whereDate(
                'transaction_date', '>=', $request->start_date
            );

            $capitalQuery->whereDate(
                'capital_date', '>=', $request->start_date
            );
        }

        if ($request->filled('end_date')) {
            $transactionQuery->whereDate(
                'transaction_date', '<=', $request->end_date
            );

            $capitalQuery->whereDate(
                'capital_date', '<=', $request->end_date
            );
        }

        if ($request->filled('business_id')) {
            $transactionQuery->where('business_id', $request->business_id);
            $capitalQuery->where('business_id', $request->business_id);
        }

        $incomeTotal = (clone $transactionQuery)
            ->where('type', 'income')
            ->sum('amount');

        $expenseTotal = (clone $transactionQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $profitLoss = $incomeTotal - $expenseTotal;

        $totalCapital = (clone $capitalQuery)->sum('amount');

        $transactions = $transactionQuery
            ->latest('transaction_date')
            ->get();

        $capitals = $capitalQuery
            ->latest('capital_date')
            ->get();

        $pdf = Pdf::loadView('reports.pdf', compact(
            'transactions',
            'capitals',
            'incomeTotal',
            'expenseTotal',
            'profitLoss',
            'totalCapital'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-keuangan-myqriss.pdf');
    }
    public function transactionHistory(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        $query = Transaction::with('business');

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('business_id')) {
            $query->where('business_id', $request->business_id);
        }

        $transactions = $query->latest('transaction_date')->get();

        $pdf = Pdf::loadView(
            'reports.transaction-history-pdf',
            compact('transactions')
        )->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-transaksi-myqriss.pdf');
    }
    public function capitalHistory(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        $query = Capital::with('business');

        if ($request->filled('start_date')) {
            $query->whereDate('capital_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('capital_date', '<=', $request->end_date);
        }

        if ($request->filled('business_id')) {
            $query->where('business_id', $request->business_id);
        }

        $capitals = $query->latest('capital_date')->get();

        $pdf = Pdf::loadView(
            'reports.capital-history-pdf',
            compact('capitals')
        )->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-modal-myqriss.pdf');
    }
}