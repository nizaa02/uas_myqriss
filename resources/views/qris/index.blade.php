@extends('layouts.app')
@section('title', 'QRIS - Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>QRISS Usaha</h4>
    <p>Kelola QRISS untuk masing-masing bisnis kamu.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="activity-card">
    <h5>Upload QRISS</h5>
    <form action="{{ route('qris.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        <div class="mb-3">
            <label class="form-label">Pilih Bisnis</label>

            <select name="business_id" class="form-select" required>
                <option value="">Pilih Bisnis</option>

                @foreach($businesses as $business)
                    <option value="{{ $business->id }}">
                        {{ $business->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama QRISS</label>

            <input type="text"
                    name="qris_name"
                    class="form-control"
                    placeholder="Contoh: QRISS Toko Saya"
                    required>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Gambar QRISS</label>

            <input type="file"
                    name="qris_image"
                    class="form-control"
                    accept="image/png,image/jpeg"
                    required>
        </div>
        
        <button type="sumbit" class="btn btn-primary">
            Simpan QRISS
        </button>
    </form>
</div>

<div class="activity-card mt-4">
    <h5>QRISS Bisnis Saya</h5>

    <div class="row g-3">
        @forelse($businesses as $business)

            <div class="col-md-6">
                <div class="border rounded p-3">
                    <h6>{{ $business->name }}</h6>

                    @if($business->qris)
                        <p>{{ $business->qris->qris_name }}</p>

                        <img
                            src="{{ asset('storage/' . $business->qris->qris_image) }}"
                            alt="QRISS {{ $business->name }}"
                            style="width:200px; max-width:100%;"
                        >
                    @else
                        <p class="text-muted">
                            QRISS belum tersedia.
                        </p>
                    @endif
                </div>
            </div>

        @empty
            <p>Belum ada bisnis yang terdaftar.</p>
        @endforeach
    </div>
</div>

@endsection