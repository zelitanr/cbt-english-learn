@extends('layouts.admin')
@section('title', 'Rekap Nilai: ' . ($user->siswa?->nama_lengkap ?? $user->name))

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.rekap.index') }}" class="text-decoration-none small">
        <i class="bi bi-arrow-left"></i> Kembali ke Rekap Nilai
    </a>
</div>

<div class="card shadow-sm p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-1">{{ $user->siswa?->nama_lengkap ?? $user->name }}</h3>
            <div class="d-flex gap-2 flex-wrap small text-muted">
                <span><i class="bi bi-person-vcard"></i> NIS: <strong>{{ $user->siswa?->nis ?? $user->nis ?? '-' }}</strong></span>
                <span>•</span>
                <span><i class="bi bi-diagram-3"></i> Rombel: <strong>{{ $user->siswa?->rombel?->nama_rombel ?? $user->rombel ?? '-' }}</strong></span>
                <span>•</span>
                <span><i class="bi bi-geo-alt"></i> Rayon: <strong>{{ $user->siswa?->rayon?->nama_rayon ?? '-' }}</strong></span>
                <span>•</span>
                <span><i class="bi bi-envelope"></i> {{ $user->email }}</span>
            </div>
        </div>

        <div class="d-flex gap-3">
            <div class="text-center px-3 py-2 bg-light rounded border">
                <div class="small text-muted">Total Quiz</div>
                <div class="fw-bold fs-5">{{ $totalQuizDikerjakan }}</div>
            </div>
            <div class="text-center px-3 py-2 bg-light rounded border">
                <div class="small text-muted">Rata-rata</div>
                <div class="fw-bold fs-5 text-primary">{{ $rataRataSiswa }}</div>
            </div>
            <div class="text-center px-3 py-2 bg-light rounded border">
                <div class="small text-muted">Tertinggi</div>
                <div class="fw-bold fs-5 text-success">{{ $nilaiTertinggiSiswa }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card p-3 mb-3 shadow-sm">
    <form action="{{ route('admin.rekap.siswa', $user) }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Semester</label>
            <select name="semester" class="form-select">
                <option value="">Semua Semester</option>
                <option value="ganjil" @selected($semester === 'ganjil')>Ganjil</option>
                <option value="genap" @selected($semester === 'genap')>Genap</option>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Quiz</label>
            <select name="quiz_id" class="form-select">
                <option value="">Semua Quiz</option>
                @foreach ($quizzes as $qz)
                    <option value="{{ $qz->id }}" @selected((string) $quizId === (string) $qz->id)>{{ $qz->judul }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.rekap.siswa', $user) }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">#</th>
                    <th>Judul Quiz</th>
                    <th>Kategori</th>
                    <th>Semester</th>
                    <th>Nilai</th>
                    <th>Status</th>
                    <th>Durasi</th>
                    <th>Tanggal Pengerjaan</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($hasils as $hasil)
                    <tr>
                        <td>{{ $loop->iteration + ($hasils->currentPage() - 1) * $hasils->perPage() }}</td>
                        <td class="fw-semibold">{{ $hasil->quiz?->judul ?? '-' }}</td>
                        <td><span class="badge text-bg-primary">{{ $hasil->quiz?->kategori?->nama_kategori ?? '-' }}</span></td>
                        <td class="text-capitalize">{{ $hasil->quiz?->semester ?? '-' }}</td>
                        <td>
                            <strong>{{ $hasil->nilai }} / 100</strong>
                            <small class="text-muted d-block">{{ $hasil->predikat() }}</small>
                        </td>
                        <td>
                            @if ($hasil->isMenungguKoreksi())
                                <span class="badge text-bg-warning">Menunggu Koreksi</span>
                            @else
                                <span class="badge {{ $hasil->isLulus() ? 'text-bg-success' : 'text-bg-danger' }}">
                                    {{ $hasil->isLulus() ? 'Lulus' : 'Belum Lulus' }}
                                </span>
                            @endif
                        </td>
                        <td>{{ $hasil->waktu_pengerjaan }} Menit</td>
                        <td class="small text-muted">{{ $hasil->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.rekap.detail', $hasil) }}" class="btn btn-sm {{ $hasil->isMenungguKoreksi() ? 'btn-warning text-white' : 'btn-outline-primary' }}">
                                <i class="bi bi-file-text"></i> {{ $hasil->isMenungguKoreksi() ? 'Koreksi Essay' : 'Detail Jawaban' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Siswa ini belum memiliki riwayat nilai quiz.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $hasils->links('pagination::bootstrap-5') }}</div>
@endsection
