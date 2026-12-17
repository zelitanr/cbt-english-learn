@extends('layouts.admin')
@section('title', 'Rekap Nilai Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1">Rekap Nilai Siswa</h3>
        <p class="text-muted mb-0">Klik tombol Detail di samping nama siswa untuk melihat seluruh nilai quiz milik siswa tersebut.</p>
    </div>
    <a href="{{ route('admin.rekap.export', request()->query()) }}" class="btn btn-success">
        <i class="bi bi-file-earmark-spreadsheet"></i> Export Excel
    </a>
</div>

{{-- Filter Rekap --}}
<div class="card p-3 mb-4 shadow-sm">
    <form action="{{ route('admin.rekap.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Cari Siswa / NIS</label>
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Nama atau NIS...">
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Semester</label>
            <select name="semester" class="form-select">
                <option value="">Semua Semester</option>
                <option value="ganjil" @selected($semester === 'ganjil')>Ganjil</option>
                <option value="genap" @selected($semester === 'genap')>Genap</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Rombel</label>
            <select name="rombel_id" class="form-select">
                <option value="">Semua Rombel</option>
                @foreach ($rombels as $r)
                    <option value="{{ $r->id }}" @selected((string) $rombelId === (string) $r->id)>
                        {{ $r->nama_rombel }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Rayon</label>
            <input
                type="text"
                name="rayon"
                value="{{ request('rayon') }}"
                class="form-control"
                placeholder="Cari Rayon..."
            >
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Quiz</label>
            <div class="d-flex gap-2">
                <select name="quiz_id" class="form-select">
                    <option value="">Semua Quiz</option>
                    @foreach ($quizzes as $qz)
                        <option value="{{ $qz->id }}" @selected((string) $quizId === (string) $qz->id)>
                            {{ $qz->judul }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel"></i>
                </button>

                <a href="{{ route('admin.rekap.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>
</div>

{{-- Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3 shadow-sm">
            <div class="text-muted small fw-semibold">Total Pengerjaan</div>
            <div class="fs-4 fw-bold">{{ $totalPengerjaan }}</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card p-3 shadow-sm">
            <div class="text-muted small fw-semibold">Rata-rata Nilai</div>
            <div class="fs-4 fw-bold text-primary">{{ $rataRata }} / 100</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card p-3 shadow-sm">
            <div class="text-muted small fw-semibold">Nilai Tertinggi</div>
            <div class="fs-4 fw-bold text-success">{{ $nilaiTertinggi }}</div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card p-3 shadow-sm">
            <div class="text-muted small fw-semibold">Lulus Ambang Batas</div>
            <div class="fs-4 fw-bold">{{ $jumlahLulus }} dari {{ $totalPengerjaan }}</div>
        </div>
    </div>
</div>

{{-- Tabel Rekap Siswa --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">#</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Rombel</th>
                    <th>Rayon</th>
                    <th>Jumlah Quiz</th>
                    <th>Rata-rata Nilai</th>
                    <th>Nilai Tertinggi</th>
                    <th>Status Koreksi</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rekapSiswas as $student)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($rekapSiswas->currentPage() - 1) * $rekapSiswas->perPage() }}
                        </td>

                        <td class="fw-semibold">
                            {{ $student->siswa?->nama_lengkap ?? $student->name }}
                        </td>

                        <td>
                            <code>{{ $student->siswa?->nis ?? $student->nis ?? '-' }}</code>
                        </td>

                        <td>
                            <span class="badge text-bg-light border">
                                {{ $student->siswa?->rombel?->nama_rombel ?? $student->rombel ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge text-bg-info text-dark">
                                {{ $student->siswa?->rayon ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge text-bg-secondary">
                                {{ $student->total_quiz }}x
                            </span>
                        </td>

                        <td>
                            <strong class="text-primary">
                                {{ (int) round((float) $student->rata_nilai) }}
                            </strong>
                        </td>

                        <td>
                            <strong class="text-success">
                                {{ (int) $student->nilai_tertinggi }}
                            </strong>
                        </td>

                        <td>
                            @if ($student->menunggu_koreksi_count > 0)
                                <span class="badge text-bg-warning">
                                    {{ $student->menunggu_koreksi_count }} Menunggu Koreksi
                                </span>
                            @else
                                <span class="badge text-bg-success">Lengkap</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('admin.rekap.siswa', array_filter([
                                'user' => $student->id,
                                'semester' => $semester,
                                'quiz_id' => $quizId
                            ])) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            Belum ada data rekap nilai yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $rekapSiswas->links('pagination::bootstrap-5') }}
</div>
@endsection
