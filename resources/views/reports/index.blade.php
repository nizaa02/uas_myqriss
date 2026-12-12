@extends('layouts.app')
@section('title', 'Laporan - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Laporan Keuangan</h4>
    <p>Ringkasan keuangan usaha kamu.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <h6>Total Pemasukan</h6>
            <h4>Rp{{ number_format($incomeTotal, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <h6>Total Pengeluaran</h6>
            <h4>Rp{{ number_format($expenseTotal, 0, ',', '.') }}</h4>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3">
            <h6>Laba / Rugi</h6>
            <h4>Rp{{ number_format($profitLoss, 0, ',', '.') }}</h4>
        </div>
    </div>
</div>

@endsection