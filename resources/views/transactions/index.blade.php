@extends('layouts.app')
@section('title', 'Transaksi - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Transaksi</h4>
    <p>Kelola pemasukan dan pengeluaran usaha kamu.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <p>Total Pemasukan</p>
            <h4>Rp{{ number_format($incomeTotal, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-graph-down-arrow"></i>
            </div>
            <p>Total Pengeluaran</p>
            <h4>Rp{{ number_format($expenseTotal, 0, ',', '.') }}</h4>
        </div>
    </div>
</div>

<div class="activity-card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5>Daftar Transaksi</h5>
            <small>Riwayat transaksi usaha kamu.</small>
        </div>

        <a href="{{ route('transactions.create') }}" 
            class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Tambah Transaksi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->transaction_code }}</td>
                        <td>
                            {{ \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                        </td>
                        <td>
                            {{ $transaction->description ?? '-' }}
                            <br>
                            <small class="text-muted">
                                {{ $transaction->business->name ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="{{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                                {{ $transaction->type == 'income' ? '+' : '-' }}
                                Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('transactions.edit', $transaction->id) }}"
                                    class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>
                                <form action="{{ route('transactions.destroy', $transaction->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection