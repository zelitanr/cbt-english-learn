<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori');
        $semester = $request->query('semester');

        $query = Quiz::with(['kategori', 'user'])
            ->withCount('hasilQuizzes')
            ->latest();

        if ($search !== '') {
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        $quizzes = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.quiz.index', compact('quizzes', 'kategoris', 'search', 'kategoriId', 'semester'));
    }

    public function show(Quiz $quiz)
    {
        $quiz->load(['kategori', 'user'])->loadCount('hasilQuizzes');

        return view('admin.quiz.show', compact('quiz'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.quiz.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        [$validated, $daftarSoal] = $this->validateAndFormatQuiz($request);

        Quiz::create([
            'user_id' => $request->user()->id,
            'kategori_id' => $validated['kategori_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'daftar_soal' => $daftarSoal,
            'jumlah_soal' => count($daftarSoal),
            'durasi' => $validated['durasi'],
            'semester' => $validated['semester'],
            'ambang_batas' => $validated['ambang_batas'],
            'maks_percobaan' => $validated['maks_percobaan'],
            'tenggat' => $validated['tenggat'] ?? null,
        ]);

        return redirect()->route('admin.quiz.index')
            ->with('success', 'Quiz berhasil dibuat.');
    }

    public function edit(Quiz $quiz)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.quiz.edit', compact('quiz', 'kategoris'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        [$validated, $daftarSoal] = $this->validateAndFormatQuiz($request);

        $quiz->update([
            'kategori_id' => $validated['kategori_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'daftar_soal' => $daftarSoal,
            'jumlah_soal' => count($daftarSoal),
            'durasi' => $validated['durasi'],
            'semester' => $validated['semester'],
            'ambang_batas' => $validated['ambang_batas'],
            'maks_percobaan' => $validated['maks_percobaan'],
            'tenggat' => $validated['tenggat'] ?? null,
        ]);

        return redirect()->route('admin.quiz.index')
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return redirect()->route('admin.quiz.index')
            ->with('success', 'Quiz berhasil dihapus.');
    }

    /**
     * Validasi metadata quiz dan format daftar soal untuk 3 jenis soal:
     * pilihan_ganda, essay, dan matching.
     *
     * @return array{0: array<string, mixed>, 1: array<int, array<string, mixed>>}
     */
    private function validateAndFormatQuiz(Request $request): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'semester' => 'required|in:ganjil,genap',
            'durasi' => ['required', 'integer', 'min:1', 'max:300'],
            'ambang_batas' => ['required', 'integer', 'min:0', 'max:100'],
            'maks_percobaan' => ['required', 'integer', 'min:0', 'max:20'],
            'tenggat' => ['nullable', 'date'],
            'soal' => ['required', 'array', 'min:1'],
        ], [
            'soal.required' => 'Minimal harus ada 1 soal pada quiz.',
            'soal.min' => 'Minimal harus ada 1 soal pada quiz.',
        ]);

        $errors = [];
        $formatted = [];
        $allowedTypes = [Quiz::TIPE_PILIHAN_GANDA, Quiz::TIPE_ESSAY, Quiz::TIPE_MATCHING];

        foreach (array_values($request->input('soal', [])) as $idx => $item) {
            $nomor = $idx + 1;
            $tipe = (string) ($item['tipe'] ?? Quiz::TIPE_PILIHAN_GANDA);
            $pertanyaan = trim((string) ($item['pertanyaan'] ?? ''));
            $pembahasan = trim((string) ($item['pembahasan'] ?? ''));

            if (!in_array($tipe, $allowedTypes, true)) {
                $errors["soal.{$idx}.tipe"] = "Soal #{$nomor}: Jenis soal tidak valid.";
                continue;
            }

            if ($pertanyaan === '') {
                $errors["soal.{$idx}.pertanyaan"] = "Soal #{$nomor}: Pertanyaan wajib diisi.";
                continue;
            }

            if ($tipe === Quiz::TIPE_PILIHAN_GANDA) {
                $pilihan = $item['pilihan'] ?? [];
                $kunci = (string) ($item['kunci_jawaban'] ?? '');

                foreach (['A', 'B', 'C', 'D'] as $opt) {
                    if (trim((string) ($pilihan[$opt] ?? '')) === '') {
                        $errors["soal.{$idx}.pilihan.{$opt}"] = "Soal #{$nomor}: Pilihan {$opt} wajib diisi.";
                    }
                }

                if (!in_array($kunci, ['A', 'B', 'C', 'D'], true)) {
                    $errors["soal.{$idx}.kunci_jawaban"] = "Soal #{$nomor}: Kunci jawaban harus dipilih (A/B/C/D).";
                }

                $formatted[] = [
                    'tipe' => Quiz::TIPE_PILIHAN_GANDA,
                    'pertanyaan' => $pertanyaan,
                    'pilihan' => [
                        'A' => trim((string) ($pilihan['A'] ?? '')),
                        'B' => trim((string) ($pilihan['B'] ?? '')),
                        'C' => trim((string) ($pilihan['C'] ?? '')),
                        'D' => trim((string) ($pilihan['D'] ?? '')),
                    ],
                    'kunci_jawaban' => $kunci,
                    'pembahasan' => $pembahasan,
                ];
            } elseif ($tipe === Quiz::TIPE_ESSAY) {
                $formatted[] = [
                    'tipe' => Quiz::TIPE_ESSAY,
                    'pertanyaan' => $pertanyaan,
                    'kata_kunci' => trim((string) ($item['kata_kunci'] ?? '')),
                    'pembahasan' => $pembahasan,
                ];
            } else {
                $rawPairs = $item['pasangan'] ?? [];
                $pairs = [];

                foreach ($rawPairs as $pair) {
                    $kiri = trim((string) ($pair['kiri'] ?? ''));
                    $kanan = trim((string) ($pair['kanan'] ?? ''));
                    if ($kiri !== '' || $kanan !== '') {
                        if ($kiri === '' || $kanan === '') {
                            $errors["soal.{$idx}.pasangan"] = "Soal #{$nomor}: Setiap pasangan mencocokkan harus terisi sisi kiri dan kanan.";
                        } else {
                            $pairs[] = ['kiri' => $kiri, 'kanan' => $kanan];
                        }
                    }
                }

                if (count($pairs) < 2) {
                    $errors["soal.{$idx}.pasangan"] = "Soal #{$nomor}: Soal mencocokkan minimal memiliki 2 pasangan.";
                }

                $formatted[] = [
                    'tipe' => Quiz::TIPE_MATCHING,
                    'pertanyaan' => $pertanyaan,
                    'pasangan' => $pairs,
                    'pembahasan' => $pembahasan,
                ];
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        return [$validated, $formatted];
    }
}
