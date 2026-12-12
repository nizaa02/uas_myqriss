<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Myqriss</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #263746;
        }

        h2, h3 {
            text-align: center;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #D9EEFC;
        }

        .section-title {
            margin-top: 25px;
        }
    </style>
</head>
<body>

    <h2>MYQRISS</h2>
    <h3>LAPORAN KEUANGAN USAHA</h3>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Pemasukan</strong><br>
                Rp{{ number_format($incomeTotal, 0, ',', '.') }}
            </td>
            <td>
                <strong>Total Pengeluaran</strong><br>
                Rp{{ number_format($expenseTotal, 0, ',', '.') }}
            </td>
            <td>
                <strong>Laba / Rugi</strong><br>
                Rp{{ number_format($profitLoss, 0, ',', '.') }}
            </td>
            <td>
                <strong>Total Modal</strong><br>
                Rp{{ number_format($totalCapital, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <h3 class="section-title">RIWAYAT TRANSAKSI</h3>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kode Transaksi</th>
                <th>Bisnis</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                    <td>{{ $transaction->transaction_code }}</td>
                    <td>{{ $transaction->business->name ?? '-' }}</td>
                    <td>{{ $transaction->description }}</td>
                    <td>{{ $transaction->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td>
                    <td>Rp{{ number_format($transaction->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3 class="section-title">RIWAYAT MODAL</h3>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Bisnis</th>
                <th>Nama Modal</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($capitals as $capital)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($capital->capital_date)->format('d/m/Y') }}</td>
                    <td>{{ $capital->business->name ?? '-' }}</td>
                    <td>{{ $capital->capital_name }}</td>
                    <td>{{ $capital->description ?? '-' }}</td>
                    <td>Rp{{ number_format($capital->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center">Belum ada data modal.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
