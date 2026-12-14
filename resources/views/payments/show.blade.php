<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRISS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 25px 15px;
        }

        .container {
            max-width: 420px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        h2 {
            text-align: center;
            color: #16a34a;
        }

        .business {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 18px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .notice {
            background: #fff7ed;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            color: #9a3412;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
@if (session('success'))
    <div class="notice">
        {{ session('success') }}
    </div>
@endif

@if ($payment)
    <div class="notice">
        <strong>Detail Pembayaran</strong>

        <p>
            Kode:
            <strong>{{ $payment->payment_code }}</strong>
        </p>

        <p>
            Nominal:
            <strong>
                Rp {{ number_format($payment->amount, 0, ',', '.') }}
            </strong>
        </p>

        <p>
            Status:
            <strong>{{ strtoupper($payment->status) }}</strong>
        </p>

        @if ($payment->status === 'pending')
            <form action="{{ route('payment.confirm', $payment->payment_code) }}"
                  method="POST">
                @csrf

                <button type="submit">
                    Simulasikan Pembayaran Berhasil
                </button>
            </form>
        @endif
    </div>
@endif

@if ($errors->any())
    <div class="notice">
        {{ $errors->first() }}
    </div>
@endif
    <h2>Pembayaran QRISS</h2>

    <div class="business">
        <h3>{{ $qris->business->name }}</h3>
        <p>{{ $qris->business->address }}</p>
    </div>

    
    <form action="{{ route('payment.store', $qris->public_token) }}" method="POST">
        @csrf

        <label for="amount">Masukkan nominal pembayaran (Rp)</label>

        <input
            type="number"
            id="amount"
            name="amount"
            min="1000"
            step="1000"
            placeholder="Contoh: 25000"
            required
        >

        <button type="submit">
            Buat Pembayaran
        </button>
    </form>


    <div class="notice">
        <strong>Mode simulasi</strong><br>
        Ini adalah demonstrasi pembayaran, bukan transaksi QRIS sungguhan.
    </div>

</div>

</body>
</html>
