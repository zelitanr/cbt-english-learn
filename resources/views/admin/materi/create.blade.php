@extends('layouts.admin')
@section('title', 'Tambah Materi')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.materi.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Materi</a>
</div>

<div class="card shadow-sm p-4" style="max-width:820px;">
    <h4 class="fw-bold mb-3">Tambah Materi Baru</h4>

    <form action="{{ route('admin.materi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="kategori_id" class="form-label fw-semibold">Kategori</label>
            <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                <option value="">Pilih Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}"
                            data-name="{{ strtolower($k->nama_kategori) }}"
                            @selected(old('kategori_id') == $k->id)>
                        {{ $k->nama_kategori }}
                    </option>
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
            <textarea id="konten" name="konten" rows="10" class="form-control @error('konten') is-invalid @enderror"
                      placeholder="Tuliskan penjelasan materi, rumus, contoh kalimat, dan keterangan waktu..." required>{{ old('konten') }}</textarea>
            @error('konten')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="card bg-light border p-3 mb-4" id="listeningMediaCard">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-headphones me-1 text-primary"></i> Media Materi (Gambar &amp; Audio Listening)</h6>
                <span class="badge text-bg-info text-dark" id="listeningBadge" style="display:none;">Direkomendasikan untuk Listening</span>
            </div>
            <p class="small text-muted mb-3">Unggah gambar pendukung atau file audio agar siswa dapat melihat ilustrasi dan memutar rekaman pada halaman materi.</p>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="gambar" class="form-label small fw-semibold">Upload Gambar (Opsional, maks. 3 MB)</label>
                    <input type="file" id="gambar" name="gambar" class="form-control form-control-sm @error('gambar') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="audio" class="form-label small fw-semibold">Upload Audio Listening (Opsional, MP3/WAV/OGG/M4A maks. 15 MB)</label>
                    <input type="file" id="audio" name="audio" class="form-control form-control-sm @error('audio') is-invalid @enderror" accept="audio/*,.mp3,.wav,.ogg,.m4a,.aac">
                    @error('audio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Materi</button>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('kategori_id');
    const badge = document.getElementById('listeningBadge');
    const card = document.getElementById('listeningMediaCard');

    function toggleListeningHint() {
        const opt = select.options[select.selectedIndex];
        const isListening = opt && opt.dataset.name === 'listening';
        badge.style.display = isListening ? 'inline-block' : 'none';
        card.classList.toggle('border-info', isListening);
    }

    select.addEventListener('change', toggleListeningHint);
    toggleListeningHint();
});
</script>
@endpush
@endsection
