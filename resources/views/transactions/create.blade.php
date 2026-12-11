@extends('layouts.app')
@section('title', 'Tambah Transaksi - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Tambah Transaksi</h4>
    <p>Masukkan informasi transaksi usaha kamu.</p>
</div>

<div class="activity-card">
    <h5>Form Transaksi</h5>
    <p>Lengkapi informasi transaksi berikut.</p>

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Pilih Bisnis</label>
            <select name="business_id" class="form-select" required>
                <option value="">-- Pilih Bisnis --</option>
                @foreach($businesses as $business)
                    <option value="{{ $business->id }}"
                        {{ old('business_id') == $business->id ? 'selected' : '' }}>
                        {{ $business->name }}
                    </option>
                @endforeach
            </select>
            @error('business_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Transaksi</label>
            <select name="type" class="form-select" required>
                <option value="">-- Pilih Jenis Transaksi --</option>
                <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>
                    Pemasukan
                </option>
                <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>
                    Pengeluaran
                </option>
            </select>
            @error('type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Transaksi</label>
            <input type="date"
                name="transaction_date"
                class="form-control"
                value="{{ old('transaction_date', date('Y-m-d')) }}"
                required>
            @error('transaction_date')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <input type="text"
                name="description"
                class="form-control"
                placeholder="Masukkan keterangan transaksi"
                value="{{ old('description') }}">
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Nominal (Rp)</label>
            <input type="number"
                name="amount"
                class="form-control"
                placeholder="Contoh: 50000"
                min="1"
                value="{{ old('amount') }}"
                required>
            @error('amount')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Transaksi
            </button>

            <a href="{{ route('transactions.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection