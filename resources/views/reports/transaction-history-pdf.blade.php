<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Transaksi Myqriss</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #263746;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #D9EEFC;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>MYQRISS</h2>
    <p>Riwayat Transaksi Usaha</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Bisnis</th>
                <th>Keterangan</th>
                <th>Jenis Transaksi</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transactions as $index => $transaction)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                    <td>{{ $transaction->business->name ?? '-' }}</td>
                    <td>{{ $transaction->description }}</td>
                    <td>
                        {{ $transaction->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>
                    <td class="text-right">
                        Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">
                        Belum ada data transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
