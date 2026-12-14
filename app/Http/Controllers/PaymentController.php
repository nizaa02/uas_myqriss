<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Business;
use App\Models\BusinessQris;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(string $token)
    {
        $qris = BusinessQris::with('business')
            ->where('public_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        return view('payments.show', compact('qris'));
    }
}