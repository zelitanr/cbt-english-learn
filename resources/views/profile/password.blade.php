@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'user.user')
@section('title', 'Ubah Password')

@section('content')
<div class="{{ auth()->user()->isAdmin() ? 'mx-auto card p-4 shadow-sm' : 'profile-card card' }}" style="max-width:520px;">
    <div style="margin-bottom:18px;">
        <a href="{{ route('profile.show') }}" style="font-size:12px;color:#3b7bbf;font-weight:600;display:inline-flex;align-items:center;gap:6px;margin-bottom:8px;">
            <i class="bi bi-arrow-left"></i> Kembali ke Profil
        </a>
        <h2 style="font-size:20px;font-weight:700;margin:0 0 4px;">Ubah Password</h2>
        <p style="font-size:12px;color:#6b7280;margin:0;">Gunakan password baru sepanjang 8 sampai 15 karakter.</p>
    </div>

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-field mb-3">
            <label for="current_password" class="form-label">Password Saat Ini</label>
            <input type="password" id="current_password" name="current_password" class="form-control" required>
            @error('current_password')<div class="error-text text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="form-field mb-3">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="8-15 karakter" required>
            @error('password')<div class="error-text text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="form-field mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" required>
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:18px;">
            <a href="{{ route('profile.show') }}" class="btn btn-outline btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Password</button>
        </div>
    </form>
</div>
@endsection
