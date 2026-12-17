@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'user.user')
@section('title', 'Edit Profile')

@section('content')
<div class="{{ $user->isAdmin() ? 'mx-auto card p-4 shadow-sm' : 'profile-card card' }}" style="max-width:560px;">
    <div style="margin-bottom:18px;">
        <a href="{{ route('profile.show') }}" style="font-size:12px;color:#3b7bbf;font-weight:600;display:inline-flex;align-items:center;gap:6px;margin-bottom:8px;">
            <i class="bi bi-arrow-left"></i> Kembali ke Profil
        </a>
        <h2 style="font-size:20px;font-weight:700;margin:0 0 4px;">Edit Profile</h2>
        <p style="font-size:12px;color:#6b7280;margin:0;">Perbarui data diri dan foto profil Anda.</p>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-field mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="error-text text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div class="form-field mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="error-text text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        @if ($user->isUser())
            <div class="form-field mb-3">
                <label for="nis" class="form-label">NIS (8 digit)</label>
                <input type="text" id="nis" name="nis" class="form-control" value="{{ old('nis', $user->nis) }}" required>
                @error('nis')<div class="error-text text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="form-field mb-3">
                <label for="rombel_id" class="form-label">Rombel</label>
                <select id="rombel_id" name="rombel_id" class="form-select" required>
                    <option value="">Pilih Rombel</option>
                    @foreach ($rombels as $r)
                        <option value="{{ $r->id }}" @selected((string) old('rombel_id', $user->siswa?->rombel_id) === (string) $r->id)>{{ $r->nama_rombel }}</option>
                    @endforeach
                </select>
                @error('rombel_id')<div class="error-text text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="form-field mb-3">
                <label for="rayon_id" class="form-label">Rayon</label>
                <select id="rayon_id" name="rayon_id" class="form-select">
                    <option value="">Pilih Rayon (Opsional)</option>
                    @foreach ($rayons as $ry)
                        <option value="{{ $ry->id }}" @selected((string) old('rayon_id', $user->siswa?->rayon_id) === (string) $ry->id)>{{ $ry->nama_rayon }}</option>
                    @endforeach
                </select>
                @error('rayon_id')<div class="error-text text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        @endif

        <div class="form-field mb-3">
            <label for="foto_profil" class="form-label">Foto Profil (Opsional, maks. 2MB)</label>
            <input type="file" id="foto_profil" name="foto_profil" class="form-control" accept="image/*" style="padding-top:6px;">
            @error('foto_profil')<div class="error-text text-danger small mt-1">{{ $message }}</div>@enderror
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:18px;">
            <a href="{{ route('profile.show') }}" class="btn btn-outline btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
