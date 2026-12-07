@extends('user.user')
@section('title', $materi->judul)

@section('content')
<div class="article">
    <div class="breadcrumb">
        <a href="{{ route('user.materi.index') }}"><i class="bi bi-arrow-left"></i> Daftar Materi</a>
        <span>/</span>
        <span>Materi</span>
        <span>/</span>
        <span>{{ $materi->kategori?->nama_kategori ?? 'Umum' }}</span>
        <span>/</span>
        <strong style="color: var(--text);">{{ $materi->judul }}</strong>
    </div>

    <div class="card" style="padding:28px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
            <div>
                <h1 style="margin:0 0 8px;">{{ $materi->judul }}</h1>
                <div class="byline" style="margin:0;">
                    <span class="badge" style="margin:0 8px 0 0;">{{ $materi->kategori?->nama_kategori ?? 'Umum' }}</span>
                    <span>Ditulis oleh {{ $materi->user?->name ?? 'Guru' }}</span>
                </div>
            </div>
            @if ($isCompleted)
                <span class="badge badge-success" style="font-size:11px;padding:6px 12px;">
                    <i class="bi bi-check-circle-fill"></i> Sudah Dipelajari
                </span>
            @endif
        </div>

        <div class="body" style="padding:20px;background:#f9fafb;">
            {!! nl2br(e($materi->konten)) !!}
        </div>

        <div class="actions">
            <a href="{{ route('user.materi.index') }}" class="btn btn-outline">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Materi
            </a>

            <form action="{{ route('user.materi.complete', $materi) }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle"></i>
                    {{ $isCompleted ? ($nextMateri ? 'Lanjut ke Materi Berikutnya' : 'Selesai Dipelajari') : 'Tandai Selesai & Lanjut' }}
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
