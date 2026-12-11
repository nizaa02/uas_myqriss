@extends('layouts.app')
@section('title', 'Edit QRISS - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>Edit QRISS</h4>
    <p>Ubah informasi QRISS untuk bisnis kamu.</p>
</div>

<div class="activity-card">
    <h5>Form Edit QRISS</h5>

    <form action="{{ route('qris.update', $qris->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Bisnis</label>
            <input type="text"
                class="form-control"
                value="{{ $qris->business->name }}"
                readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama QRISS</label>
            <input type="text"
                name="qris_name"
                class="form-control"
                value="{{ old('qris_name', $qris->qris_name) }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar QRISS Saat Ini</label>
            <div class="mb-2">
                <img src="{{ asset('storage/' . $qris->qris_image) }}"
                    alt="QRISS"
                    width="200"
                    class="img-fluid">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Gambar QRISS</label>
            <input type="file"
                name="qris_image"
                class="form-control"
                accept="image/png,image/jpeg">
            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti gambar.
            </small>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('qris.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection