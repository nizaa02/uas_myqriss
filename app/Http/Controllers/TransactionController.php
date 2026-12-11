<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Business;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('business')
            ->latest('transaction_date')
            ->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $businesses = Business::all();
        return view('transactions.create', compact('businesses'));
    }
}
