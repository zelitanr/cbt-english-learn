@extends('layouts.admin')
@section('title', 'Detail Quiz: ' . $quiz->judul)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <a href="{{ route('admin.quiz.index') }}" class="text-decoration-none small">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Quiz
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.quiz.edit', $quiz) }}" class="btn btn-sm btn-warning text-white">
            <i class="bi bi-pencil"></i> Edit Quiz
        </a>
        <a href="{{ route('admin.rekap.index', ['quiz_id' => $quiz->id]) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-bar-chart"></i> Lihat Rekap Nilai
        </a>
    </div>
</div>

<div class="card shadow-sm p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
        <div>
            <span class="badge text-bg-primary mb-2">{{ $quiz->kategori?->nama_kategori ?? 'Umum' }}</span>
            <h3 class="fw-bold mb-1">{{ $quiz->judul }}</h3>
            <p class="text-muted mb-0">{{ $quiz->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
        </div>
        <span class="badge text-bg-light border text-capitalize px-3 py-2">Semester {{ $quiz->semester }}</span>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded border">
                <div class="small text-muted">Jumlah Soal</div>
                <div class="fw-bold fs-5">{{ $quiz->jumlah_soal }} Soal</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded border">
                <div class="small text-muted">Durasi</div>
                <div class="fw-bold fs-5">{{ $quiz->durasi }} Menit</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded border">
                <div class="small text-muted">Ambang Batas</div>
                <div class="fw-bold fs-5">Min. {{ $quiz->ambang_batas }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 bg-light rounded border">
                <div class="small text-muted">Kesempatan &amp; Tenggat</div>
                <div class="fw-bold">{{ $quiz->maks_percobaan ?: 'Bebas' }}x</div>
                <div class="small text-muted">{{ $quiz->tenggat ? $quiz->tenggat->format('d M Y') : 'Tanpa tenggat' }}</div>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3">Daftar Soal ({{ count($quiz->daftar_soal ?? []) }} Soal)</h5>

@forelse ($quiz->daftar_soal ?? [] as $index => $soal)
    @php $tipe = $soal['tipe'] ?? 'pilihan_ganda'; @endphp
    <div class="card shadow-sm p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold text-primary">Soal #{{ $index + 1 }}</span>
            <span class="badge {{ $tipe === 'essay' ? 'text-bg-success' : ($tipe === 'matching' ? 'text-bg-warning' : 'text-bg-primary') }}">
                {{ $tipe === 'essay' ? 'Essay' : ($tipe === 'matching' ? 'Mencocokkan (Matching)' : 'Pilihan Ganda') }}
            </span>
        </div>

        <p class="fw-semibold mb-3">{{ $soal['pertanyaan'] ?? '-' }}</p>

        @if ($tipe === 'pilihan_ganda')
            <div class="row g-2 mb-3">
                @foreach (['A', 'B', 'C', 'D'] as $opt)
                    @php $isKey = ($soal['kunci_jawaban'] ?? '') === $opt; @endphp
                    <div class="col-md-6">
                        <div class="p-2 rounded border {{ $isKey ? 'bg-success-subtle border-success fw-semibold' : 'bg-light' }}">
                            <span class="badge {{ $isKey ? 'text-bg-success' : 'text-bg-secondary' }} me-2">{{ $opt }}</span>
                            {{ $soal['pilihan'][$opt] ?? '-' }}
                            @if ($isKey)
                                <i class="bi bi-check-circle-fill text-success float-end"></i>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @elseif ($tipe === 'essay')
            <div class="p-3 bg-light border rounded mb-3">
                <div class="small fw-semibold text-muted mb-1">Acuan / Kata Kunci Jawaban Guru:</div>
                <div>{{ !empty($soal['kata_kunci']) ? $soal['kata_kunci'] : 'Tidak ada acuan khusus (dinilai manual oleh guru).' }}</div>
            </div>
        @elseif ($tipe === 'matching')
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sisi Kiri</th>
                            <th>Pasangan Benar (Sisi Kanan)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($soal['pasangan'] ?? [] as $pair)
                            <tr>
                                <td>{{ $pair['kiri'] ?? '-' }}</td>
                                <td class="fw-semibold text-success">{{ $pair['kanan'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if (!empty($soal['pembahasan']))
            <div class="small text-muted bg-light p-2 rounded">
                <strong>Pembahasan:</strong> {{ $soal['pembahasan'] }}
            </div>
        @endif
    </div>
@empty
    <div class="card p-4 text-center text-muted">Belum ada soal di dalam quiz ini.</div>
@endforelse
@endsection
