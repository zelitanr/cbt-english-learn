@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
<div class="card-icon"><i class="bi bi-key"></i></div>
<h1 class="auth-title">Lupa Password?</h1>
<p class="auth-subtitle">Masukkan email akun EnglishLearn Anda untuk menerima tautan reset password.</p>

@if (session('status'))
    <div style="background:#dcfce7;color:#166534;padding:9px 12px;border-radius:8px;font-size:11px;margin-bottom:14px;">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="form-group">
        <label for="email">Email</label>
        <div class="input-icon @error('email') is-invalid @enderror">
            <i class="bi bi-envelope"></i>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="nama@smkwikrama.sch.id" autofocus>
        </div>
        @error('email')<div class="error-text">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn-primary">Kirim Tautan Reset <i class="bi bi-arrow-right"></i></button>
</form>

<p class="auth-footer">Ingat password Anda? <a href="{{ route('login') }}">Kembali ke Sign In</a></p>
@endsection
