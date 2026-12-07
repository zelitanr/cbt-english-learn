@php
    $soalList = old('soal', $quiz?->daftar_soal ?? [
        [
            'pertanyaan' => '',
            'pilihan' => ['A' => '', 'B' => '', 'C' => '', 'D' => ''],
            'kunci_jawaban' => 'A',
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

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Daftar Soal (<span id="soalCount">{{ count($soalList) }}</span> Soal)</h5>
    <button type="button" class="btn btn-outline-primary btn-sm" id="addSoalBtn">
        <i class="bi bi-plus-circle"></i> Tambah Soal
    </button>
</div>

<div id="soalContainer">
    @foreach ($soalList as $idx => $item)
        <div class="card shadow-sm p-3 mb-3 soal-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-primary soal-title">Soal #{{ $loop->iteration }}</span>
                <button type="button" class="btn btn-sm btn-outline-danger remove-soal-btn">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Pertanyaan</label>
                <textarea name="soal[{{ $idx }}][pertanyaan]" rows="2" class="form-control" required>{{ $item['pertanyaan'] ?? '' }}</textarea>
            </div>

            <div class="row g-2 mb-3">
                @foreach (['A', 'B', 'C', 'D'] as $opt)
                    <div class="col-md-6">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text fw-bold">{{ $opt }}</span>
                            <input type="text" name="soal[{{ $idx }}][pilihan][{{ $opt }}]" class="form-control"
                                   value="{{ $item['pilihan'][$opt] ?? '' }}" placeholder="Pilihan {{ $opt }}" required>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kunci Jawaban</label>
                    <select name="soal[{{ $idx }}][kunci_jawaban]" class="form-select form-select-sm" required>
                        @foreach (['A', 'B', 'C', 'D'] as $opt)
                            <option value="{{ $opt }}" @selected(($item['kunci_jawaban'] ?? 'A') === $opt)>Pilihan {{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label small fw-semibold">Pembahasan (Opsional)</label>
                    <input type="text" name="soal[{{ $idx }}][pembahasan]" class="form-control form-control-sm"
                           value="{{ $item['pembahasan'] ?? '' }}" placeholder="Penjelasan mengapa jawaban tersebut benar...">
                </div>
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
    const addBtn = document.getElementById('addSoalBtn');
    const countEl = document.getElementById('soalCount');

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
            const removeBtn = card.querySelector('.remove-soal-btn');
            removeBtn.disabled = cards.length <= 1;
        });
    }

    addBtn.addEventListener('click', () => {
        const idx = container.querySelectorAll('.soal-card').length;
        const wrapper = document.createElement('div');
        wrapper.className = 'card shadow-sm p-3 mb-3 soal-card';
        wrapper.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-primary soal-title">Soal #${idx + 1}</span>
                <button type="button" class="btn btn-sm btn-outline-danger remove-soal-btn">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Pertanyaan</label>
                <textarea name="soal[${idx}][pertanyaan]" rows="2" class="form-control" required></textarea>
            </div>
            <div class="row g-2 mb-3">
                ${['A', 'B', 'C', 'D'].map(opt => `
                    <div class="col-md-6">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text fw-bold">${opt}</span>
                            <input type="text" name="soal[${idx}][pilihan][${opt}]" class="form-control" placeholder="Pilihan ${opt}" required>
                        </div>
                    </div>
                `).join('')}
            </div>
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kunci Jawaban</label>
                    <select name="soal[${idx}][kunci_jawaban]" class="form-select form-select-sm" required>
                        <option value="A">Pilihan A</option>
                        <option value="B">Pilihan B</option>
                        <option value="C">Pilihan C</option>
                        <option value="D">Pilihan D</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label small fw-semibold">Pembahasan (Opsional)</label>
                    <input type="text" name="soal[${idx}][pembahasan]" class="form-control form-control-sm" placeholder="Penjelasan mengapa jawaban tersebut benar...">
                </div>
            </div>
        `;
        container.appendChild(wrapper);
        reindexSoal();
    });

    container.addEventListener('click', (e) => {
        const btn = e.target.closest('.remove-soal-btn');
        if (!btn) return;
        const cards = container.querySelectorAll('.soal-card');
        if (cards.length > 1) {
            btn.closest('.soal-card').remove();
            reindexSoal();
        }
    });

    reindexSoal();
});
</script>
@endpush
