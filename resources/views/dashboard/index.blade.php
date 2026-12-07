@extends('layouts.app')
@section('title', 'Dashboard - Myqriss')
@section('content')

<div class="mb-4">
    <h3 class="fw-bold">Dashboard</h3>
    <p class="text-secondary">
        Selamat datang di Myqirss! Pantau keuangan usaha kamu di sini.
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Total Pemasukan</p>
                <h4 class="fw-bold text-success">Rp0</h4>
                <small class="text-secondary">Belum ada transaksi</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Total Pengeluaran</p>
                <h4 class="fw-bold text-danger">Rp0</h4>
                <small class="text-secondary">Belum ada transaksi</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <p class="text-secondary mb-2">Saldo Usaha</p>
                <h4 class="fw-bold" style="color: #318BCB;">Rp0</h4>
                <small class="text-secondary">Belum ada transaksi</sall>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">Aktivitas Terbaru</h5>

        <div class="text-centerpy-5">
            <h6 class="text-secondary">Belum ada transaksi</h6>
            <p class="text-secondary mb-0">
                Transaksi usaha kamu akan ditampilkan di sini.
            </p>
        </div>
    </div>
</div>

@endsection






