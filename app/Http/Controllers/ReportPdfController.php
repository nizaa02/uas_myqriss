<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Capital;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportPdfController extends Controller
{
    private function validateFilters(Request $request): void
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'business_id' => [
                'nullable',
                Rule::exists('businesses', 'id')
                    ->where('user_id', $request->user()->id),
            ],
        ]);
    }

    private function transactionQuery(Request $request)
    {
        $businessIds = $request->user()->businesses()->select('id');

        return Transaction::with('business')
            ->whereIn('business_id', $businessIds);
    }

    private function capitalQuery(Request $request)
    {
        $businessIds = $request->user()->businesses()->select('id');

        return Capital::with('business')
            ->whereIn('business_id', $businessIds);
    }

    private function applyDateFilters($query, Request $request, string $column)
    {
        if ($request->filled('start_date')) {
            $query->whereDate($column, '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate($column, '<=', $request->end_date);
        }

        if ($request->filled('business_id')) {
            $query->where('business_id', $request->business_id);
        }

        return $query;
    }

    public function download(Request $request)
    {
        $this->validateFilters($request);

        $transactionQuery = $this->applyDateFilters(
            $this->transactionQuery($request),
            $request,
            'transaction_date'
        );

        $capitalQuery = $this->applyDateFilters(
            $this->capitalQuery($request),
            $request,
            'capital_date'
        );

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
        $this->validateFilters($request);

        $query = $this->applyDateFilters(
            $this->transactionQuery($request),
            $request,
            'transaction_date'
        );

        $transactions = $query
            ->latest('transaction_date')
            ->get();

        $pdf = Pdf::loadView(
            'reports.transaction-history-pdf',
            compact('transactions')
        )->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-transaksi-myqriss.pdf');
    }

    public function capitalHistory(Request $request)
    {
        $this->validateFilters($request);

        $query = $this->applyDateFilters(
            $this->capitalQuery($request),
            $request,
            'capital_date'
        );

        $capitals = $query
            ->latest('capital_date')
            ->get();

        $pdf = Pdf::loadView(
            'reports.capital-history-pdf',
            compact('capitals')
        )->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-modal-myqriss.pdf');
    }
}
