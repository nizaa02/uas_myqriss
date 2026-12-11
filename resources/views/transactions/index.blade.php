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
            <h4>Rp0</h4>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-graph-down-arrow"></i>
            </div>
            <p>Total Pengeluaran</p>
            <h4>Rp0</h4>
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
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada transaksi.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection