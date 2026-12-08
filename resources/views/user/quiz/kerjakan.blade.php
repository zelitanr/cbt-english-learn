@extends('user.user')
@section('title', 'Kerjakan: ' . $quiz->judul)

@section('content')
<div class="runner-wrap">
    <form id="quizForm" action="{{ route('user.quiz.submit', $quiz) }}" method="POST">
        @csrf

        <div class="runner-bar">
            <strong style="font-size:14px;">{{ $quiz->judul }}</strong>
            <div style="display:flex;align-items:center;gap:12px;">
                <span style="font-size:12px;color:var(--muted);" id="soalCounter">
                    <i class="bi bi-card-checklist"></i> Soal 1 / {{ count($daftarSoal) }}
                </span>
                <span class="timer-chip" id="timerBadge">
                    <i class="bi bi-alarm"></i>
                    <span>Sisa Waktu: <span id="timerDisplay">--:--</span></span>
                </span>
            </div>
        </div>

        @foreach ($daftarSoal as $index => $soal)
            <div class="card question-card question-slide" data-index="{{ $index }}" style="{{ $index === 0 ? '' : 'display:none;' }}">
                <x-category-badge :name="$quiz->kategori?->nama_kategori" fallback="Quiz" />
                <p class="question-text">{{ $soal['pertanyaan'] }}</p>

                <div class="options-list">
                    @foreach (['A', 'B', 'C', 'D'] as $opt)
                        <label class="option-item" data-question="{{ $index }}">
                            <input type="radio"
                                   name="jawaban[{{ $index }}]"
                                   value="{{ $opt }}"
                                   class="answer-radio"
                                   data-question="{{ $index }}"
                                   style="display:none;">
                            <span class="option-letter">{{ $opt }}</span>
                            <span class="option-label">{{ $soal['pilihan'][$opt] ?? '-' }}</span>
                            <i class="bi bi-circle option-check" style="color:var(--muted);"></i>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="runner-nav">
            <button type="button" class="btn btn-outline" id="prevBtn" disabled>
                <i class="bi bi-arrow-left"></i> Sebelumnya
            </button>

            <div style="display:flex;gap:10px;">
                <button type="button" class="btn btn-primary" id="nextBtn">
                    Berikutnya <i class="bi bi-arrow-right"></i>
                </button>
                <button type="button" class="btn btn-success" id="finishBtn">
                    <i class="bi bi-check-circle"></i> Selesaikan Quiz
                </button>
            </div>
        </div>

        <div class="card number-sheet">
            <div class="number-sheet-title">Lembar Nomor Soal</div>
            <div class="number-grid">
                @foreach ($daftarSoal as $index => $soal)
                    <button type="button"
                            class="num-btn {{ $index === 0 ? 'current' : '' }}"
                            data-jump="{{ $index }}">
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>
        </div>
    </form>
</div>

<div class="modal-backdrop" id="confirmModal">
    <div class="modal-box">
        <div class="modal-icon"><i class="bi bi-question-circle"></i></div>
        <h3 style="margin:0 0 8px;font-size:17px;">Kumpulkan Jawaban Quiz?</h3>
        <p style="margin:0;font-size:12px;color:var(--muted);" id="confirmText">
            Apakah kamu yakin ingin menyelesaikan quiz ini?
        </p>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" id="cancelSubmitBtn">Cek Kembali</button>
            <button type="button" class="btn btn-success" id="confirmSubmitBtn">
                <i class="bi bi-check2"></i> Ya, Kumpulkan
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const slides = Array.from(document.querySelectorAll('.question-slide'));
    const total = slides.length;
    let current = 0;

    const counterEl = document.getElementById('soalCounter');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const finishBtn = document.getElementById('finishBtn');
    const jumpBtns = Array.from(document.querySelectorAll('[data-jump]'));
    const modal = document.getElementById('confirmModal');
    const confirmText = document.getElementById('confirmText');
    const cancelSubmitBtn = document.getElementById('cancelSubmitBtn');
    const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');
    const quizForm = document.getElementById('quizForm');

    function showSlide(index) {
        current = index;
        slides.forEach((s, i) => {
            s.style.display = i === current ? '' : 'none';
        });
        counterEl.innerHTML = `<i class="bi bi-card-checklist"></i> Soal ${current + 1} / ${total}`;
        prevBtn.disabled = current === 0;
        nextBtn.style.display = current === total - 1 ? 'none' : 'inline-flex';
        jumpBtns.forEach((btn, i) => {
            btn.classList.toggle('current', i === current);
        });
    }

    prevBtn.addEventListener('click', () => {
        if (current > 0) showSlide(current - 1);
    });

    nextBtn.addEventListener('click', () => {
        if (current < total - 1) showSlide(current + 1);
    });

    jumpBtns.forEach(btn => {
        btn.addEventListener('click', () => showSlide(Number(btn.dataset.jump)));
    });

    document.querySelectorAll('.answer-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            const qIndex = Number(radio.dataset.question);
            const labels = document.querySelectorAll(`.option-item[data-question="${qIndex}"]`);
            labels.forEach(lbl => {
                const inp = lbl.querySelector('input');
                const icon = lbl.querySelector('.option-check');
                const checked = inp.checked;
                lbl.classList.toggle('selected', checked);
                icon.className = checked ? 'bi bi-check-circle-fill option-check' : 'bi bi-circle option-check';
                icon.style.color = checked ? 'var(--primary)' : 'var(--muted)';
            });
            jumpBtns[qIndex].classList.add('answered');
        });
    });

    finishBtn.addEventListener('click', () => {
        const answeredCount = document.querySelectorAll('.answer-radio:checked').length;
        confirmText.textContent = answeredCount < total
            ? `Kamu baru menjawab ${answeredCount} dari ${total} soal. Yakin ingin mengumpulkan sekarang?`
            : 'Semua jawaban sudah terisi. Apakah kamu yakin ingin menyelesaikan quiz ini?';
        modal.classList.add('show');
    });

    cancelSubmitBtn.addEventListener('click', () => modal.classList.remove('show'));
    confirmSubmitBtn.addEventListener('click', () => quizForm.submit());

    // Timer hitung mundur + peringatan 5 menit (300 detik)
    let remaining = {{ (int) $remainingSeconds }};
    const timerDisplay = document.getElementById('timerDisplay');
    const timerBadge = document.getElementById('timerBadge');

    function renderTimer() {
        const mins = Math.floor(remaining / 60);
        const secs = remaining % 60;
        timerDisplay.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
        if (remaining <= 300) {
            timerBadge.classList.add('warning');
        }
    }

    renderTimer();
    const interval = setInterval(() => {
        if (remaining <= 0) {
            clearInterval(interval);
            quizForm.submit();
            return;
        }
        remaining--;
        renderTimer();
    }, 1000);
});
</script>
@endpush
@endsection
