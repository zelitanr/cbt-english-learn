@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Dashboard Guru / Admin</h3>
        <p class="text-muted mb-0">Ringkasan materi pembelajaran, data siswa, quiz, dan hasil evaluasi.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.materi.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Materi
        </a>
        <a href="{{ route('admin.quiz.create') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Buat Quiz
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3 shadow-sm">
            <div class="text-muted small fw-semibold mb-1">Total Siswa</div>
            <div class="fs-4 fw-bold">{{ $totalSiswa }}</div>
            <a href="{{ route('admin.siswa.index') }}" class="small text-decoration-none mt-1">Kelola siswa →</a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3 shadow-sm">
            <div class="text-muted small fw-semibold mb-1">Total Materi</div>
            <div class="fs-4 fw-bold">{{ $totalMateri }}</div>
            <div class="small text-muted">{{ $totalKategori }} Kategori</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3 shadow-sm">
            <div class="text-muted small fw-semibold mb-1">Total Quiz</div>
            <div class="fs-4 fw-bold">{{ $totalQuiz }}</div>
            <a href="{{ route('admin.quiz.index') }}" class="small text-decoration-none mt-1">Kelola quiz →</a>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3 shadow-sm">
            <div class="text-muted small fw-semibold mb-1">Pengerjaan Quiz</div>
            <div class="fs-4 fw-bold">{{ $totalPengerjaan }}</div>
            <div class="small text-muted">
                Rata-rata: {{ $rataRataNilai }}
                @if ($menungguKoreksi > 0)
                    • <span class="text-warning fw-semibold">{{ $menungguKoreksi }} butuh koreksi</span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-3 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Nilai Quiz Siswa</h5>
                <a href="{{ route('admin.rekap.index') }}" class="small text-decoration-none">Lihat Rekap →</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Siswa</th>
                            <th>Rombel</th>
                            <th>Quiz Dikerjakan</th>
                            <th>Rata-rata</th>
                            <th width="90">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswaNilaiTerbaru as $student)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $student->siswa?->nama_lengkap ?? $student->name }}</div>
                                    @if ($student->pending_koreksi_count > 0)
                                        <span class="badge text-bg-warning" style="font-size:10px;">
                                            {{ $student->pending_koreksi_count }} Menunggu Koreksi
                                        </span>
                                    @endif
                                </td>
                                <td><span class="badge text-bg-light border">{{ $student->siswa?->rombel?->nama_rombel ?? $student->rombel ?? '-' }}</span></td>
                                <td><span class="badge text-bg-secondary">{{ $student->hasil_quizzes_count }}x</span></td>
                                <td>
                                    <span class="badge text-bg-primary">{{ (int) round((float) $student->hasil_quizzes_avg_nilai) }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.rekap.siswa', $student) }}" class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Belum ada siswa yang mengerjakan quiz.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-3 shadow-sm h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Materi Terbaru</h5>
                <a href="{{ route('admin.materi.index') }}" class="small text-decoration-none">Semua Materi →</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($recentMateri as $m)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $m->judul }}</div>
                            <small class="text-muted">{{ $m->kategori?->nama_kategori ?? 'Umum' }}</small>
                        </div>
                        <a href="{{ route('admin.materi.edit', $m) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted text-center py-3">Belum ada materi.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
