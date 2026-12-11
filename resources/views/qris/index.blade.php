@extends('layouts.app')
@section('title', 'QRISS -Myqriss')
@section('content')

<div class="dashboard-heading">
    <h4>QRISS Usaha</h4>
    <p>kelola QRISS untuk masing-masing bisnis kamu.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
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
                <label>Pilih Bisnis</label>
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
                <label>Nama QRISS</label>
                <input type="text"
                        name="qris_name"
                        class="form-control"
                        required>
            </div>

            <div class="mb-3">
                <label>Gambar QRISS</label>
                <input type="file"
                        name="qris_image"
                        class="form-control"
                        accept="image/png,image/jpeg"
                        required>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan QRISS
            </button>
        </form>
</div>

<div class="activity-card mt-4">
    <h5>QRISS Bisnis Saya</h5>

    <div class="row g-3">

    @forelse($businesses as $business)

        <div class="col-md-6">
            <div class="border rounded p-3 d-inline-block"
                style="width: fit-content; max-width: 100%;">
                <h6>{{ $business->name }}</h6>

                @if($business->qris)

                    <p>{{ $business->qris->qris_name }}</p>

                    <button type="button"
                        class="btn p-0 border-0 bg-transparent"
                        onclick="openQrisPreview(this)"
                        data-image="{{ asset('storage/' . $business->qris->qris_image) }}"
                        data-name="{{ $business->qris->qris_name }}">

                        <img src="{{ asset('storage/' . $business->qris->qris_image) }}"
                            alt="QRISS"
                            width="200"
                            class="img-fluid"
                            style="max-width: 200px; cursor: pointer;">
                    </button>

                    <div class="d-flex flex-column gap-2 mt-3">
                        <a href="{{ route('qris.edit', $business->qris->id) }}"
                            class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil-square"></i>
                            Edit QRISS
                        </a>

                        <a href="{{ route('qris.download', $business->qris->id) }}"
                            class="btn btn-sm btn-success">
                            <i class="bi bi-file-earmark-pdf"></i>
                            Unduh PDF QRISS
                        </a>

                @else
                    <p class="text-muted">
                        QRISS belum tersedia.
                    </p>

                @endif
            </div>
        </div>

    @empty
        <p>Belum ada bisnis yang terdaftar.</p>
    @endforelse
    </div>
</div>

<div id="qrisPreview" class="qris-fullscreen">
    <button type="button"
            class="qris-close"
            onclick="closeQrisPreview()">
        &times;
    </button>

    <img id="qrisPreviewImage" src="" alt="QRISS">
</div>

<script>
    function openQrisPreview(button) {
        const imageSrc = button.dataset.image;

        document.getElementById('qrisPreviewImage').src = imageSrc;
        document.getElementById('qrisPreview').style.display = 'flex';
    }

    function closeQrisPreview() {
        document.getElementById('qrisPreview').style.display = 'none';
    }
</script>
@endsection