@extends('layouts.app')
@section('title', 'Detail Usaha - Myqriss')
@section('content')

<div class="dashboard-heading mb-4">
    <h4>Detail Usaha</h4>
    <p>Informasi lengkap usaha kamu.</p>
</div>

<div class="activity-card">
    <h5>{{ $business->name }}</h5>
    <hr>
    <p>
        <strong>Nama Usaha:</strong>
        {{ $business->name }}
    </p>
    <p>
        <strong>Kategori:</strong>
        {{ $business->category }}
    </p>
    <p>
        <strong>Alamat:</strong>
        {{ $business->address ?? '- '}}
    </p>
    <p>
        <strong>Deskripsi:</strong>
        {{ $business->description ?? '-' }}
    </p>
    <a href="{{ route('business.index') }}"
        class="btn btn-secondary mt-3">
            Kembali
    </a>
</div>
@endsection