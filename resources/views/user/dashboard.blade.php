@extends('user.user')
@section('title', 'Dashboard')

@section('content')
<div class="welcome">
    <div>
        <h1>Selamat datang, {{ $user->name }}!</h1>
        <div class="meta">
            <i class="bi bi-mortarboard"></i>
            <span>{{ $user->rombel ?? '-' }}</span>
            <span>|</span>
            <span>{{ $user->nis ?? '-' }}</span>
        </div>
    </div>
    <div class="date-chip">
        <i class="bi bi-calendar3"></i>
        <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
    </div>
</div>

<div class="stats">
    <div class="card">
        <div class="stat-head">
            <span>Total Materi</span>
            <span class="stat-icon"><i class="bi bi-book"></i></span>
        </div>
        <div class="stat-value">{{ $totalMateri }} Materi</div>
        <div class="stat-sub">
            <span class="green">● {{ $materiSelesaiCount }} Selesai</span>
            • {{ $materiBelumCount }} Belum dipelajari
        </div>
    </div>

    <div class="card">
        <div class="stat-head">
            <span>Progress Quiz</span>
            <span class="stat-icon"><i class="bi bi-graph-up-arrow"></i></span>
        </div>
        <div class="stat-row">
            <div class="stat-value" style="margin-bottom:0;">{{ $progressQuizPercent }}% Selesai</div>
            <span>{{ $quizDikerjakanCount }} dari {{ $totalQuiz }} Quiz</span>
        </div>
        <div class="progress">
            <span style="width: {{ $progressQuizPercent }}%;"></span>
        </div>
    </div>

    <div class="card">
        <div class="stat-head">
            <span>Hasil Quiz Terakhir</span>
            <span class="stat-icon"><i class="bi bi-star"></i></span>
        </div>
        @if ($hasilTerakhir)
            <div class="stat-value">{{ $hasilTerakhir->nilai }} <small>/ 100</small></div>
            <div class="stat-sub">
                <span class="{{ $hasilTerakhir->isLulus() ? 'green' : '' }}">
                    <i class="bi bi-patch-check"></i> Predikat {{ $hasilTerakhir->predikat() }}
                </span>
            </div>
        @else
            <div class="stat-value">- <small>/ 100</small></div>
            <div class="stat-sub">Belum ada quiz yang dikerjakan</div>
        @endif
    </div>
</div>

<section>
    <div class="section-head">
        <h2>Materi Terbaru</h2>
        <a href="{{ route('user.materi.index') }}">Lihat Semua Materi <i class="bi bi-arrow-right"></i></a>
    </div>

    @if ($materiTerbaru->isEmpty())
        <div class="card empty">Belum ada materi pembelajaran yang tersedia.</div>
    @else
        <div class="grid-2">
            @foreach ($materiTerbaru as $materi)
                @php $done = in_array($materi->id, $completedMateriIds, true); @endphp
                <div class="card materi-card {{ $done ? 'done' : '' }}">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span class="badge">{{ $materi->kategori?->nama_kategori ?? 'Umum' }}</span>
                        @if ($done)
                            <span class="badge badge-success"><i class="bi bi-check-circle"></i> Selesai</span>
                        @endif
                    </div>
                    <h3>{{ $materi->judul }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($materi->konten), 120) }}</p>
                    <a href="{{ route('user.materi.show', $materi) }}" class="btn btn-primary" style="width:fit-content;">
                        Lanjut Belajar <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</section>

<section>
    <div class="section-head">
        <h2>Quiz yang Tersedia</h2>
        <a href="{{ route('user.quiz.riwayat') }}">Riwayat Quiz <i class="bi bi-clock-history"></i></a>
    </div>

    @if ($quizTersedia->isEmpty())
        <div class="card empty">Belum ada quiz yang tersedia saat ini.</div>
    @else
        @foreach ($quizTersedia as $index => $quiz)
            <div class="card quiz-item">
                <div class="quiz-icon"><i class="bi bi-file-earmark-text"></i></div>
                <div class="quiz-info">
                    <h4>{{ $quiz->judul }}</h4>
                    <div class="quiz-meta">
                        <span><i class="bi bi-list-check"></i> {{ $quiz->jumlah_soal }} Soal</span>
                        <span><i class="bi bi-clock"></i> {{ $quiz->durasi }} Menit</span>
                        @if ($quiz->tenggat)
                            <span class="deadline">• Tenggat: {{ $quiz->tenggat->translatedFormat('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('user.quiz.show', $quiz) }}" class="btn {{ $index === 0 ? 'btn-primary' : 'btn-soft' }}">
                    {{ $index === 0 ? 'Kerjakan Sekarang' : 'Kerjakan' }} <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endforeach
    @endif
</section>
@endsection
