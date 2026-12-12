@extends('layouts.app')
@section('title', 'Dashboard - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Dashboard</h4>
    <p>Selamat datang di Myqriss! Pantau keuangan usaha kamu di sini.</p>
</div>

<div class="row g-3 dashboardn-cards">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <p>Total Pemasukan</p>
            <h4>Rp{{ number_format($incomeTotal, 0, ',', '.') }}</h4>
            <small>Total seluruh pemasukan</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-graph-down-arrow"></i>
            </div>
            <p>Total Pengeluaran</p>
            <h4>Rp{{ number_format($expenseTotal, 0, ',', '.') }}</h4>
            <small>Total seluruh pengeluaran</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-wallet"></i>
            </div>
            <p>Saldo Usaha</p>
            <h4>Rp{{ number_format($balance, 0, ',', '.') }}</h4>
            <small>Pemasukan dikurangi pengeluaran</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-cash-stack"></i>
            </div>
            <p>Total Modal</p>
            <h4>Rp{{ number_format($totalCapital, 0, ',', '.') }}</h4>
            <small>Total modal yang dimasukkan</small>
        </div>
    </div>
</div>

<div class="activity-card mt-4">
    <h5>Aktivitas Terbaru</h5>

    @forelse($transactions as $transaction)
        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
            <div>
                <strong>{{ $transaction->description ?? 'Transaksi' }}</strong>
                <br>
                <small class="text-muted">
                    {{ $transaction->business->name ?? '-' }}
                    |
                    {{ \Illuminate\Support\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                </small>
            </div>

            <strong class="{{ $transaction->type == 'income' ? 'text-success' : 'text-danger' }}">
                {{ $transaction->type == 'income' ? '+' : '-' }}
                Rp{{ number_format($transaction->amount, 0, ',', '.') }}
            </strong>
        </div>
    @empty
        <p class="mb-1">Belum ada transaksi</p>
        <small>Transaksi usaha kamu akan ditampilkan di sini.</small>
    @endforelse
</div>
@endsection






