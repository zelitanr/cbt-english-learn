@php
    $soalList = old('soal', $quiz?->daftar_soal ?? [
        [
            'tipe' => 'pilihan_ganda',
            'pertanyaan' => '',
            'pilihan' => ['A' => '', 'B' => '', 'C' => '', 'D' => ''],
            'kunci_jawaban' => 'A',
            'kata_kunci' => '',
            'pasangan' => [
                ['kiri' => '', 'kanan' => ''],
                ['kiri' => '', 'kanan' => ''],
            ],
            'pembahasan' => '',
        ],
    ]);
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm p-4 mb-4">
    <h4 class="fw-bold mb-3">{{ $quiz ? 'Edit Quiz' : 'Informasi Quiz' }}</h4>

    <div class="row g-3">
        <div class="col-md-8">
            <label for="judul" class="form-label fw-semibold">Judul Quiz</label>
            <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul', $quiz?->judul) }}" required>
        </div>
        <div class="col-md-4">
            <label for="kategori_id" class="form-label fw-semibold">Kategori</label>
            <select id="kategori_id" name="kategori_id" class="form-select" required>
                <option value="">Pilih Kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected(old('kategori_id', $quiz?->kategori_id) == $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Singkat</label>
            <textarea id="deskripsi" name="deskripsi" rows="2" class="form-control" placeholder="Deskripsi singkat mengenai materi yang diuji...">{{ old('deskripsi', $quiz?->deskripsi) }}</textarea>
        </div>

        <div class="col-md-3">
            <label for="semester" class="form-label fw-semibold">Semester</label>
            <select id="semester" name="semester" class="form-select" required>
                <option value="ganjil" @selected(old('semester', $quiz?->semester ?? 'ganjil') === 'ganjil')>Ganjil</option>
                <option value="genap" @selected(old('semester', $quiz?->semester) === 'genap')>Genap</option>
            </select>
        </div>

        <div class="col-md-3">
            <label for="durasi" class="form-label fw-semibold">Durasi (Menit)</label>
            <input type="number" id="durasi" name="durasi" min="1" max="300" class="form-control"
                   value="{{ old('durasi', $quiz?->durasi ?? 20) }}" required>
        </div>

        <div class="col-md-2">
            <label for="ambang_batas" class="form-label fw-semibold">Min. Nilai</label>
            <input type="number" id="ambang_batas" name="ambang_batas" min="0" max="100" class="form-control"
                   value="{{ old('ambang_batas', $quiz?->ambang_batas ?? 75) }}" required>
        </div>

        <div class="col-md-2">
            <label for="maks_percobaan" class="form-label fw-semibold">Kesempatan</label>
            <input type="number" id="maks_percobaan" name="maks_percobaan" min="0" max="20" class="form-control"
                   value="{{ old('maks_percobaan', $quiz?->maks_percobaan ?? 2) }}" required>
            <div class="form-text" style="font-size:11px;">0 = tidak dibatasi</div>
        </div>

        <div class="col-md-2">
            <label for="tenggat" class="form-label fw-semibold">Tenggat</label>
            <input type="date" id="tenggat" name="tenggat" class="form-control"
                   value="{{ old('tenggat', $quiz?->tenggat?->format('Y-m-d')) }}">
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="fw-bold mb-0">Daftar Soal (<span id="soalCount">{{ count($soalList) }}</span> Soal)</h5>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-outline-primary btn-sm add-soal-btn" data-type="pilihan_ganda">
            <i class="bi bi-plus-circle"></i> + Pilihan Ganda
        </button>
        <button type="button" class="btn btn-outline-success btn-sm add-soal-btn" data-type="essay">
            <i class="bi bi-plus-circle"></i> + Essay
        </button>
        <button type="button" class="btn btn-outline-warning btn-sm add-soal-btn" data-type="matching">
            <i class="bi bi-plus-circle"></i> + Matching
        </button>
    </div>
</div>

<div id="soalContainer">
    @foreach ($soalList as $idx => $item)
        @php
            $tipe = $item['tipe'] ?? 'pilihan_ganda';
            $pasangan = $item['pasangan'] ?? [
                ['kiri' => '', 'kanan' => ''],
                ['kiri' => '', 'kanan' => ''],
            ];
        @endphp
        <div class="card shadow-sm p-3 mb-3 soal-card">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-primary soal-title">Soal #{{ $loop->iteration }}</span>
                    <select name="soal[{{ $idx }}][tipe]" class="form-select form-select-sm soal-type-select" style="width:auto;">
                        <option value="pilihan_ganda" @selected($tipe === 'pilihan_ganda')>Pilihan Ganda</option>
                        <option value="essay" @selected($tipe === 'essay')>Essay / Uraian</option>
                        <option value="matching" @selected($tipe === 'matching')>Mencocokkan (Matching)</option>
                    </select>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger remove-soal-btn">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Pertanyaan / Instruksi Soal</label>
                <textarea name="soal[{{ $idx }}][pertanyaan]" rows="2" class="form-control" required>{{ $item['pertanyaan'] ?? '' }}</textarea>
            </div>

            {{-- Blok Pilihan Ganda --}}
            <div class="type-section type-pilihan_ganda" style="{{ $tipe === 'pilihan_ganda' ? '' : 'display:none;' }}">
                <div class="row g-2 mb-3">
                    @foreach (['A', 'B', 'C', 'D'] as $opt)
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text fw-bold">{{ $opt }}</span>
                                <input type="text" name="soal[{{ $idx }}][pilihan][{{ $opt }}]"
                                       class="form-control pg-required"
                                       value="{{ $item['pilihan'][$opt] ?? '' }}"
                                       placeholder="Pilihan {{ $opt }}"
                                       {{ $tipe === 'pilihan_ganda' ? 'required' : '' }}>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kunci Jawaban</label>
                        <select name="soal[{{ $idx }}][kunci_jawaban]" class="form-select form-select-sm pg-required" {{ $tipe === 'pilihan_ganda' ? 'required' : '' }}>
                            @foreach (['A', 'B', 'C', 'D'] as $opt)
                                <option value="{{ $opt }}" @selected(($item['kunci_jawaban'] ?? 'A') === $opt)>Pilihan {{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Blok Essay --}}
            <div class="type-section type-essay" style="{{ $tipe === 'essay' ? '' : 'display:none;' }}">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Acuan / Rubrik Jawaban Guru (Opsional)</label>
                    <textarea name="soal[{{ $idx }}][kata_kunci]" rows="2" class="form-control form-control-sm"
                              placeholder="Tuliskan poin jawaban ideal untuk membantu koreksi manual...">{{ $item['kata_kunci'] ?? '' }}</textarea>
                    <div class="form-text small text-muted">Soal essay akan diperiksa dan diberi nilai manual oleh guru pada halaman Detail Rekap Nilai.</div>
                </div>
            </div>

            {{-- Blok Matching --}}
            <div class="type-section type-matching" style="{{ $tipe === 'matching' ? '' : 'display:none;' }}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-semibold mb-0">Pasangan Kata / Pernyataan (Minimal 2 pasangan)</label>
                    <button type="button" class="btn btn-sm btn-outline-primary add-pair-btn">
                        <i class="bi bi-plus"></i> Tambah Pasangan
                    </button>
                </div>
                <div class="pairs-container d-grid gap-2 mb-3">
                    @foreach ($pasangan as $pIdx => $pair)
                        <div class="row g-2 align-items-center pair-row">
                            <div class="col-md-5">
                                <input type="text" name="soal[{{ $idx }}][pasangan][{{ $pIdx }}][kiri]"
                                       class="form-control form-control-sm matching-required"
                                       value="{{ $pair['kiri'] ?? '' }}"
                                       placeholder="Sisi Kiri (Soal/Istilah)"
                                       {{ $tipe === 'matching' ? 'required' : '' }}>
                            </div>
                            <div class="col-md-1 text-center text-muted fw-bold">→</div>
                            <div class="col-md-5">
                                <input type="text" name="soal[{{ $idx }}][pasangan][{{ $pIdx }}][kanan]"
                                       class="form-control form-control-sm matching-required"
                                       value="{{ $pair['kanan'] ?? '' }}"
                                       placeholder="Sisi Kanan (Pasangan/Arti)"
                                       {{ $tipe === 'matching' ? 'required' : '' }}>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-pair-btn w-100">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="form-label small fw-semibold">Pembahasan (Opsional)</label>
                <input type="text" name="soal[{{ $idx }}][pembahasan]" class="form-control form-control-sm"
                       value="{{ $item['pembahasan'] ?? '' }}" placeholder="Penjelasan jawaban untuk siswa...">
            </div>
        </div>
    @endforeach
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('admin.quiz.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-save"></i> {{ $quiz ? 'Perbarui Quiz' : 'Simpan Quiz' }}
    </button>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('soalContainer');
    const countEl = document.getElementById('soalCount');

    function syncCardType(card) {
        const type = card.querySelector('.soal-type-select').value;
        card.querySelectorAll('.type-section').forEach(sec => {
            sec.style.display = 'none';
        });
        const activeSec = card.querySelector(`.type-${type}`);
        if (activeSec) {
            activeSec.style.display = '';
        }

        card.querySelectorAll('.pg-required').forEach(el => {
            el.required = (type === 'pilihan_ganda');
            el.disabled = (type !== 'pilihan_ganda');
        });

        card.querySelectorAll('.matching-required').forEach(el => {
            el.required = (type === 'matching');
            el.disabled = (type !== 'matching');
        });
    }

    function reindexPairs(card, soalIdx) {
        const rows = card.querySelectorAll('.pair-row');
        rows.forEach((row, pIdx) => {
            const inputs = row.querySelectorAll('input');
            if (inputs[0]) inputs[0].setAttribute('name', `soal[${soalIdx}][pasangan][${pIdx}][kiri]`);
            if (inputs[1]) inputs[1].setAttribute('name', `soal[${soalIdx}][pasangan][${pIdx}][kanan]`);
            const rmBtn = row.querySelector('.remove-pair-btn');
            if (rmBtn) rmBtn.disabled = rows.length <= 2;
        });
    }

    function reindexSoal() {
        const cards = container.querySelectorAll('.soal-card');
        countEl.textContent = cards.length;
        cards.forEach((card, i) => {
            card.querySelector('.soal-title').textContent = `Soal #${i + 1}`;
            card.querySelectorAll('input, textarea, select').forEach((el) => {
                const name = el.getAttribute('name');
                if (name) {
                    el.setAttribute('name', name.replace(/soal\[\d+\]/, `soal[${i}]`));
                }
            });
            reindexPairs(card, i);
            syncCardType(card);
            const removeBtn = card.querySelector('.remove-soal-btn');
            removeBtn.disabled = cards.length <= 1;
        });
    }

    function buildSoalCard(idx, type) {
        const wrapper = document.createElement('div');
        wrapper.className = 'card shadow-sm p-3 mb-3 soal-card';
        wrapper.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-primary soal-title">Soal #${idx + 1}</span>
                    <select name="soal[${idx}][tipe]" class="form-select form-select-sm soal-type-select" style="width:auto;">
                        <option value="pilihan_ganda" ${type === 'pilihan_ganda' ? 'selected' : ''}>Pilihan Ganda</option>
                        <option value="essay" ${type === 'essay' ? 'selected' : ''}>Essay / Uraian</option>
                        <option value="matching" ${type === 'matching' ? 'selected' : ''}>Mencocokkan (Matching)</option>
                    </select>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger remove-soal-btn">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Pertanyaan / Instruksi Soal</label>
                <textarea name="soal[${idx}][pertanyaan]" rows="2" class="form-control" required></textarea>
            </div>
            <div class="type-section type-pilihan_ganda">
                <div class="row g-2 mb-3">
                    ${['A', 'B', 'C', 'D'].map(opt => `
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text fw-bold">${opt}</span>
                                <input type="text" name="soal[${idx}][pilihan][${opt}]" class="form-control pg-required" placeholder="Pilihan ${opt}">
                            </div>
                        </div>
                    `).join('')}
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kunci Jawaban</label>
                        <select name="soal[${idx}][kunci_jawaban]" class="form-select form-select-sm pg-required">
                            <option value="A">Pilihan A</option>
                            <option value="B">Pilihan B</option>
                            <option value="C">Pilihan C</option>
                            <option value="D">Pilihan D</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="type-section type-essay" style="display:none;">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Acuan / Rubrik Jawaban Guru (Opsional)</label>
                    <textarea name="soal[${idx}][kata_kunci]" rows="2" class="form-control form-control-sm" placeholder="Tuliskan poin jawaban ideal untuk membantu koreksi manual..."></textarea>
                    <div class="form-text small text-muted">Soal essay akan diperiksa dan diberi nilai manual oleh guru pada halaman Detail Rekap Nilai.</div>
                </div>
            </div>
            <div class="type-section type-matching" style="display:none;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label small fw-semibold mb-0">Pasangan Kata / Pernyataan (Minimal 2 pasangan)</label>
                    <button type="button" class="btn btn-sm btn-outline-primary add-pair-btn">
                        <i class="bi bi-plus"></i> Tambah Pasangan
                    </button>
                </div>
                <div class="pairs-container d-grid gap-2 mb-3">
                    ${[0, 1].map(pIdx => `
                        <div class="row g-2 align-items-center pair-row">
                            <div class="col-md-5">
                                <input type="text" name="soal[${idx}][pasangan][${pIdx}][kiri]" class="form-control form-control-sm matching-required" placeholder="Sisi Kiri (Soal/Istilah)">
                            </div>
                            <div class="col-md-1 text-center text-muted fw-bold">→</div>
                            <div class="col-md-5">
                                <input type="text" name="soal[${idx}][pasangan][${pIdx}][kanan]" class="form-control form-control-sm matching-required" placeholder="Sisi Kanan (Pasangan/Arti)">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-pair-btn w-100"><i class="bi bi-x"></i></button>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
            <div>
                <label class="form-label small fw-semibold">Pembahasan (Opsional)</label>
                <input type="text" name="soal[${idx}][pembahasan]" class="form-control form-control-sm" placeholder="Penjelasan jawaban untuk siswa...">
            </div>
        `;
        return wrapper;
    }

    document.querySelectorAll('.add-soal-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const idx = container.querySelectorAll('.soal-card').length;
            container.appendChild(buildSoalCard(idx, btn.dataset.type || 'pilihan_ganda'));
            reindexSoal();
        });
    });

    container.addEventListener('change', (e) => {
        if (e.target.classList.contains('soal-type-select')) {
            syncCardType(e.target.closest('.soal-card'));
        }
    });

    container.addEventListener('click', (e) => {
        const removeSoalBtn = e.target.closest('.remove-soal-btn');
        if (removeSoalBtn) {
            const cards = container.querySelectorAll('.soal-card');
            if (cards.length > 1) {
                removeSoalBtn.closest('.soal-card').remove();
                reindexSoal();
            }
            return;
        }

        const addPairBtn = e.target.closest('.add-pair-btn');
        if (addPairBtn) {
            const card = addPairBtn.closest('.soal-card');
            const pairsBox = card.querySelector('.pairs-container');
            const soalIdx = Array.from(container.querySelectorAll('.soal-card')).indexOf(card);
            const pIdx = pairsBox.querySelectorAll('.pair-row').length;
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center pair-row';
            row.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="soal[${soalIdx}][pasangan][${pIdx}][kiri]" class="form-control form-control-sm matching-required" placeholder="Sisi Kiri (Soal/Istilah)" required>
                </div>
                <div class="col-md-1 text-center text-muted fw-bold">→</div>
                <div class="col-md-5">
                    <input type="text" name="soal[${soalIdx}][pasangan][${pIdx}][kanan]" class="form-control form-control-sm matching-required" placeholder="Sisi Kanan (Pasangan/Arti)" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-pair-btn w-100"><i class="bi bi-x"></i></button>
                </div>
            `;
            pairsBox.appendChild(row);
            reindexPairs(card, soalIdx);
            return;
        }

        const removePairBtn = e.target.closest('.remove-pair-btn');
        if (removePairBtn) {
            const card = removePairBtn.closest('.soal-card');
            const rows = card.querySelectorAll('.pair-row');
            if (rows.length > 2) {
                removePairBtn.closest('.pair-row').remove();
                const soalIdx = Array.from(container.querySelectorAll('.soal-card')).indexOf(card);
                reindexPairs(card, soalIdx);
            }
        }
    });

    reindexSoal();
});
</script>
@endpush
