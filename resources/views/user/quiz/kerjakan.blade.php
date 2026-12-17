@extends('user.user')
@section('title', 'Kerjakan: ' . $quiz->judul)

@section('content')
<div class="runner-wrap">
    <form id="quizForm" action="{{ route('user.quiz.submit', $quiz) }}" method="POST">
        @csrf
        <input type="hidden" name="attempt_token" value="{{ $attemptToken }}">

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
            @php $tipe = $soal['tipe'] ?? 'pilihan_ganda'; @endphp
            <div class="card question-card question-slide" data-index="{{ $index }}" data-type="{{ $tipe }}" style="{{ $index === 0 ? '' : 'display:none;' }}">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px;">
                    <x-category-badge :name="$quiz->kategori?->nama_kategori" fallback="Quiz" style="margin:0;" />
                    <span class="badge badge-warning" style="margin:0;">
                        {{ $tipe === 'essay' ? 'Essay' : ($tipe === 'matching' ? 'Mencocokkan' : 'Pilihan Ganda') }}
                    </span>
                </div>

                <p class="question-text">{{ $soal['pertanyaan'] }}</p>

                @if ($tipe === 'pilihan_ganda')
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
                @elseif ($tipe === 'essay')
                    <div class="form-field" style="margin-bottom:0;">
                        <label for="essay_{{ $index }}">Jawaban Essay Anda</label>
                        <textarea id="essay_{{ $index }}"
                                  name="jawaban[{{ $index }}]"
                                  rows="5"
                                  class="essay-input"
                                  data-question="{{ $index }}"
                                  placeholder="Tuliskan jawaban Anda dengan jelas dan lengkap..."
                                  style="width:100%;padding:12px;border:1px solid var(--border);border-radius:10px;font:inherit;font-size:13px;outline:none;resize:vertical;"></textarea>
                    </div>
                @elseif ($tipe === 'matching')
                    <div style="display:grid;gap:10px;">
                        @foreach ($soal['pasangan'] ?? [] as $pIdx => $pair)
                            <div style="display:grid;grid-template-columns:1fr auto 1fr;gap:10px;align-items:center;background:#FFFDF7;border:1px solid var(--border);padding:10px 12px;border-radius:10px;">
                                <div style="font-weight:600;font-size:13px;">{{ $pair['kiri'] ?? '-' }}</div>
                                <i class="bi bi-arrow-right" style="color:var(--primary);"></i>
                                <select name="jawaban[{{ $index }}][{{ $pIdx }}]"
                                        class="matching-select"
                                        data-question="{{ $index }}"
                                        style="height:36px;padding:0 10px;border:1px solid var(--border);border-radius:8px;background:#fff;font:inherit;font-size:12.5px;">
                                    <option value="">-- Pilih Pasangan --</option>
                                    @foreach ($matchingOptions[$index] ?? [] as $optText)
                                        <option value="{{ $optText }}">{{ $optText }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                @endif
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
    let isSubmitting = false;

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

    function isQuestionAnswered(slide) {
        const type = slide.dataset.type;
        if (type === 'pilihan_ganda') {
            return slide.querySelector('.answer-radio:checked') !== null;
        }
        if (type === 'essay') {
            const ta = slide.querySelector('.essay-input');
            return ta && ta.value.trim().length > 0;
        }
        if (type === 'matching') {
            const selects = Array.from(slide.querySelectorAll('.matching-select'));
            return selects.length > 0 && selects.every(sel => sel.value.trim() !== '');
        }
        return false;
    }

    function updateAnsweredIndicator(qIndex) {
        const slide = slides[qIndex];
        if (!slide || !jumpBtns[qIndex]) return;
        jumpBtns[qIndex].classList.toggle('answered', isQuestionAnswered(slide));
    }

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
            updateAnsweredIndicator(qIndex);
        });
    });

    document.querySelectorAll('.essay-input').forEach(ta => {
        ta.addEventListener('input', () => {
            updateAnsweredIndicator(Number(ta.dataset.question));
        });
    });

    document.querySelectorAll('.matching-select').forEach(sel => {
        sel.addEventListener('change', () => {
            updateAnsweredIndicator(Number(sel.dataset.question));
        });
    });

    function submitQuizSafely() {
        if (isSubmitting) return;
        isSubmitting = true;
        confirmSubmitBtn.disabled = true;
        quizForm.submit();
    }

    finishBtn.addEventListener('click', () => {
        const answeredCount = slides.filter(isQuestionAnswered).length;
        confirmText.textContent = answeredCount < total
            ? `Kamu baru menjawab ${answeredCount} dari ${total} soal. Yakin ingin mengumpulkan sekarang?`
            : 'Semua jawaban sudah terisi. Apakah kamu yakin ingin menyelesaikan quiz ini?';
        modal.classList.add('show');
    });

    cancelSubmitBtn.addEventListener('click', () => modal.classList.remove('show'));
    confirmSubmitBtn.addEventListener('click', submitQuizSafely);

    window.addEventListener('beforeunload', (e) => {
        if (!isSubmitting) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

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
            submitQuizSafely();
            return;
        }
        remaining--;
        renderTimer();
    }, 1000);
});
</script>
@endpush
@endsection
