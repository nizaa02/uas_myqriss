<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Business;
use App\Models\BusinessQris;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function show(string $token)
    {
        $qris = BusinessQris::with('business')
            ->where('public_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $payment = Payment::where('business_qris_id', $qris->id)
            ->latest()
            ->first();

        return view('payments.show', compact('qris', 'payment'));
    }

    public function store(Request $request, string $token)
    {
        $qris = BusinessQris::where('public_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'amount' => 'required|integer|min:1000|max:100000000',
        ]);

        $payment = Payment::create([
            'business_id' => $qris->business_id,
            'business_qris_id' => $qris->id,
            'payment_code' => 'PAY-' . strtoupper(Str::random(12)),
            'provider' => 'simulation',
            'amount' => $validated['amount'],
            'currency' => 'IDR',
            'status' => 'pending',
            'payment_method' => 'QRIS',
            'expires_at' => now()->addMinutes(15),
        ]);

        return redirect()
            ->route('payment.show', $token)
            ->with('payment_code', $payment->payment_code);
    }

    public function confirm(string $payment_code)
    {
        $payment = DB::transaction(function () use ($payment_code) {

            $payment = Payment::where('payment_code', $payment_code)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->provider !== 'simulation') {
                abort(404);
            }

            if ($payment->status === 'pending') {
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            }

            if ($payment->status !== 'paid') {
                abort(404);
            }

            Transaction::firstOrCreate(
                [
                    'transaction_code' => 'QRISS-' . $payment->payment_code,
                ],
                [
                    'business_id' => $payment->business_id,
                    'transaction_date' => $payment->paid_at->toDateString(),
                    'description' => 'Pembayaran QRISS - ' . $payment->payment_code,
                    'type' => 'income',
                    'amount' => $payment->amount,
                    'status' => 'success',
                ]
            );

            return $payment;
        });

        return redirect()
            ->route('payment.show', $payment->businessQris->public_token)
            ->with('success', 'Pembayaran simulasi berhasil dan tercatat sebagai pemasukan!');
    }

    public function notifications(Request $request)
    {
        $validated = $request->validate([
            'since' => 'required|date',
        ]);

        $businessIds = $request->user()
            ->businesses()
            ->select('id');

        $payments = Payment::with('business')
            ->whereIn('business_id', $businessIds)
            ->where('status', 'paid')
            ->where('paid_at', '>', $validated['since'])
            ->orderBy('paid_at')
            ->get()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'code' => $payment->payment_code,
                    'business' => $payment->business->name,
                    'amount' => (float) $payment->amount,
                    'paid_at' => $payment->paid_at,
                ];
            });

        return response()->json([
            'payments' => $payments,
            'checked_at' => now()->toIso8601String(),
        ]);
    }
}