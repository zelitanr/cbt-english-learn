@extends('layouts.guest')
@section('title', 'Reset Password')

@section('content')
<div class="card-icon"><i class="bi bi-shield-lock"></i></div>
<h1 class="auth-title">Buat Password Baru</h1>
<p class="auth-subtitle">Masukkan password baru (8-15 karakter) untuk akun Anda.</p>

<form method="POST" action="{{ route('password.update.reset') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="form-group">
        <label for="email">Email</label>
        <div class="input-icon @error('email') is-invalid @enderror">
            <i class="bi bi-envelope"></i>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required>
        </div>
        @error('email')<div class="error-text">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="password">Password Baru</label>
        <div class="input-icon @error('password') is-invalid @enderror">
            <i class="bi bi-lock"></i>
            <input type="password" id="password" name="password" placeholder="8-15 karakter" required>
            <button type="button" class="toggle-eye" data-toggle-password="password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        @error('password')<div class="error-text">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Konfirmasi Password</label>
        <div class="input-icon">
            <i class="bi bi-lock-fill"></i>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" required>
            <button type="button" class="toggle-eye" data-toggle-password="password_confirmation">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn-primary">Simpan Password Baru</button>
</form>

<p class="auth-footer"><a href="{{ route('login') }}">Kembali ke Sign In</a></p>
@endsection
