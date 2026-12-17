@extends('layouts.admin')
@section('title', 'Detail Hasil Quiz Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <a href="{{ route('admin.rekap.siswa', $hasil->user) }}" class="text-decoration-none small">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Nilai {{ $hasil->user?->siswa?->nama_lengkap ?? $hasil->user?->name }}
    </a>
    <a href="{{ route('admin.rekap.index') }}" class="btn btn-sm btn-outline-secondary">Semua Rekap Nilai</a>
</div>

<div class="card shadow-sm p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <span class="badge text-bg-primary mb-2">{{ $quiz->kategori?->nama_kategori ?? 'Quiz' }}</span>
            <h3 class="fw-bold mb-1">{{ $quiz->judul }}</h3>
            <p class="text-muted mb-2">
                Siswa: <strong>{{ $hasil->user?->siswa?->nama_lengkap ?? $hasil->user?->name }}</strong>
                (NIS: {{ $hasil->user?->siswa?->nis ?? $hasil->user?->nis ?? '-' }}) •
                Rombel: {{ $hasil->user?->siswa?->rombel?->nama_rombel ?? $hasil->user?->rombel ?? '-' }} •
                Rayon: {{ $hasil->user?->siswa?->rayon?->nama_rayon ?? '-' }}
            </p>
            <div class="small text-muted">
                Dikerjakan pada {{ $hasil->created_at->format('d M Y, H:i') }} • Waktu pengerjaan: {{ $hasil->waktu_pengerjaan }} Menit
            </div>
        </div>

        <div class="text-end">
            <div class="display-6 fw-bold text-primary mb-1">{{ $hasil->nilai }}<small class="fs-6 text-muted">/100</small></div>
            @if ($hasil->isMenungguKoreksi())
                <span class="badge text-bg-warning">Menunggu Koreksi Essay</span>
            @else
                <span class="badge {{ $hasil->isLulus() ? 'text-bg-success' : 'text-bg-danger' }}">
                    {{ $hasil->isLulus() ? 'Lulus' : 'Belum Lulus' }} ({{ $hasil->predikat() }})
                </span>
            @endif
        </div>
    </div>

    <div class="d-flex gap-3 mt-3 pt-3 border-top small">
        <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill"></i> {{ $jumlahBenar }} Benar (Otomatis)</span>
        <span class="text-danger fw-semibold"><i class="bi bi-x-circle-fill"></i> {{ $jumlahSalah }} Salah (Otomatis)</span>
        @if ($jumlahEssay > 0)
            <span class="text-warning fw-semibold"><i class="bi bi-pencil-square"></i> {{ $jumlahEssay }} Soal Essay</span>
        @endif
    </div>
</div>

@if ($jumlahEssay > 0)
    <form action="{{ route('admin.rekap.koreksi', $hasil) }}" method="POST">
        @csrf
        @method('PUT')
@endif

@foreach ($reviewItems as $item)
    <div class="card shadow-sm p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold text-primary">Soal #{{ $item['nomor'] }}</span>
            <span class="badge {{ $item['tipe'] === 'essay' ? 'text-bg-info text-dark' : ($item['is_correct'] ? 'text-bg-success' : 'text-bg-danger') }}">
                @if ($item['tipe'] === 'essay')
                    Essay
                @elseif ($item['tipe'] === 'matching')
                    Matching ({{ $item['matched'] }}/{{ $item['total_pairs'] }})
                @else
                    {{ $item['is_correct'] ? 'Benar' : 'Salah' }}
                @endif
            </span>
        </div>

        <p class="fw-semibold mb-3">{{ $item['pertanyaan'] }}</p>

        @if ($item['tipe'] === 'pilihan_ganda')
            <div class="row g-2 mb-2 small">
                <div class="col-md-6">
                    <div class="p-2 rounded border {{ $item['is_correct'] ? 'bg-success-subtle border-success' : 'bg-danger-subtle border-danger' }}">
                        <strong>Jawaban Siswa:</strong>
                        {{ $item['pilihan_siswa'] ? $item['pilihan_siswa'] . ' — ' . $item['teks_siswa'] : 'Tidak dijawab' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-2 rounded border bg-success-subtle border-success">
                        <strong>Kunci Jawaban:</strong> {{ $item['kunci_jawaban'] }} — {{ $item['teks_kunci'] }}
                    </div>
                </div>
            </div>
        @elseif ($item['tipe'] === 'matching')
            <div class="table-responsive mb-2">
                <table class="table table-sm table-bordered mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Sisi Kiri</th>
                            <th>Jawaban Siswa</th>
                            <th>Pasangan Benar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($item['pairs'] as $pair)
                            <tr>
                                <td>{{ $pair['kiri'] }}</td>
                                <td>{{ $pair['kanan_siswa'] }}</td>
                                <td class="fw-semibold">{{ $pair['kanan_benar'] }}</td>
                                <td>
                                    <span class="badge {{ $pair['is_correct'] ? 'text-bg-success' : 'text-bg-danger' }}">
                                        {{ $pair['is_correct'] ? 'Benar' : 'Salah' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif ($item['tipe'] === 'essay')
            <div class="p-3 bg-light border rounded mb-3">
                <div class="small fw-semibold text-muted mb-1">Jawaban Siswa:</div>
                <div>{{ $item['jawaban_essay'] ?: 'Tidak dijawab' }}</div>
            </div>

            @if (!empty($item['kata_kunci']))
                <div class="p-3 bg-success-subtle border border-success rounded mb-3 small">
                    <div class="fw-semibold mb-1">Acuan Jawaban Guru:</div>
                    <div>{{ $item['kata_kunci'] }}</div>
                </div>
            @endif

            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <label for="nilai_essay_{{ $item['index'] }}" class="form-label small fw-bold mb-1">
                        Berikan Nilai Essay (0 - 100)
                    </label>
                    <input type="number"
                           id="nilai_essay_{{ $item['index'] }}"
                           name="nilai_essay[{{ $item['index'] }}]"
                           min="0" max="100"
                           class="form-control @error('nilai_essay.' . $item['index']) is-invalid @enderror"
                           value="{{ old('nilai_essay.' . $item['index'], $item['skor_essay']) }}"
                           required>
                    @error('nilai_essay.' . $item['index'])<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        @endif

        @if (!empty($item['pembahasan']))
            <div class="small text-muted mt-2"><strong>Pembahasan:</strong> {{ $item['pembahasan'] }}</div>
        @endif
    </div>
@endforeach

@if ($jumlahEssay > 0)
        <div class="card shadow-sm p-4 mb-4">
            <div class="mb-3">
                <label for="catatan_guru" class="form-label fw-semibold">Catatan Guru untuk Siswa (Opsional)</label>
                <textarea id="catatan_guru" name="catatan_guru" rows="2" class="form-control"
                          placeholder="Berikan masukan atau evaluasi singkat untuk siswa...">{{ old('catatan_guru', $hasil->catatan_guru) }}</textarea>
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check2-circle"></i> Simpan Penilaian Essay &amp; Hitung Nilai Akhir
                </button>
            </div>
        </div>
    </form>
@endif
@endsection
