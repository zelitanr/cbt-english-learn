@extends('user.user')
@section('title', $quiz->judul)

@section('content')
<div class="quiz-detail-card card">
    <div class="breadcrumb">
        <a href="{{ route('user.quiz.index') }}">Quiz</a>
        <span>/</span>
        <span>{{ $quiz->kategori?->nama_kategori ?? 'Umum' }}</span>
        <span>/</span>
        <strong style="color:var(--text);">{{ $quiz->judul }}</strong>
    </div>

    <x-category-badge :name="$quiz->kategori?->nama_kategori" style="margin-bottom:10px;" />
    <h1 style="font-size:24px;margin:0 0 8px;">{{ $quiz->judul }}</h1>
    <p style="font-size:13px;color:var(--muted);margin:0;">
        {{ $quiz->deskripsi ?: 'Quiz ini menguji pemahaman Anda pada topik ' . ($quiz->kategori?->nama_kategori ?? 'Bahasa Inggris') . '.' }}
    </p>

    <div class="quiz-stats-4">
        <div class="quiz-stat-box">
            <small><i class="bi bi-list-ol"></i> Jumlah Soal</small>
            <strong>{{ $quiz->jumlah_soal }} Soal</strong>
        </div>
        <div class="quiz-stat-box">
            <small><i class="bi bi-clock"></i> Durasi</small>
            <strong>{{ $quiz->durasi }} Menit</strong>
        </div>
        <div class="quiz-stat-box">
            <small><i class="bi bi-bullseye"></i> Ambang Batas</small>
            <strong>Min. Nilai {{ $quiz->ambang_batas }}</strong>
        </div>
        <div class="quiz-stat-box">
            <small><i class="bi bi-arrow-repeat"></i> Kesempatan</small>
            <strong>{{ $quiz->maks_percobaan > 0 ? $quiz->maks_percobaan . ' Kali Pengerjaan' : 'Tidak Dibatasi' }}</strong>
        </div>
    </div>

    <div class="instruction-box">
        <h4><i class="bi bi-info-circle text-primary"></i> Instruksi Pengerjaan</h4>
        <ul class="instruction-list">
            <li><span class="step-num">1</span> Pastikan koneksi internet stabil sebelum menekan tombol mulai pengerjaan.</li>
            <li><span class="step-num">2</span> Waktu hitung mundur akan berjalan otomatis saat kuis dimulai dan tidak dapat dijeda.</li>
            <li><span class="step-num">3</span> Anda dapat meninjau dan mengubah jawaban sebelum waktu pengerjaan berakhir.</li>
            <li><span class="step-num">4</span> Nilai akhir dan pembahasan komprehensif langsung keluar setelah kuis berhasil dikumpulkan.</li>
        </ul>
    </div>

    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
        @if ($isExpired)
            <button type="button" class="btn btn-primary" disabled>
                <i class="bi bi-calendar-x"></i> Tenggat Berakhir
            </button>
        @elseif ($canAttempt)
            <a href="{{ route('user.quiz.kerjakan', $quiz) }}" class="btn btn-primary">
                <i class="bi bi-play-circle"></i> Mulai Quiz
            </a>
        @else
            <button type="button" class="btn btn-primary" disabled>
                <i class="bi bi-lock"></i> Kesempatan Habis
            </button>
        @endif

        <a href="{{ route('user.quiz.index') }}" class="btn btn-outline">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Quiz
        </a>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--border);padding-top:14px;font-size:12px;color:var(--muted);">
        <span>
            <span class="green">●</span>
            Riwayat: Percobaan {{ $attemptsUsed }}
            @if ($quiz->maks_percobaan > 0)
                dari {{ $quiz->maks_percobaan }} digunakan
            @else
                digunakan
            @endif
        </span>
        <span>Target Minimal: {{ $quiz->ambang_batas }}/100</span>
    </div>

    @if ($riwayatQuiz->isNotEmpty())
        <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
            <div style="font-size:12px;font-weight:700;margin-bottom:8px;">Percobaan Sebelumnya:</div>
            <div style="display:grid;gap:8px;">
                @foreach ($riwayatQuiz as $item)
                    <div style="display:flex;justify-content:space-between;align-items:center;background:#f9fafb;padding:8px 12px;border-radius:8px;font-size:12px;">
                        <span>{{ $item->created_at->translatedFormat('d M Y, H:i') }} — Nilai: <strong>{{ $item->nilai }}/100</strong></span>
                        <a href="{{ route('user.quiz.hasil', $item) }}" style="color:var(--primary);font-weight:600;">Lihat Pembahasan →</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
