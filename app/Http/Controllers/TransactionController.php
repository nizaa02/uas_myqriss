<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $businessIds = $request->user()
        ->businesses()
        ->select('id');

        $transactions = Transaction::with('business')
        ->whereIn('business_id', $businessIds)
        ->latest('transaction_date')
        ->get();

        $incomeTotal = Transaction::whereIn('business_id', $businessIds)
        ->where('type', 'income')
        ->sum('amount');

        $expenseTotal = Transaction::whereIn('business_id', $businessIds)
        ->where('type', 'expense')
        ->sum('amount');

        return view('transactions.index', compact(
            'transactions',
            'incomeTotal',
            'expenseTotal'
        ));
    }

    public function create(Request $request)
    {
        $businesses = $request->user()
        ->businesses()
        ->get();

        return view('transactions.create', compact('businesses'));
    }

    public function edit(Request $request, Transaction $transaction)
    {
        $this->authorizeBusiness($request, $transaction);

        $businesses = $request->user()
        ->businesses()
        ->get();

        return view('transactions.edit', compact(
            'transaction',
            'businesses'
        ));
    }

    public function update(request $request, Transaction $transaction)
    {
        $this->authorizeBusiness($request, $transaction);

        $validated = $request->validate([
            'business_id' => [
                'required',
                Rule::exists('businesses', 'id')
                    ->where('user_id', $request->user()->id),
            ],
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
        ]);

        $transaction->update($validated);

        return redirect()
        ->route('transactions.index')
        ->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        $this->authorizeBusiness($request, $transaction);

        $transaction->delete();

        return redirect()
        ->route('transactions.index')
        ->with('success', 'Transaksi berhasil dihapus!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_id' => [
                'required',
                Rule::exists('businesses', 'id')
                ->where('user_id', $request->user()->id)
            ],
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
        ]);

        $validated['transaction_code'] = 'TRX-' . strtoupper(uniqid());
        $validated['status'] = 'success';

        Transaction::create($validated);

        return redirect()
        ->route('transactions.index')
        ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    private function authorizeBusiness(
        Request $request,
        Transaction $transaction
    ) {
        abort_unless(
            $request->user()
            ->businesses()
            ->whereKey($transaction->business_id)
            ->exists(),
        403,
        'Kamu tidak memiliki akses ke transaksi ini.'
        );
    }
}