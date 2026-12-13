<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Capital;
use App\Models\Business;
use App\Exports\TransactionExport;
use App\Exports\CapitalExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'period' => 'nullable|in:daily,weekly,monthly,custom',
            'reference_date' => 'nullable|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        // Menentukan periode laporan
        $period = $request->input('period', 'monthly');

        $referenceDate = \Carbon\Carbon::parse(
            $request->input('reference_date', now()->toDateString())
        );

        if ($period == 'daily') {
            $startDate = $referenceDate->copy()->startOfDay();
            $endDate = $referenceDate->copy()->endOfDay();

        } elseif ($period == 'weekly') {
            $startDate = $referenceDate->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
            $endDate = $referenceDate->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);

        } elseif ($period == 'monthly') {
            $startDate = $referenceDate->copy()->startOfMonth();
            $endDate = $referenceDate->copy()->endOfMonth();
        
        } else {
            // Periode rentang tanggal
            $startDate = $request->filled('start_date')
                ? \Carbon\Carbon::parse($request->start_date)->startOfDay()
                : now()->startOfMonth();

            $endDate = $request->filled('end_date')
                ? \Carbon\Carbon::parse($request->end_date)->endOfDay()
                : now()->endOfDay();
        }

        // Query transaksi
        $transactionQuery = Transaction::with('business');

        // Query modal
        $capitalQuery = Capital::with('business');

        // Filter periode transaksi
        $transactionQuery->whereBetween('transaction_date', [
            $startDate,
            $endDate
        ]);

        // Filter periode modal
        $capitalQuery->whereBetween('capital_date', [
            $startDate,
            $endDate
        ]);

        // Filter berdasarkan bisnis
        if ($request->filled('business_id')) {
            $transactionQuery->where('business_id', $request->business_id);
            $capitalQuery->where('business_id', $request->business_id);
        }

        // Ambil data transaksi dan modal
        $transactions = (clone $transactionQuery)
            ->latest('transaction_date')
            ->get();
        
        $capitals = (clone $capitalQuery)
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

        $chartData = (clone $transactionQuery)
            ->selectRaw("
                DATE(transaction_date) as date,
                SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense
            ")
            ->groupByRaw('DATE(transaction_date)')
            ->orderByRaw('DATE(transaction_date)')
            ->get();
        
        $chartLabels = $chartData->map(function ($item) {
            return \Carbon\Carbon::parse($item->date)->format('d/m/Y');
        });

        $chartIncome = $chartData->pluck('income');

        $chartExpense = $chartData->pluck('expense');

        $chartProfitLoss = $chartData->map(function ($item) {
            return $item->income - $item->expense;
        });

        $businesses = Business::all();

        return view('reports.index', compact(
            'transactions',
            'capitals',
            'incomeTotal',
            'expenseTotal',
            'profitLoss',
            'totalCapital',
            'businesses',
            'chartLabels',
            'chartIncome',
            'chartExpense',
            'chartProfitLoss',
            'period',
            'referenceDate',
            'startDate',
            'endDate'
        ));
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
        $transactions = $query
            ->latest('transaction_date')
            ->paginate(10)
            ->withQueryString();
        $businesses = Business::all();
         return view('reports.transaction-history', compact(
            'transactions',
            'businesses'
        ));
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
        $capitals = $query
            ->latest('capital_date')
            ->paginate(10)
            ->withQueryString();
        $businesses = Business::all();
        return view('reports.capital-history', compact(
            'capitals',
            'businesses'
        ));
    }
    public function transactionExcel(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        return Excel::download(
            new TransactionExport(
                $request->only([
                    'start_date',
                    'end_date',
                    'business_id'
                ])
            ),
            'riwayat-transaksi-myqriss.xlsx'
        );
    }
    public function capitalExcel(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'business_id' => 'nullable|exists:businesses,id',
        ]);

        return Excel::download(
            new CapitalExport(
                $request->only([
                    'start_date',
                    'end_date',
                    'business_id'
                ])
            ),
            'riwayat-modal-myqriss.xlsx'
        );
    }
}
