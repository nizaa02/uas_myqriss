<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QRIS - {{ $qris->business->name }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #EFF7FC;
            font-family: Arial, sans-serif;
            color: #263746;
        }

        .print-container {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }

        .qris-card {
            width: 10cm;
            min-height: 14cm;
            padding: 25px;
            background: white;
            border: 5px solid #D9EEFC;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-size: 27px;
            font-weight: bold;
            color: #318BCB;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 12px;
            color: #7B8995;
            margin-bottom: 25px;
        }

        .business-name {
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .instruction {
            font-size: 12px;
            color: #7B8995;
            margin-bottom: 20px;
        }

        .qris-image {
            width: 100%;
            max-width: 230px;
            height: auto;
            object-fit: contain;
            margin: 0 auto 20px;
        }

        .footer {
            font-size: 12px;
            font-weight: bold;
            color: #318BCB;
        }

        .print-button {
            display: block;
            margin: 0 auto;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            background: #318BCB;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        @page {
            size: A5 portrait;
            margin: 0;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .print-container {
                margin: 0;
            }

            .qris-card {
                margin: 1cm auto;
                box-shadow: none;
            }

            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="print-container">
        <div class="qris-card">

            <div>
                <div class="brand">MyQRISS</div>
                <div class="subtitle">
                    QRIS PEMBAYARAN
                </div>

                <div class="business-name">
                    {{ $qris->business->name }}
                </div>

                <div class="instruction">
                    {{ $qris->qris_name }}
                </div>
            </div>

            <img
                src="{{ asset('storage/' . $qris->qris_image) }}"
                alt="QRIS {{ $qris->business->name }}"
                class="qris-image"
            >

            <div class="footer">
                Pindai QRIS untuk melakukan pembayaran
            </div>

        </div>
    </div>

    <button class="print-button" onclick="window.print()">
        Cetak QRIS
    </button>

</body>
</html>
