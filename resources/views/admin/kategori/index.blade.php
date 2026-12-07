@extends('layouts.admin')
@section('title', 'Kategori Materi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kategori Materi</h3>
        <p class="text-muted mb-0">Kelola kategori topik pembelajaran Bahasa Inggris.</p>
    </div>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Materi</th>
                    <th>Jumlah Quiz</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $kategori)
                    <tr>
                        <td>{{ $loop->iteration + ($kategoris->currentPage() - 1) * $kategoris->perPage() }}</td>
                        <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                        <td class="text-muted">{{ \Illuminate\Support\Str::limit($kategori->deskripsi ?? '-', 80) }}</td>
                        <td><span class="badge text-bg-primary">{{ $kategori->materis_count }}</span></td>
                        <td><span class="badge text-bg-info">{{ $kategori->quizzes_count }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori ini? Materi dan quiz terkait juga akan terhapus.')">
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
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $kategoris->links('pagination::bootstrap-5') }}</div>
@endsection
