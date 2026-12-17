@extends('user.user')
@section('title', 'Hasil Evaluasi Quiz')

@section('content')
<div class="result-wrap">
    <div class="breadcrumb">
        <a href="{{ route('user.quiz.index') }}">Quiz</a>
        <span>/</span>
        <span>Hasil Evaluasi Quiz</span>
    </div>

    <div class="card result-hero">
        <div class="result-top">
            <div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px;">
                    <h1 style="font-size:20px;margin:0;">Hasil Quiz</h1>
                    @if ($hasil->isMenungguKoreksi())
                        <span class="badge badge-warning" style="margin:0;">
                            <i class="bi bi-hourglass-split"></i> Menunggu Koreksi Guru
                        </span>
                    @else
                        <span class="badge {{ $hasil->isLulus() ? 'badge-success' : 'badge-danger' }}" style="margin:0;">
                            <i class="bi {{ $hasil->isLulus() ? 'bi-check-circle' : 'bi-x-circle' }}"></i>
                            {{ $hasil->isLulus() ? 'Lulus' : 'Belum Lulus' }} (Predikat {{ $hasil->predikat() }})
                        </span>
                    @endif
                </div>
                <div style="font-size:12px;color:var(--muted);">
                    {{ $quiz->judul }} • {{ $hasil->created_at->translatedFormat('d F Y') }} • {{ $hasil->waktu_pengerjaan }} Menit
                </div>
            </div>

            <div class="result-score">
                {{ $hasil->nilai }}<small>/100</small>
            </div>
        </div>

        @if ($hasil->catatan_guru)
            <div style="margin-top:14px;padding:10px 14px;background:#EDF4FC;border-left:4px solid #A9C5E8;border-radius:8px;font-size:12.5px;">
                <strong>Catatan Guru:</strong> {{ $hasil->catatan_guru }}
            </div>
        @endif

        <div class="result-bottom">
            <div class="result-metrics">
                <span style="color:var(--success);font-weight:600;"><i class="bi bi-check-circle-fill"></i> {{ $jumlahBenar }} Benar</span>
                <span style="color:var(--danger);font-weight:600;"><i class="bi bi-x-circle-fill"></i> {{ $jumlahSalah }} Salah</span>
                @if ($jumlahEssay > 0)
                    <span style="color:var(--warning);font-weight:600;"><i class="bi bi-pencil-square"></i> {{ $jumlahEssay }} Essay</span>
                @endif
                <span style="color:var(--muted);"><i class="bi bi-list-ol"></i> {{ $totalSoal }} Total Soal</span>
            </div>

            <div style="display:flex;gap:8px;">
                <a href="{{ route('user.dashboard') }}" class="btn btn-outline">
                    <i class="bi bi-arrow-left"></i> Dashboard
                </a>
                <a href="{{ route('user.quiz.index') }}" class="btn btn-primary">
                    Quiz Lainnya <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="review-head">
        <h2 style="font-size:15px;margin:0;"><i class="bi bi-journal-check text-primary"></i> Review &amp; Pembahasan Jawaban</h2>
        <div class="filters">
            @if ($jumlahSalah > 0)
                <button type="button" class="filter active" data-filter="wrong">Perlu Evaluasi ({{ $jumlahSalah }})</button>
                <button type="button" class="filter" data-filter="all">Semua ({{ $totalSoal }})</button>
            @else
                <button type="button" class="filter active" data-filter="all">Semua ({{ $totalSoal }})</button>
            @endif
        </div>
    </div>

    <div id="reviewList">
        @foreach ($reviewItems as $item)
            @php
                $statusAttr = $item['is_correct'] === true ? 'correct' : ($item['is_correct'] === false ? 'wrong' : 'essay');
            @endphp
            <div class="card review-card" data-status="{{ $statusAttr }}">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;gap:8px;flex-wrap:wrap;">
                    <x-category-badge
                        :name="$quiz->kategori?->nama_kategori"
                        fallback="QUIZ"
                        :label="str_pad((string) $item['nomor'], 2, '0', STR_PAD_LEFT) . ' ' . strtoupper($quiz->kategori?->nama_kategori ?? 'QUIZ')"
                        style="margin:0;"
                    />

                    @if ($item['tipe'] === 'essay')
                        @if ($item['skor_essay'] !== null)
                            <span class="badge badge-success" style="margin:0;">
                                <i class="bi bi-award"></i> Nilai Essay: {{ $item['skor_essay'] }}/100
                            </span>
                        @else
                            <span class="badge badge-warning" style="margin:0;">
                                <i class="bi bi-hourglass-split"></i> Menunggu Koreksi Guru
                            </span>
                        @endif
                    @else
                        <span class="badge {{ $item['is_correct'] ? 'badge-success' : 'badge-danger' }}" style="margin:0;">
                            <i class="bi {{ $item['is_correct'] ? 'bi-check-circle' : 'bi-x-circle' }}"></i>
                            {{ $item['is_correct'] ? 'Benar' : 'Salah' }}
                        </span>
                    @endif
                </div>

                <div style="font-weight:600;font-size:14px;margin-bottom:10px;">{{ $item['pertanyaan'] }}</div>

                @if ($item['tipe'] === 'essay')
                    <div style="background:#FFFDF7;border:1px solid var(--border);border-radius:8px;padding:10px 12px;margin-bottom:10px;font-size:12.5px;">
                        <strong style="display:block;margin-bottom:4px;color:var(--muted);">Jawaban Anda:</strong>
                        {{ $item['jawaban_essay'] ?: 'Tidak dijawab' }}
                    </div>
                    @if (!empty($item['kata_kunci']))
                        <div style="background:#EAF4EE;border:1px solid #B7CFC2;border-radius:8px;padding:10px 12px;margin-bottom:10px;font-size:12.5px;">
                            <strong style="display:block;margin-bottom:4px;color:#204233;">Acuan Jawaban:</strong>
                            {{ $item['kata_kunci'] }}
                        </div>
                    @endif
                @elseif ($item['tipe'] === 'matching')
                    <div style="display:grid;gap:6px;margin-bottom:10px;font-size:12px;">
                        @foreach ($item['pairs'] as $pair)
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;padding:8px 10px;border-radius:8px;background:{{ $pair['is_correct'] ? '#EAF4EE' : '#FBE9E9' }};">
                                <span><strong>{{ $pair['kiri'] }}</strong> → Jawabanmu: <strong>{{ $pair['kanan_siswa'] }}</strong></span>
                                <span>Kunci: <strong>{{ $pair['kanan_benar'] }}</strong></span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="review-answers">
                        <span class="answer-pill {{ $item['is_correct'] ? 'correct' : 'wrong' }}">
                            Kamu: {{ $item['pilihan_siswa'] ? 'Pilihan ' . $item['pilihan_siswa'] . ' — ' . $item['teks_siswa'] : 'Tidak dijawab' }}
                        </span>
                        <span class="answer-pill correct">
                            <i class="bi bi-check2"></i> Kunci: Pilihan {{ $item['kunci_jawaban'] }} — {{ $item['teks_kunci'] }}
                        </span>
                    </div>
                @endif

                <div class="explanation-box">
                    <strong>Pembahasan:</strong> {{ $item['pembahasan'] }}
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('[data-filter]');
    const cards = document.querySelectorAll('.review-card');

    function applyFilter(mode) {
        cards.forEach(card => {
            if (mode === 'all') {
                card.style.display = '';
            } else {
                card.style.display = card.dataset.status === 'wrong' ? '' : 'none';
            }
        });
    }

    const activeBtn = document.querySelector('[data-filter].active');
    if (activeBtn) {
        applyFilter(activeBtn.dataset.filter);
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            applyFilter(btn.dataset.filter);
        });
    });
});
</script>
@endpush
@endsection
