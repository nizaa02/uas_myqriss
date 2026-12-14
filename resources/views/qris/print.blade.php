
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QRIS {{ $qris->business->name }}</title>

    <style>
        @page {
            size: A5 portrait;
            margin: 10px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263746;
            margin: 0;
            padding: 0;
        }

        .card {
            border: 4px solid #318BCB;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            min-height: 185mm;
            box-sizing: border-box;
        }

        .brand {
            font-size: 30px;
            font-weight: bold;
            color: #318BCB;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 13px;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .business {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .qris-name {
            font-size: 13px;
            color: #7B8995;
            margin-bottom: 20px;
        }

        .qris-image {
            width: 230px;
            height: 230px;
            display: block;
            margin: 15px auto;
        }

        .instruction {
            font-size: 13px;
            margin-top: 20px;
            color: #263746;
        }

        .footer {
            margin-top: 25px;
            font-size: 11px;
            color: #318BCB;
            font-weight: bold;
        }

        .line {
            width: 70%;
            border-top: 2px solid #D9EEFC;
            margin: 20px auto;
        }
    </style>
</head>

<body>

    <div class="card">

        <div class="brand">MyQRISS</div>

        <div class="subtitle">
            QRIS PEMBAYARAN
        </div>

        <div class="business">
            {{ $qris->business->name }}
        </div>

        <div class="qris-name">
            {{ $qris->qris_name }}
        </div>

        <div class="line"></div>

        <img
            src="data:image/svg+xml;base64,{{ $qrCode }}"
            class="qris-image"
            alt="QR Code Pembayaran"
        >

        <div class="instruction">
            Pindai QR Code di atas untuk membuka halaman pembayaran.
        </div>

        <div style="font-size: 10px; margin-top: 10px;">
            {{ $paymentUrl }}
        </div>

    </div>

</body>
</html>
