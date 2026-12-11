<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Business;
use Illuminate\Http\Request;
 
class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('business')
            ->latest('transaction_date')
            ->get();
        
        $incomeTotal = Transaction::where('type', 'income')
            ->sum('amount');
        
        $expenseTotal = Transaction::where('type', 'expense')
            ->sum('amount');

        return view('transactions.index', compact(
            'transactions',
            'incomeTotal',
            'expenseTotal'
        ));
    }

    public function create()
    {
        $businesses = Business::all();
        return view('transactions.create', compact('businesses'));
    }

    public function edit(Transaction $transaction)
    {
        $businesses = Business::all();

        return view('transactions.edit', compact (
            'transaction',
            'businesses'
        ));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'business_id' => 'required|exists:businesses,id',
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

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_id' => 'required|exists:businesses,id',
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
}
