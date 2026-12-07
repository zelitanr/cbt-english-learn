@extends('user.user')
@section('title', 'Quiz Bahasa Inggris')

@section('content')
<div class="toolbar" style="margin-bottom:20px;">
    <h1 class="page-title" style="margin:0;">Quiz Bahasa Inggris</h1>

    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        <form action="{{ route('user.quiz.index') }}" method="GET" class="search">
            @if ($kategoriId)
                <input type="hidden" name="kategori" value="{{ $kategoriId }}">
            @endif
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kuis...">
        </form>

        <a href="{{ route('user.quiz.riwayat') }}" class="btn btn-outline">
            <i class="bi bi-clock-history"></i> Lihat Riwayat &amp; Hasil Quiz
        </a>
    </div>
</div>

@if ($kategoris->isNotEmpty())
    <div class="filters" style="margin-bottom:22px;">
        <a href="{{ route('user.quiz.index', $search !== '' ? ['q' => $search] : []) }}"
           class="filter {{ !$kategoriId ? 'active' : '' }}">Semua</a>
        @foreach ($kategoris as $kategori)
            <a href="{{ route('user.quiz.index', array_filter(['kategori' => $kategori->id, 'q' => $search ?: null])) }}"
               class="filter {{ (string) $kategoriId === (string) $kategori->id ? 'active' : '' }}">
                {{ $kategori->nama_kategori }}
            </a>
        @endforeach
    </div>
@endif

@if ($quizzes->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon"><i class="bi bi-search"></i></div>
        <h3>Quiz Tidak Ditemukan</h3>
        <p>Tidak ada quiz yang sesuai dengan kata kunci atau kategori Anda.</p>
        <a href="{{ route('user.quiz.index') }}" class="btn btn-primary">
            <i class="bi bi-arrow-counterclockwise"></i> Lihat Semua Quiz
        </a>
    </div>
@else
    <div class="grid-3">
        @foreach ($quizzes as $quiz)
            <div class="card materi-card">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span class="badge">{{ $quiz->kategori?->nama_kategori ?? 'Umum' }}</span>
                    <span style="font-size:11px;color:var(--muted);text-transform:capitalize;">Semester {{ $quiz->semester }}</span>
                </div>
                <h3>{{ $quiz->judul }}</h3>
                <div class="quiz-meta" style="margin:6px 0 18px;">
                    <span><i class="bi bi-list-check"></i> {{ $quiz->jumlah_soal }} Soal</span>
                    <span><i class="bi bi-clock"></i> {{ $quiz->durasi }} Menit</span>
                </div>
                <a href="{{ route('user.quiz.show', $quiz) }}" class="btn btn-primary btn-block">
                    Lihat Quiz <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endforeach
    </div>

    @if ($quizzes->lastPage() > 1)
        <div class="pager">
            <span>Halaman {{ $quizzes->currentPage() }} dari {{ $quizzes->lastPage() }}</span>
            <div class="pager-btns">
                <a href="{{ $quizzes->previousPageUrl() ?? '#' }}"
                   class="pg {{ $quizzes->onFirstPage() ? 'disabled' : '' }}">
                    <i class="bi bi-chevron-left"></i>
                </a>
                @for ($page = 1; $page <= $quizzes->lastPage(); $page++)
                    <a href="{{ $quizzes->url($page) }}"
                       class="pg {{ $quizzes->currentPage() === $page ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endfor
                <a href="{{ $quizzes->nextPageUrl() ?? '#' }}"
                   class="pg {{ !$quizzes->hasMorePages() ? 'disabled' : '' }}">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>
    @endif
@endif
@endsection
