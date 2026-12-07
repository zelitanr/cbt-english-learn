<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\HasilQuiz;
use App\Models\Kategori;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori');

        $query = Quiz::with('kategori')->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        $quizzes = $query->paginate(6)->withQueryString();
        $kategoris = Kategori::orderBy('id')->get();

        return view('user.quiz.index', compact('quizzes', 'kategoris', 'search', 'kategoriId'));
    }

    public function show(Request $request, Quiz $quiz)
    {
        $quiz->load('kategori');
        $user = $request->user();

        $riwayatQuiz = HasilQuiz::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->get();

        $attemptsUsed = $riwayatQuiz->count();
        $canAttempt = $quiz->maks_percobaan === 0 || $attemptsUsed < $quiz->maks_percobaan;

        return view('user.quiz.show', compact('quiz', 'riwayatQuiz', 'attemptsUsed', 'canAttempt'));
    }

    public function kerjakan(Request $request, Quiz $quiz)
    {
        $quiz->load('kategori');
        $user = $request->user();

        $attemptsUsed = HasilQuiz::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->count();

        if ($quiz->maks_percobaan > 0 && $attemptsUsed >= $quiz->maks_percobaan) {
            return redirect()
                ->route('user.quiz.show', $quiz)
                ->with('error', 'Kesempatan pengerjaan quiz ini sudah habis.');
        }

        $daftarSoal = $quiz->daftar_soal ?? [];

        if (empty($daftarSoal)) {
            return redirect()
                ->route('user.quiz.show', $quiz)
                ->with('error', 'Quiz ini belum memiliki soal.');
        }

        $sessionKey = $this->sessionStartKey($quiz->id);

        if (!$request->session()->has($sessionKey)) {
            $request->session()->put($sessionKey, now()->timestamp);
        }

        $startedAt = (int) $request->session()->get($sessionKey);
        $totalSeconds = $quiz->durasi * 60;
        $elapsed = max(0, now()->timestamp - $startedAt);
        $remainingSeconds = max(0, $totalSeconds - $elapsed);

        return view('user.quiz.kerjakan', compact('quiz', 'daftarSoal', 'remainingSeconds'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $user = $request->user();

        $attemptsUsed = HasilQuiz::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->count();

        if ($quiz->maks_percobaan > 0 && $attemptsUsed >= $quiz->maks_percobaan) {
            return redirect()
                ->route('user.quiz.show', $quiz)
                ->with('error', 'Kesempatan pengerjaan quiz ini sudah habis.');
        }

        $daftarSoal = $quiz->daftar_soal ?? [];
        $totalSoal = count($daftarSoal);
        $jawabanInput = $request->input('jawaban', []);

        $jawabanTersimpan = [];
        $jumlahBenar = 0;

        foreach ($daftarSoal as $index => $soal) {
            $pilihanSiswa = isset($jawabanInput[$index]) ? (string) $jawabanInput[$index] : null;

            if (!in_array($pilihanSiswa, ['A', 'B', 'C', 'D'], true)) {
                $pilihanSiswa = null;
            }

            $jawabanTersimpan[$index] = $pilihanSiswa;

            if ($pilihanSiswa !== null && $pilihanSiswa === ($soal['kunci_jawaban'] ?? '')) {
                $jumlahBenar++;
            }
        }

        $nilai = 0;

        if ($totalSoal > 0) {
            $nilai = ($jumlahBenar / $totalSoal) * 100;
        }

        $sessionKey = $this->sessionStartKey($quiz->id);
        $startedAt = $request->session()->pull($sessionKey);

        if ($startedAt) {
            $elapsedSeconds = max(60, now()->timestamp - (int) $startedAt);
            $waktuPengerjaan = min($quiz->durasi, (int) ceil($elapsedSeconds / 60));
        } else {
            $waktuPengerjaan = 1;
        }

        $hasil = HasilQuiz::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'jawaban' => $jawabanTersimpan,
            'nilai' => $nilai,
            'waktu_pengerjaan' => $waktuPengerjaan,
        ]);

        return redirect()
            ->route('user.quiz.hasil', $hasil)
            ->with('success', 'Jawaban quiz berhasil dikumpulkan!');
    }

    public function hasil(Request $request, HasilQuiz $hasil)
    {
        abort_unless($hasil->user_id === $request->user()->id, 403);

        $hasil->load('quiz.kategori');
        $quiz = $hasil->quiz;
        $daftarSoal = $quiz->daftar_soal ?? [];
        $jawabanSiswa = $hasil->jawaban ?? [];

        $reviewItems = [];
        $jumlahBenar = 0;
        $jumlahSalah = 0;

        foreach ($daftarSoal as $index => $soal) {
            $pilihanSiswa = $jawabanSiswa[$index] ?? null;
            $kunci = $soal['kunci_jawaban'] ?? '';
            $isCorrect = $pilihanSiswa !== null && $pilihanSiswa === $kunci;

            if ($isCorrect) {
                $jumlahBenar++;
            } else {
                $jumlahSalah++;
            }

            $pilihanList = $soal['pilihan'] ?? [];

            $reviewItems[] = [
                'nomor' => $index + 1,
                'pertanyaan' => $soal['pertanyaan'] ?? '',
                'pilihan_siswa' => $pilihanSiswa,
                'teks_siswa' => $pilihanSiswa ? ($pilihanList[$pilihanSiswa] ?? '-') : 'Tidak dijawab',
                'kunci_jawaban' => $kunci,
                'teks_kunci' => $pilihanList[$kunci] ?? '-',
                'is_correct' => $isCorrect,
                'pembahasan' => $soal['pembahasan'] ?: 'Pelajari kembali materi terkait untuk memahami konsep pada soal ini.',
            ];
        }

        $totalSoal = count($daftarSoal);

        return view('user.quiz.hasil', compact(
            'hasil',
            'quiz',
            'reviewItems',
            'jumlahBenar',
            'jumlahSalah',
            'totalSoal'
        ));
    }

    public function riwayat(Request $request)
    {
        $riwayats = HasilQuiz::with(['quiz.kategori'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('user.quiz.riwayat', compact('riwayats'));
    }

    private function sessionStartKey($quizId)
    {
        return "quiz_started_at_{$quizId}";
    }
}
