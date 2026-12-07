<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Quiz;
use Illuminate\Http\Request;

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

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.quiz.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateQuiz($request);
        $daftarSoal = $this->formatDaftarSoal($validated['soal']);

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
        $validated = $this->validateQuiz($request);
        $daftarSoal = $this->formatDaftarSoal($validated['soal']);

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

    private function validateQuiz(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'semester' => 'required|in:ganjil,genap',
            'durasi' => ['required', 'integer', 'min:1', 'max:300'],
            'ambang_batas' => ['required', 'integer', 'min:0', 'max:100'],
            'maks_percobaan' => ['required', 'integer', 'min:0', 'max:20'],
            'tenggat' => ['nullable', 'date'],
            'soal' => ['required', 'array', 'min:1'],
            'soal.*.pertanyaan' => ['required', 'string'],
            'soal.*.pilihan' => ['required', 'array'],
            'soal.*.pilihan.A' => ['required', 'string'],
            'soal.*.pilihan.B' => ['required', 'string'],
            'soal.*.pilihan.C' => ['required', 'string'],
            'soal.*.pilihan.D' => ['required', 'string'],
            'soal.*.kunci_jawaban' => 'required|in:A,B,C,D',
            'soal.*.pembahasan' => ['nullable', 'string'],
        ], [
            'soal.required' => 'Minimal harus ada 1 soal pada quiz.',
            'soal.min' => 'Minimal harus ada 1 soal pada quiz.',
        ]);
    }

    private function formatDaftarSoal(array $soalInput): array
    {
        $formatted = [];

        foreach ($soalInput as $item) {
            $formatted[] = [
                'pertanyaan' => trim((string) $item['pertanyaan']),
                'pilihan' => [
                    'A' => trim((string) $item['pilihan']['A']),
                    'B' => trim((string) $item['pilihan']['B']),
                    'C' => trim((string) $item['pilihan']['C']),
                    'D' => trim((string) $item['pilihan']['D']),
                ],
                'kunci_jawaban' => (string) $item['kunci_jawaban'],
                'pembahasan' => trim((string) ($item['pembahasan'] ?? '')),
            ];
        }

        return $formatted;
    }
}
