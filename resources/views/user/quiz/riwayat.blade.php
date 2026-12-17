@extends('user.user')
@section('title', 'Riwayat & Hasil Quiz')

@section('content')
<div class="section-head" style="margin-bottom:20px;">
    <div>
        <h1 class="page-title" style="margin:0 0 4px;">Riwayat &amp; Hasil Quiz</h1>
        <p style="margin:0;font-size:12px;color:var(--muted);">Daftar seluruh quiz yang pernah Anda kerjakan beserta nilai dan pembahasannya.</p>
    </div>
    <a href="{{ route('user.quiz.index') }}" class="btn btn-primary">
        <i class="bi bi-file-earmark-text"></i> Daftar Quiz
    </a>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Quiz</th>
                    <th>Kategori</th>
                    <th>Nilai</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayats as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($riwayats->currentPage() - 1) * $riwayats->perPage() }}</td>
                        <td><strong>{{ $item->quiz?->judul ?? '-' }}</strong></td>
                        <td><x-category-badge :name="$item->quiz?->kategori?->nama_kategori" fallback="-" style="margin:0;" /></td>
                        <td><strong>{{ $item->nilai }} / 100</strong> <small style="color:var(--muted);">({{ $item->predikat() }})</small></td>
                        <td>
                            @if ($item->isMenungguKoreksi())
                                <span class="badge badge-warning" style="margin:0;">Menunggu Koreksi</span>
                            @else
                                <span class="badge {{ $item->isLulus() ? 'badge-success' : 'badge-danger' }}" style="margin:0;">
                                    {{ $item->isLulus() ? 'Lulus' : 'Belum Lulus' }}
                                </span>
                            @endif
                        </td>
                        <td>{{ $item->waktu_pengerjaan }} Menit</td>
                        <td>{{ $item->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('user.quiz.hasil', $item) }}" class="btn btn-soft" style="height:30px;padding:0 12px;">
                                Pembahasan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty">Belum ada riwayat pengerjaan quiz.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($riwayats->lastPage() > 1)
    <div class="pager">
        <span>Halaman {{ $riwayats->currentPage() }} dari {{ $riwayats->lastPage() }}</span>
        <div class="pager-btns">
            <a href="{{ $riwayats->previousPageUrl() ?? '#' }}" class="pg {{ $riwayats->onFirstPage() ? 'disabled' : '' }}">
                <i class="bi bi-chevron-left"></i>
            </a>
            @for ($page = 1; $page <= $riwayats->lastPage(); $page++)
                <a href="{{ $riwayats->url($page) }}" class="pg {{ $riwayats->currentPage() === $page ? 'active' : '' }}">{{ $page }}</a>
            @endfor
            <a href="{{ $riwayats->nextPageUrl() ?? '#' }}" class="pg {{ !$riwayats->hasMorePages() ? 'disabled' : '' }}">
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    </div>
@endif
@endsection
