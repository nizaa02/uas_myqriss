@extends('layouts.app')
@section('title', 'Tambah Transaksi - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Tambah Transaksi</h4>
    <p>Masukkan informasi transaksi usaha kamu.</p>
</div>

<div class="activity-card">
    <h5>Form Transaksi</h5>
    <p>Halaman penambahan transaksi berhasil dibuka.</p>
    <a href="{{ route('transactions.index') }}"
        class="btn btn-secondary">
        Kembali
    </a>
</div>

@endsection