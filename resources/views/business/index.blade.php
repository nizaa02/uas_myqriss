@extends('layouts.app')
@section('title', 'Bisnis Saya - Myqriss')
@section('content')
<div class="dashboard-heading mb-4">
    <h4>Bisnis Saya</h4>
    <p>Kelola informasi usaha anda di Myqriss.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="activity-card mb-4">
    <h5>Tambah Usaha Baru</h5>

    <form action="{{ route('business.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Usaha</label>
            <input type="text" name="name" class="form-control"
                value="{{ old('name') }}"
                placeholder="Masukkan nama usaha" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori Usaha</label>
            <input type="text" name="category" class="form-control"
                value="{{ old('category') }}"
                placeholder="Contoh: Kuliner, Fashion" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Usaha</label>
            <textarea name="address" class="form-control"
                placeholder="Masukkan alamat usaha">{{ old('address') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi Usaha</label>
            <textarea name="description" class="form-control"
                placeholder="Ceritakan tentang usaha kamu">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Usaha
        </button>
    </form>
</div>

<div class="activity-card">
    <h5>Daftar Usaha Saya</h5>

    @forelse($businesses as $business)
        <div class="border rounded p-3 mb-3">
            <h6>{{ $business->name }}</h6>
            <p><strong>Kategori:</strong> {{ $business->category }}</p>
            <p><strong>Alamat:</strong> {{ $business->address ?? '-' }}</p>
            <p><strong>Deskripsi:</strong> {{ $business->description ?? '-' }}</p>
        </div>
    @empty
        <p>Belum ada usaha yang terdaftar.</p>
    @endforelse
</div>
@endsection
