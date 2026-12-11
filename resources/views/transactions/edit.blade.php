@extends('layouts.app')
@section('title', 'Edit Transaksi - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Edit Transaksi</h4>
    <p>Ubah informasi transaksi usaha kamu.</p>
</div>

<div class="activity-card">
    <h5>Form Edit Transaksi</h5>
    <p>Perbarui informasi transaksi berikut.</p>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Pilih Bisnis</label>
            <select name="business_id" class="form-select" required>
                @foreach($businesses as $business)
                    <option value="{{ $business->id }}"
                        {{ old('business_id', $transaction->business_id) == $business->id ? 'selected' : '' }}>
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
                <option value="income"
                    {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>
                    Pemasukan
                </option>
                <option value="expense"
                    {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>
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
                value="{{ old('transaction_date', $transaction->transaction_date) }}"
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
                value="{{ old('description', $transaction->description) }}">
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Nominal (Rp)</label>
            <input type="number"
                name="amount"
                class="form-control"
                min="1"
                value="{{ old('amount', $transaction->amount) }}"
                required>
            @error('amount')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection
