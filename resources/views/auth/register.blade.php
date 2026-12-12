@extends('layouts.app')
@section('title', 'Daftar Akun - Myqriss')

@section('content')
<div class="dashboard-heading">
    <h4>Daftar Akun Myqriss</h4>
    <p>Buat akun untuk mulai menggunakan Myqriss.</p>
</div>

<div class="activity-card" style="max-width: 600px;">
    <h5>Registrasi Pengguna</h5>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name"
                class="form-control"
                value="{{ old('name') }}" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                class="form-control"
                value="{{ old('email') }}" required>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                class="form-control" required>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password"
                name="password_confirmation"
                class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Daftar Sekarang
        </button>
    </form>

    <p class="mt-3 text-center">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </p>
</div>
@endsection
