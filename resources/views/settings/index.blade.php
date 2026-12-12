@extends('layouts.app')

@section('title', 'Pengaturan Akun - Myqriss')

@section('content')

<div class="dashboard-heading">
    <h4>Pengaturan Akun</h4>
    <p>Kelola informasi akun Myqriss kamu.</p>
</div>

{{-- INFORMASI PROFIL --}}
<div class="activity-card">
    <h5>Informasi Profil</h5>
    <p>Perbarui nama dan email akun kamu.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('settings.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name"
                class="form-control"
                value="{{ old('name', auth()->user()?->name) }}"
                required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                class="form-control"
                value="{{ old('email', auth()->user()?->email) }}"
                required>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i>
            Simpan Perubahan
        </button>
    </form>
</div>


{{-- UBAH PASSWORD --}}
<div class="activity-card mt-4">
    <h5>Ubah Password</h5>
    <p>Perbarui password akun Myqriss kamu.</p>

    <form action="{{ route('settings.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Password Lama</label>
            <input type="password"
                name="current_password"
                class="form-control"
                required>
            @error('current_password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password"
                name="password"
                class="form-control"
                required>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password"
                name="password_confirmation"
                class="form-control"
                required>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-key"></i>
            Simpan Password
        </button>
    </form>
</div>

@endsection
