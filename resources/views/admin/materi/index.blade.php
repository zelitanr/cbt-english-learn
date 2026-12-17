@extends('layouts.admin')
@section('title', 'Kelola Materi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kelola Materi Bahasa Inggris</h3>
        <p class="text-muted mb-0">Tambah, ubah, dan hapus materi pembelajaran untuk siswa.</p>
    </div>
    <a href="{{ route('admin.materi.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Materi
    </a>
</div>

<div class="card p-3 mb-3 shadow-sm">
    <form action="{{ route('admin.materi.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari judul materi...">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected((string) $kategoriId === (string) $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Filter</button>
            <a href="{{ route('admin.materi.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">#</th>
                    <th>Judul Materi</th>
                    <th>Kategori</th>
                    <th>Pembuat</th>
                    <th>Diperbarui</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($materis as $materi)
                    <tr>
                        <td>{{ $loop->iteration + ($materis->currentPage() - 1) * $materis->perPage() }}</td>
                        <td>
                            <div class="fw-semibold">
                                {{ $materi->judul }}
                                @if ($materi->gambar)
                                    <span class="badge text-bg-light border ms-1" title="Memiliki gambar"><i class="bi bi-image"></i></span>
                                @endif
                                @if ($materi->audio)
                                    <span class="badge text-bg-info text-dark ms-1" title="Memiliki audio"><i class="bi bi-volume-up"></i></span>
                                @endif
                            </div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($materi->konten), 70) }}</small>
                        </td>
                        <td><span class="badge text-bg-primary">{{ $materi->kategori?->nama_kategori ?? '-' }}</span></td>
                        <td>{{ $materi->user?->name ?? '-' }}</td>
                        <td class="text-muted small">{{ $materi->updated_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.materi.edit', $materi) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.materi.destroy', $materi) }}" method="POST"
                                      onsubmit="return confirm('Hapus materi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada materi pembelajaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $materis->links('pagination::bootstrap-5') }}</div>
@endsection
