@extends('layouts.admin')
@section('title', 'Rekap Nilai Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Rekap Nilai Siswa</h3>
        <p class="text-muted mb-0">Pantau hasil pembelajaran dan nilai quiz siswa berdasarkan semester dan rombel.</p>
    </div>
    <a href="{{ route('admin.rekap.export', request()->query()) }}" class="btn btn-success">
        <i class="bi bi-file-earmark-spreadsheet"></i> Export Excel
    </a>
</div>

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
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Rombel</label>
            <select name="rombel" class="form-select">
                <option value="">Semua Rombel</option>
                @foreach ($daftarRombel as $r)
                    <option value="{{ $r }}" @selected($rombel === $r)>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Quiz</label>
            <select name="quiz_id" class="form-select">
                <option value="">Semua Quiz</option>
                @foreach ($quizzes as $qz)
                    <option value="{{ $qz->id }}" @selected((string) $quizId === (string) $qz->id)>{{ $qz->judul }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.rekap.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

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

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">#</th>
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Rombel</th>
                    <th>Quiz</th>
                    <th>Semester</th>
                    <th>Nilai</th>
                    <th>Status</th>
                    <th>Durasi</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekaps as $rekap)
                    <tr>
                        <td>{{ $loop->iteration + ($rekaps->currentPage() - 1) * $rekaps->perPage() }}</td>
                        <td class="fw-semibold">{{ $rekap->user?->name ?? '-' }}</td>
                        <td><code>{{ $rekap->user?->nis ?? '-' }}</code></td>
                        <td><span class="badge text-bg-light border">{{ $rekap->user?->rombel ?? '-' }}</span></td>
                        <td>
                            <div>{{ $rekap->quiz?->judul ?? '-' }}</div>
                            <small class="text-muted">{{ $rekap->quiz?->kategori?->nama_kategori ?? '-' }}</small>
                        </td>
                        <td class="text-capitalize">{{ $rekap->quiz?->semester ?? '-' }}</td>
                        <td>
                            <strong>{{ $rekap->nilai }}</strong>
                            <small class="text-muted d-block">{{ $rekap->predikat() }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $rekap->isLulus() ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ $rekap->isLulus() ? 'Lulus' : 'Belum Lulus' }}
                            </span>
                        </td>
                        <td>{{ $rekap->waktu_pengerjaan }} Menit</td>
                        <td class="small text-muted">{{ $rekap->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">Belum ada data rekap nilai yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $rekaps->links('pagination::bootstrap-5') }}</div>
@endsection
