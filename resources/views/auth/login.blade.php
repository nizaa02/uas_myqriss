@extends('layouts.app')
@section('title', 'Login - Myqriss')

@section('content')
<div class="dashboard-heading">
    <h4>Login Myqriss</h4>
    <p>Silakan masuk ke akun Myqriss kamu.</p>
</div>

<div class="activity-card" style="max-width: 600px;">
    <h5>Masuk ke Akun</h5>

    <form action="{{ route('login') }}" method="POST">
        @csrf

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

        <button type="submit" class="btn btn-primary w-100">
            Login
        </button>
    </form>

    <p class="mt-3 text-center">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>
@endsection