@extends('layouts.admin')
@section('title', 'Tambah Materi')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.materi.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Materi</a>
</div>

<div class="card shadow-sm p-4" style="max-width:820px;">
    <h4 class="fw-bold mb-3">Tambah Materi Baru</h4>

    <form action="{{ route('admin.materi.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="kategori_id" class="form-label fw-semibold">Kategori</label>
            <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                <option value="">Pilih Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
            @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="judul" class="form-label fw-semibold">Judul Materi</label>
            <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror"
                   value="{{ old('judul') }}" placeholder="Contoh: Simple Present Tense" required>
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="konten" class="form-label fw-semibold">Konten / Penjelasan Materi</label>
            <textarea id="konten" name="konten" rows="12" class="form-control @error('konten') is-invalid @enderror"
                      placeholder="Tuliskan penjelasan materi, rumus, contoh kalimat, dan keterangan waktu..." required>{{ old('konten') }}</textarea>
            @error('konten')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Materi</button>
    </form>
</div>
@endsection
