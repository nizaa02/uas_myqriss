@extends('layouts.app')
@section('title', 'Dashboard - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Dashboard</h4>
    <p>Selamat datang di Myqriss! Pantau keuangan usaha kamu di sini.</p>
</div>

<div class="row g-3 dashboardn-cards">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <p>Total Pemasukan</p>
            <h4>Rp0</h4>
            <small>Belum ada transaksi</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-graph-down-arrow"></i>
            </div>
            <p>Total Pengeluaran</p>
            <h4>Rp0</h4>
            <small>Belum ada transaksi</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-wallet"></i>
            </div>
            <p>Saldo Usaha</p>
            <h4>Rp0</h4>
            <small>Belum ada transaksi</small>
        </div>
    </div>
</div>

<div class="activity-card mt-4">
    <h5>Aktivitas Terbaru</h5>
    <p>Belum ada transaksi</p>
    <small>Transaksi usaha kamu akan ditampilkan di sini.</small>
</div>

@endsection






