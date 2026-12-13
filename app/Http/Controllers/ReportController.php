<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Capital;
use App\Exports\TransactionExport;
use App\Exports\CapitalExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class ReportController extends Controller
{
    private function validateFilters(Request $request): void
    {
        $request->validate([
            'period' => 'nullable|in:daily,weekly,monthly,custom',
            'reference_date' => 'nullable|date',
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

    public function index(Request $request)
    {
        $this->validateFilters($request);

        $period = $request->input('period', 'monthly');

        $referenceDate = Carbon::parse(
            $request->input('reference_date', now()->toDateString())
        );

        if ($period === 'daily') {
            $startDate = $referenceDate->copy()->startOfDay();
            $endDate = $referenceDate->copy()->endOfDay();
        } elseif ($period === 'weekly') {
            $startDate = $referenceDate->copy()->startOfWeek(Carbon::MONDAY);
            $endDate = $referenceDate->copy()->endOfWeek(Carbon::SUNDAY);
        } elseif ($period === 'monthly') {
            $startDate = $referenceDate->copy()->startOfMonth();
            $endDate = $referenceDate->copy()->endOfMonth();
        } else {
            $startDate = $request->filled('start_date')
                ? Carbon::parse($request->start_date)->startOfDay()
                : now()->startOfMonth();

            $endDate = $request->filled('end_date')
                ? Carbon::parse($request->end_date)->endOfDay()
                : now()->endOfDay();
        }

        $transactionQuery = $this->transactionQuery($request)
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        $capitalQuery = $this->capitalQuery($request)
            ->whereBetween('capital_date', [$startDate, $endDate]);

        if ($request->filled('business_id')) {
            $transactionQuery->where('business_id', $request->business_id);
            $capitalQuery->where('business_id', $request->business_id);
        }

        $transactions = (clone $transactionQuery)
            ->latest('transaction_date')
            ->get();

        $capitals = (clone $capitalQuery)
            ->latest('capital_date')
            ->get();

        $incomeTotal = (clone $transactionQuery)
            ->where('type', 'income')
            ->sum('amount');

        $expenseTotal = (clone $transactionQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $profitLoss = $incomeTotal - $expenseTotal;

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
            return Carbon::parse($item->date)->format('d/m/Y');
        });

        $chartIncome = $chartData->pluck('income');
        $chartExpense = $chartData->pluck('expense');

        $chartProfitLoss = $chartData->map(function ($item) {
            return $item->income - $item->expense;
        });

        $businesses = $request->user()->businesses()->get();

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
        $this->validateFilters($request);

        $query = $this->transactionQuery($request);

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

        $businesses = $request->user()->businesses()->get();

        return view('reports.transaction-history', compact(
            'transactions',
            'businesses'
        ));
    }

    public function capitalHistory(Request $request)
    {
        $this->validateFilters($request);

        $query = $this->capitalQuery($request);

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

        $businesses = $request->user()->businesses()->get();

        return view('reports.capital-history', compact(
            'capitals',
            'businesses'
        ));
    }

    public function transactionExcel(Request $request)
    {
        $this->validateFilters($request);

        $filters = $request->only([
            'start_date',
            'end_date',
            'business_id'
        ]);

        $filters['user_id'] = $request->user()->id;

        return Excel::download(
            new TransactionExport($filters),
            'riwayat-transaksi-myqriss.xlsx'
        );
    }

    public function capitalExcel(Request $request)
    {
        $this->validateFilters($request);

        $filters = $request->only([
            'start_date',
            'end_date',
            'business_id'
        ]);

        $filters['user_id'] = $request->user()->id;

        return Excel::download(
            new CapitalExport($filters),
            'riwayat-modal-myqriss.xlsx'
        );
    }
}
