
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
            background: #EFF7FC;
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
            color: #318BCB;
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
            background: #318BCB;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Pembayaran QRISS</h2>

    <div class="business">
        <h3>{{ $qris->business->name }}</h3>
        <p>{{ $qris->business->address }}</p>
    </div>

    @if (session('payment_success'))

        <div class="notice success">
            <strong>Pembayaran berhasil!</strong>
            <p>Kode: {{ session('payment_success') }}</p>
            <p>Pemasukan berhasil dicatat pada sistem Myqriss.</p>
        </div>

        <!-- Suara hanya dijalankan setelah pembayaran berhasil -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                if (!('speechSynthesis' in window)) {
                    return;
                }

                const speech = new SpeechSynthesisUtterance(
                    'Pembayaran berhasil'
                );

                speech.lang = 'id-ID';
                speech.rate = 0.9;
                speech.pitch = 1;
                speech.volume = 1;

                window.speechSynthesis.speak(speech);

            });
        </script>

    @else

        @if ($errors->any())
            <div class="notice">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('payment.store', $qris->public_token) }}" method="POST">
            @csrf

            <label for="amount">Masukkan nominal pembayaran (Rp)</label>

            <input
                type="number"
                id="amount"
                name="amount"
                min="1000"
                max="100000000"
                step="1000"
                value="{{ old('amount') }}"
                placeholder="Contoh: 25000"
                required
            >

            <button type="submit">
                Buat Pembayaran
            </button>
        </form>

    @endif


</div>

</body>
</html>
