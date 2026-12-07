@extends('layouts.admin')
@section('title', 'Tambah Kategori')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.kategori.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Kategori</a>
</div>

<div class="card shadow-sm p-4" style="max-width:600px;">
    <h4 class="fw-bold mb-3">Tambah Kategori Baru</h4>

    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror"
                   value="{{ old('nama_kategori') }}" placeholder="Contoh: Grammar" required>
            @error('nama_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror"
                      placeholder="Penjelasan singkat tentang kategori...">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
    </form>
</div>
@endsection
