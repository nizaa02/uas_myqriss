@extends('layouts.app')
@section('title', 'Laporan - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Laporan Keuangan</h4>
    <p>Ringkasan keuangan usaha kamu.</p>
</div>

<form action="{{ route('reports.index') }}" method="GET" class="card p-3 mb-4">
    <div class="row g-3 align-items-end">

        <div class="col-md-3">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control"
                value="{{ request('start_date') }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control"
                value="{{ request('end_date') }}">
        </div>

        <div class="col-md-3">
            <label class="form-label">Pilih Bisnis</label>
            <select name="business_id" class="form-select">
                <option value="">Semua Bisnis</option>
                @foreach ($businesses as $business)
                    <option value="{{ $business->id }}"
                        {{ request('business_id') == $business->id ? 'selected' : '' }}>
                        {{ $business->business_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                Reset
            </a>
        </div>
    </div>
</form>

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