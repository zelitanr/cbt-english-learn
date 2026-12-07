@extends('user.user')
@section('title', 'Materi Bahasa Inggris')

@section('content')
<h1 class="page-title">Materi Bahasa Inggris</h1>

<div class="toolbar">
    <form action="{{ route('user.materi.index') }}" method="GET" class="search">
        @if ($kategoriId)
            <input type="hidden" name="kategori" value="{{ $kategoriId }}">
        @endif
        <i class="bi bi-search"></i>
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul materi...">
    </form>

    <div class="filters">
        <a href="{{ route('user.materi.index', $search !== '' ? ['q' => $search] : []) }}"
           class="filter {{ !$kategoriId ? 'active' : '' }}">
            Semua
        </a>
        @foreach ($kategoris as $kategori)
            <a href="{{ route('user.materi.index', array_filter(['kategori' => $kategori->id, 'q' => $search ?: null])) }}"
               class="filter {{ (string) $kategoriId === (string) $kategori->id ? 'active' : '' }}">
                {{ $kategori->nama_kategori }}
            </a>
        @endforeach
    </div>
</div>

@if ($materis->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon"><i class="bi bi-search"></i></div>
        <h3>Materi Tidak Ditemukan</h3>
        <p>Tidak ada materi yang sesuai dengan kata kunci atau kategori yang dipilih.</p>
        <a href="{{ route('user.materi.index') }}" class="btn btn-primary">
            <i class="bi bi-arrow-counterclockwise"></i> Lihat Semua Materi
        </a>
    </div>
@else
    <div class="grid-3">
        @foreach ($materis as $materi)
            @php $done = in_array($materi->id, $completedMateriIds, true); @endphp
            <div class="card materi-card {{ $done ? 'done' : '' }}">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span class="badge">{{ $materi->kategori?->nama_kategori ?? 'Umum' }}</span>
                    @if ($done)
                        <span class="badge badge-success"><i class="bi bi-check-circle"></i> Selesai</span>
                    @endif
                </div>
                <h3>{{ $materi->judul }}</h3>
                <p>{{ \Illuminate\Support\Str::limit(strip_tags($materi->konten), 115) }}</p>
                <a href="{{ route('user.materi.show', $materi) }}" class="btn btn-primary btn-block">
                    Pelajari
                </a>
            </div>
        @endforeach
    </div>

    @if ($materis->lastPage() > 1)
        <div class="pager">
            <span>Halaman {{ $materis->currentPage() }} dari {{ $materis->lastPage() }}</span>
            <div class="pager-btns">
                <a href="{{ $materis->previousPageUrl() ?? '#' }}"
                   class="pg {{ $materis->onFirstPage() ? 'disabled' : '' }}">
                    <i class="bi bi-chevron-left"></i>
                </a>
                @for ($page = 1; $page <= $materis->lastPage(); $page++)
                    <a href="{{ $materis->url($page) }}"
                       class="pg {{ $materis->currentPage() === $page ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endfor
                <a href="{{ $materis->nextPageUrl() ?? '#' }}"
                   class="pg {{ !$materis->hasMorePages() ? 'disabled' : '' }}">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>
    @endif
@endif
@endsection
