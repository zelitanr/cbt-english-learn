@extends('user.user')
@section('title', 'Dashboard')

@section('banner')
<section class="banner-section" aria-label="Banner Edukasi EnglishLearn">
    <div class="banner-wrapper">
        <div id="dashboardBannerCarousel" class="carousel slide banner-carousel" data-bs-ride="carousel" data-bs-interval="4500">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#dashboardBannerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Banner 1"></button>
                <button type="button" data-bs-target="#dashboardBannerCarousel" data-bs-slide-to="1" aria-label="Banner 2"></button>
                <button type="button" data-bs-target="#dashboardBannerCarousel" data-bs-slide-to="2" aria-label="Banner 3"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('images/banner-1-read-the-past.jpg') }}" class="d-block w-100" alt="Read the Past, Write the Future">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/banner-2-benefits-of-literacy.jpg') }}" class="d-block w-100" alt="Reflect on the Benefits of Literacy">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/banner-3-reading-writing.jpg') }}" class="d-block w-100" alt="Reading and Writing Change Lives">
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#dashboardBannerCarousel" data-bs-slide="prev" aria-label="Banner sebelumnya">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#dashboardBannerCarousel" data-bs-slide="next" aria-label="Banner berikutnya">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="welcome">
    <div>
        <h1>Selamat datang, {{ $user->name }}!</h1>
        <div class="meta">
            <span class="meta-pill"><i class="bi bi-mortarboard-fill"></i> {{ $user->siswa?->rombel?->nama_rombel ?? $user->rombel ?? '-' }}</span>
            <span class="meta-pill"><i class="bi bi-person-badge-fill"></i> NIS: {{ $user->siswa?->nis ?? $user->nis ?? '-' }}</span>
            @if ($user->siswa?->rayon)
                <span class="meta-pill"><i class="bi bi-geo-alt-fill"></i> {{ $user->siswa->rayon->nama_rayon }}</span>
            @endif
        </div>
    </div>
    <div class="date-chip">
        <i class="bi bi-calendar3"></i>
        <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
    </div>
</div>

<div class="stats">
    <div class="card stat-card stat-blue">
        <div class="stat-head">
            <span>Total Materi</span>
            <span class="stat-icon"><i class="bi bi-book-half"></i></span>
        </div>
        <div class="stat-value">{{ $totalMateri }} Materi</div>
        <div class="stat-sub">
            <span class="sage-text"><i class="bi bi-check-circle-fill"></i> {{ $materiSelesaiCount }} Selesai</span>
            <span>• {{ $materiBelumCount }} Belum dipelajari</span>
        </div>
    </div>

    <div class="card stat-card stat-yellow">
        <div class="stat-head">
            <span>Progress Quiz</span>
            <span class="stat-icon stat-icon-yellow"><i class="bi bi-trophy-fill"></i></span>
        </div>
        <div class="stat-row">
            <div class="stat-value" style="margin-bottom:0;">{{ $progressQuizPercent }}% Selesai</div>
            <span class="stat-count-pill">{{ $quizDikerjakanCount }} / {{ $totalQuiz }} Quiz</span>
        </div>
        <div class="progress">
            <span style="width: {{ $progressQuizPercent }}%;"></span>
        </div>
    </div>

    <div class="card stat-card stat-sage">
        <div class="stat-head">
            <span>Hasil Quiz Terakhir</span>
            <span class="stat-icon stat-icon-sage"><i class="bi bi-star-fill"></i></span>
        </div>
        @if ($hasilTerakhir)
            <div class="stat-value">{{ $hasilTerakhir->nilai }} <small>/ 100</small></div>
            <div class="stat-sub">
                @if ($hasilTerakhir->isMenungguKoreksi())
                    <span class="text-warning-dark">
                        <i class="bi bi-hourglass-split"></i> Menunggu Koreksi Guru
                    </span>
                @else
                    <span class="{{ $hasilTerakhir->isLulus() ? 'sage-text' : 'text-warning-dark' }}">
                        <i class="bi bi-patch-check-fill"></i> Predikat {{ $hasilTerakhir->predikat() }}
                    </span>
                @endif
            </div>
        @else
            <div class="stat-value">- <small>/ 100</small></div>
            <div class="stat-sub">Belum ada quiz yang dikerjakan</div>
        @endif
    </div>
</div>

<section class="dashboard-section">
    <div class="section-head">
        <h2><i class="bi bi-journal-bookmark-fill section-title-icon"></i> Materi Terbaru</h2>
        <a href="{{ route('user.materi.index') }}">Lihat Semua Materi <i class="bi bi-arrow-right"></i></a>
    </div>

    @if ($materiTerbaru->isEmpty())
        <div class="card empty">Belum ada materi pembelajaran yang tersedia.</div>
    @else
        <div class="grid-2">
            @foreach ($materiTerbaru as $materi)
                @php $done = in_array($materi->id, $completedMateriIds, true); @endphp
                <div class="card materi-card {{ $done ? 'done' : '' }}">
                    <div class="card-top-badges">
                        <x-category-badge :name="$materi->kategori?->nama_kategori" />
                        @if ($done)
                            <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                        @endif
                    </div>
                    <h3>{{ $materi->judul }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($materi->konten), 120) }}</p>
                    <a href="{{ route('user.materi.show', $materi) }}" class="btn btn-accent" style="width:fit-content;">
                        Lanjut Belajar <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</section>

<section class="dashboard-section">
    <div class="section-head">
        <h2><i class="bi bi-patch-question-fill section-title-icon"></i> Quiz yang Tersedia</h2>
        <a href="{{ route('user.quiz.riwayat') }}">Riwayat Quiz <i class="bi bi-clock-history"></i></a>
    </div>

    @if ($quizTersedia->isEmpty())
        <div class="card empty">Belum ada quiz yang tersedia saat ini.</div>
    @else
        <div class="quiz-list-stack">
            @foreach ($quizTersedia as $quiz)
                @php
                    $quizCat = strtolower(trim((string) ($quiz->kategori?->nama_kategori ?? '')));
                    $quizIconGroup = match ($quizCat) {
                        'grammar', 'reading' => 'icon-cat-blue',
                        'vocabulary', 'writing' => 'icon-cat-yellow',
                        'speaking', 'listening' => 'icon-cat-sage',
                        default => 'icon-cat-blue',
                    };
                @endphp
                <div class="card quiz-item">
                    <div class="quiz-icon {{ $quizIconGroup }}">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                    <div class="quiz-info">
                        <h4>{{ $quiz->judul }}</h4>
                        <div class="quiz-meta">
                            <span><i class="bi bi-list-check"></i> {{ $quiz->jumlah_soal }} Soal</span>
                            <span><i class="bi bi-clock"></i> {{ $quiz->durasi }} Menit</span>
                            @if ($quiz->tenggat)
                                <span class="deadline"><i class="bi bi-calendar-event"></i> Tenggat: {{ $quiz->tenggat->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('user.quiz.show', $quiz) }}" class="btn btn-accent quiz-action-btn">
                        Kerjakan Quiz <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
