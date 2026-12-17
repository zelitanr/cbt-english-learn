
@extends('layouts.admin')
@section('title', 'Edit Siswa')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.siswa.index') }}" class="text-decoration-none small">
        <i class="bi bi-arrow-left"></i> Kembali ke Data Siswa
    </a>
</div>

<div class="card shadow-sm p-4" style="max-width:720px;">
    <h4 class="fw-bold mb-3">Edit Data Siswa</h4>

    <form action="{{ route('admin.siswa.update', $siswa) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $siswa->siswa?->nama_lengkap ?? $siswa->name) }}"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="nis" class="form-label fw-semibold">NIS (8 Digit)</label>
                <input type="text" id="nis" name="nis"
                       class="form-control @error('nis') is-invalid @enderror"
                       value="{{ old('nis', $siswa->siswa?->nis ?? $siswa->nis) }}"
                       required>
                @error('nis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="rombel_id" class="form-label fw-semibold">Rombel</label>
                <select id="rombel_id" name="rombel_id"
                        class="form-select @error('rombel_id') is-invalid @enderror"
                        required>
                    <option value="">Pilih Rombel</option>
                    @foreach ($rombels as $r)
                        <option value="{{ $r->id }}"
                            @selected((string) old('rombel_id', $siswa->siswa?->rombel_id) === (string) $r->id)>
                            {{ $r->nama_rombel }}
                        </option>
                    @endforeach
                </select>
                @error('rombel_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="rayon" class="form-label fw-semibold">Rayon</label>
                <input type="text" id="rayon" name="rayon"
                       class="form-control @error('rayon') is-invalid @enderror"
                       value="{{ old('rayon', $siswa->siswa?->rayon) }}"
                       placeholder="Contoh: Cisarua 6">
                @error('rayon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin"
                        class="form-select @error('jenis_kelamin') is-invalid @enderror">
                    <option value="">Pilih (Opsional)</option>
                    <option value="L"
                        @selected(old('jenis_kelamin', $siswa->siswa?->jenis_kelamin) === 'L')>
                        Laki-laki
                    </option>
                    <option value="P"
                        @selected(old('jenis_kelamin', $siswa->siswa?->jenis_kelamin) === 'P')>
                        Perempuan
                    </option>
                </select>
                @error('jenis_kelamin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="no_hp" class="form-label fw-semibold">No. HP (Opsional)</label>
                <input type="text" id="no_hp" name="no_hp"
                       class="form-control @error('no_hp') is-invalid @enderror"
                       value="{{ old('no_hp', $siswa->siswa?->no_hp) }}">
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $siswa->email) }}"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label fw-semibold">Alamat (Opsional)</label>
            <textarea id="alamat" name="alamat" rows="2"
                      class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $siswa->siswa?->alamat) }}</textarea>
            @error('alamat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password Baru (Opsional)</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Kosongkan jika tidak ingin mengganti password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Perbarui Data Siswa</button>
    </form>
</div>
@endsection
