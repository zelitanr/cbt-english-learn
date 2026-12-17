@extends('layouts.admin')
@section('title', 'Kelola Quiz')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kelola Quiz Bahasa Inggris</h3>
        <p class="text-muted mb-0">Buat dan kelola soal quiz beserta kunci jawaban dan pembahasannya.</p>
    </div>
    <a href="{{ route('admin.quiz.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Buat Quiz Baru
    </a>
</div>

<div class="card p-3 mb-3 shadow-sm">
    <form action="{{ route('admin.quiz.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari judul quiz...">
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected((string) $kategoriId === (string) $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="semester" class="form-select">
                <option value="">Semua Semester</option>
                <option value="ganjil" @selected($semester === 'ganjil')>Ganjil</option>
                <option value="genap" @selected($semester === 'genap')>Genap</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Filter</button>
            <a href="{{ route('admin.quiz.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">#</th>
                    <th>Judul Quiz</th>
                    <th>Kategori</th>
                    <th>Semester</th>
                    <th>Soal & Durasi</th>
                    <th>Pengerjaan</th>
                    <th width="210">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($quizzes as $quiz)
                    <tr>
                        <td>{{ $loop->iteration + ($quizzes->currentPage() - 1) * $quizzes->perPage() }}</td>
                        <td>
                            <div class="fw-semibold">{{ $quiz->judul }}</div>
                            <small class="text-muted">Min. Nilai: {{ $quiz->ambang_batas }} | Kesempatan: {{ $quiz->maks_percobaan ?: 'Bebas' }}</small>
                        </td>
                        <td><span class="badge text-bg-primary">{{ $quiz->kategori?->nama_kategori ?? '-' }}</span></td>
                        <td class="text-capitalize">{{ $quiz->semester }}</td>
                        <td>{{ $quiz->jumlah_soal }} Soal / {{ $quiz->durasi }} Menit</td>
                        <td><span class="badge text-bg-secondary">{{ $quiz->hasil_quizzes_count }}x</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.quiz.show', $quiz) }}" class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('admin.quiz.edit', $quiz) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.quiz.destroy', $quiz) }}" method="POST"
                                      onsubmit="return confirm('Hapus quiz ini? Semua hasil pengerjaan siswa pada quiz ini juga akan terhapus.')">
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
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data quiz.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $quizzes->links('pagination::bootstrap-5') }}</div>
@endsection
