@extends('layouts.admin')
@section('title', 'Edit Siswa')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.siswa.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke Data Siswa</a>
</div>

<div class="card shadow-sm p-4" style="max-width:640px;">
    <h4 class="fw-bold mb-3">Edit Data Siswa</h4>

    <form action="{{ route('admin.siswa.update', $siswa) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $siswa->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="nis" class="form-label fw-semibold">NIS (8 Digit)</label>
                <input type="text" id="nis" name="nis" class="form-control @error('nis') is-invalid @enderror"
                       value="{{ old('nis', $siswa->nis) }}" required>
                @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="rombel" class="form-label fw-semibold">Rombel</label>
                <select id="rombel" name="rombel" class="form-select @error('rombel') is-invalid @enderror" required>
                    <option value="">Pilih Rombel</option>
                    @foreach ($daftarRombel as $r)
                        <option value="{{ $r }}" @selected(old('rombel', $siswa->rombel) === $r)>{{ $r }}</option>
                    @endforeach
                </select>
                @error('rombel')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $siswa->email) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password Baru (Opsional)</label>
            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="Kosongkan jika tidak ingin mengganti password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Perbarui Data Siswa</button>
    </form>
</div>
@endsection
