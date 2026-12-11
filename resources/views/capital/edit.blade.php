
@extends('layouts.app')

@section('content')

<div class="container">
    <div class="activity-card">

        <h4>Edit Data Modal</h4>
        <p>Perbarui informasi modal usaha kamu.</p>

        <form action="{{ route('capital.update', $capital->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Usaha</label>

                <select name="business_id" class="form-select" required>
                    @foreach($businesses as $business)
                        <option value="{{ $business->id }}"
                            {{ $capital->business_id == $business->id ? 'selected' : '' }}>
                            {{ $business->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Nama Modal</label>
                <input type="text"
                    name="capital_name"
                    class="form-control"
                    value="{{ old('capital_name', $capital->capital_name) }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Jumlah Modal</label>
                <input type="number"
                    name="amount"
                    class="form-control"
                    value="{{ old('amount', $capital->amount) }}"
                    min="1"
                    step="0.01"
                    required>
            </div>

            <div class="mb-3">
                <label>Tanggal Modal</label>
                <input type="date"
                    name="capital_date"
                    class="form-control"
                    value="{{ old('capital_date', $capital->capital_date->format('Y-m-d')) }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="description"
                    class="form-control"
                    maxlength="1000">{{ old('description', $capital->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('capital.index') }}"
                class="btn btn-secondary">
                Batal
            </a>

        </form>
    </div>
</div>

@endsection