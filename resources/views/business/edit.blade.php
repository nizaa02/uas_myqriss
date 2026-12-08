@extends('layouts.app')
@section('title', 'Edit Usaha - Myqriss')
@section('content')

<div class="dashboard-heading mb-4">
    <h4>Edit Usaha</h4>
    <p>Perbarui informasi usaha kamu.</p>
</div>

<div class="activity-card">
    <form action="{{ route('business.update', $business->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Usaha</label>
            <input type="text" name="name" class="form-control"
                value="{{ old('name', $business->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori Usaha</label>
            <input type="text" name="category" class="form-control"
                value="{{ old('category', $business->category) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Usaha</label>
            <textarea name="address" class="form-control">{{ old('address', $business->address) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi Usaha</label>
            <textarea name="description" class="form-control">{{ old('description', $business->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('business.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection