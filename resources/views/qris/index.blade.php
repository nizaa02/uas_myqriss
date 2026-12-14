```blade
@extends('layouts.app')
@section('title', 'Kelola QRIS Bisnis - Myqriss')
@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="dashboard-heading mb-4">
        <h4>Kelola QRIS Bisnis</h4>
        <p class="text-muted">
            Kelola QRIS untuk masing-masing bisnis kamu.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Tambah QRIS Bisnis --}}
    <div class="activity-card mb-4">

        <div class="mb-3">
            <h5>Tambah QRIS Bisnis</h5>
            <p class="text-muted mb-0">
                Unggah QRIS asli yang digunakan oleh bisnis kamu.
            </p>
        </div>

        <form action="{{ route('qris.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Pilih Bisnis</label>

                    <select name="business_id" class="form-select" required>
                        <option value="">Pilih Bisnis</option>

                        @foreach($businesses as $business)
                            <option value="{{ $business->id }}"
                                {{ old('business_id') == $business->id ? 'selected' : '' }}>
                                {{ $business->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nama QRIS</label>

                    <input type="text"
                        name="qris_name"
                        class="form-control"
                        value="{{ old('qris_name') }}"
                        placeholder="Contoh: QRIS Toko Utama"
                        required>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Gambar QRIS</label>

                    <input type="file"
                        name="qris_image"
                        class="form-control"
                        accept="image/png,image/jpeg"
                        required>

                    <small class="text-muted">
                        Format gambar yang didukung: PNG dan JPG.
                    </small>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cloud-upload"></i>
                        Simpan QRIS Bisnis
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- Daftar QRIS Bisnis --}}
    <div class="activity-card mb-4">

        <div class="mb-3">
            <h5>QRIS Bisnis Saya</h5>
            <p class="text-muted mb-0">
                Daftar QRIS yang telah disimpan untuk setiap bisnis.
            </p>
        </div>

        <div class="row g-3">

            @forelse($businesses as $business)

                <div class="col-md-6 col-lg-4">

                    <div class="border rounded-3 p-3 h-100">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-shop"></i>
                            {{ $business->name }}
                        </h6>

                        @if($business->qris)

                            <p class="text-muted mb-3">
                                {{ $business->qris->qris_name }}
                            </p>

                            <div class="d-flex flex-column gap-2">

                                <a href="{{ route('qris.edit', $business->qris->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit QRIS
                                </a>

                                <a href="{{ route('qris.download', $business->qris->id) }}"
                                    class="btn btn-sm btn-success">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    Unduh PDF QRIS
                                </a>

                            </div>

                        @else

                            <div class="text-center py-4">
                                <i class="bi bi-qr-code"
                                    style="font-size: 45px; color: #9ca3af;"></i>

                                <p class="text-muted mt-2 mb-0">
                                    QRIS belum tersedia.
                                </p>

                                <small class="text-muted">
                                    Silakan tambahkan QRIS untuk bisnis ini.
                                </small>
                            </div>

                        @endif

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <p class="text-muted">
                        Belum ada bisnis yang terdaftar.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

    {{-- Pembayaran Masuk --}}
    <div class="activity-card">

        <div class="mb-3">
            <h5>Pembayaran Masuk</h5>
            <p class="text-muted mb-0">
                Daftar pembayaran yang berhasil dicatat oleh sistem Myqriss.
            </p>
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>
                    <tr>
                        <th>Bisnis</th>
                        <th>Kode Pembayaran</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $payment)

                        <tr>
                            <td>
                                {{ $payment->business->name ?? '-' }}
                            </td>

                            <td>
                                {{ $payment->payment_code }}
                            </td>

                            <td>
                                Rp{{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    Berhasil
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="text-center text-muted py-4">
                                Belum ada pembayaran masuk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
```