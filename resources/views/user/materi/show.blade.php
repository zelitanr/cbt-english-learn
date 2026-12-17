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
                    <x-category-badge :name="$materi->kategori?->nama_kategori" style="margin:0 8px 0 0;" />
                    <span>Ditulis oleh {{ $materi->user?->name ?? 'Guru' }}</span>
                </div>
            </div>
            @if ($isCompleted)
                <span class="badge badge-success" style="font-size:11px;padding:6px 12px;">
                    <i class="bi bi-check-circle-fill"></i> Sudah Dipelajari
                </span>
            @endif
        </div>

        @if ($materi->gambar || $materi->audio)
            <div style="margin-bottom:18px;display:grid;gap:14px;">
                @if ($materi->gambar)
                    <div style="background:#FFFDF7;border:1px solid var(--border);border-radius:12px;padding:14px;text-align:center;">
                        <img src="{{ asset('storage/' . $materi->gambar) }}" alt="Ilustrasi {{ $materi->judul }}"
                             style="max-width:100%;max-height:360px;border-radius:10px;object-fit:contain;margin:0 auto;">
                    </div>
                @endif

                @if ($materi->audio)
                    <div style="background:#EDF4FC;border:1px solid #A9C5E8;border-radius:12px;padding:14px 16px;">
                        <div style="font-size:12px;font-weight:700;color:#1F3A5F;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                            <i class="bi bi-headphones"></i> Audio Pembelajaran Listening
                        </div>
                        <audio controls style="width:100%;">
                            <source src="{{ asset('storage/' . $materi->audio) }}">
                            Browser Anda tidak mendukung pemutar audio.
                        </audio>
                    </div>
                @endif
            </div>
        @endif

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
