<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\HasilQuiz;
use App\Models\Kategori;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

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
        $isExpired = $quiz->tenggat && now()->startOfDay()->gt($quiz->tenggat->copy()->endOfDay());
        $canAttempt = !$isExpired && ($quiz->maks_percobaan === 0 || $attemptsUsed < $quiz->maks_percobaan);

        return view('user.quiz.show', compact('quiz', 'riwayatQuiz', 'attemptsUsed', 'canAttempt', 'isExpired'));
    }

    public function kerjakan(Request $request, Quiz $quiz)
    {
        $quiz->load('kategori');
        $user = $request->user();

        if ($quiz->tenggat && now()->startOfDay()->gt($quiz->tenggat->copy()->endOfDay())) {
            return redirect()
                ->route('user.quiz.show', $quiz)
                ->with('error', 'Tenggat waktu pengerjaan quiz ini sudah berakhir.');
        }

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

        $sessionKey = $this->sessionAttemptKey($quiz->id);
        $attempt = $request->session()->get($sessionKey);

        if (!is_array($attempt) || empty($attempt['started_at']) || empty($attempt['token'])) {
            $attempt = [
                'started_at' => now()->timestamp,
                'token' => Str::random(40),
            ];
            $request->session()->put($sessionKey, $attempt);
        }

        $startedAt = (int) $attempt['started_at'];
        $totalSeconds = $quiz->durasi * 60;
        $elapsed = max(0, now()->timestamp - $startedAt);
        $remainingSeconds = max(0, $totalSeconds - $elapsed);

        if ($remainingSeconds <= 0) {
            $request->session()->forget($sessionKey);

            return redirect()
                ->route('user.quiz.show', $quiz)
                ->with('error', 'Waktu pengerjaan quiz Anda telah habis. Silakan mulai ulang jika kesempatan masih tersedia.');
        }

        $attemptToken = (string) $attempt['token'];

        // Siapkan opsi kanan yang diacak untuk setiap soal matching
        $matchingOptions = [];
        foreach ($daftarSoal as $idx => $soal) {
            if (($soal['tipe'] ?? Quiz::TIPE_PILIHAN_GANDA) === Quiz::TIPE_MATCHING) {
                $rights = collect($soal['pasangan'] ?? [])
                    ->pluck('kanan')
                    ->values()
                    ->all();
                shuffle($rights);
                $matchingOptions[$idx] = $rights;
            }
        }

        return view('user.quiz.kerjakan', compact(
            'quiz',
            'daftarSoal',
            'remainingSeconds',
            'attemptToken',
            'matchingOptions'
        ));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $user = $request->user();

        if ($quiz->tenggat && now()->startOfDay()->gt($quiz->tenggat->copy()->endOfDay())) {
            return redirect()
                ->route('user.quiz.show', $quiz)
                ->with('error', 'Tenggat waktu pengerjaan quiz ini sudah berakhir.');
        }

        $lock = Cache::lock("quiz_submit_{$user->id}_{$quiz->id}", 5);

        if (!$lock->get()) {
            return redirect()
                ->route('user.quiz.show', $quiz)
                ->with('error', 'Pengiriman jawaban sedang diproses, silakan tunggu sebentar.');
        }

        try {
            $attemptsUsed = HasilQuiz::where('user_id', $user->id)
                ->where('quiz_id', $quiz->id)
                ->count();

            if ($quiz->maks_percobaan > 0 && $attemptsUsed >= $quiz->maks_percobaan) {
                return redirect()
                    ->route('user.quiz.show', $quiz)
                    ->with('error', 'Kesempatan pengerjaan quiz ini sudah habis.');
            }

            $sessionKey = $this->sessionAttemptKey($quiz->id);
            $attempt = $request->session()->get($sessionKey);
            $submittedToken = (string) $request->input('attempt_token', '');

            if (!is_array($attempt) || empty($attempt['token']) || !hash_equals((string) $attempt['token'], $submittedToken)) {
                return redirect()
                    ->route('user.quiz.show', $quiz)
                    ->with('error', 'Sesi pengerjaan quiz tidak valid atau jawaban sudah pernah dikumpulkan.');
            }

            $startedAt = (int) $attempt['started_at'];
            $elapsedSeconds = max(0, now()->timestamp - $startedAt);
            $maxAllowedSeconds = ($quiz->durasi * 60) + 60; // toleransi 60 detik untuk auto-submit jaringan

            // Konsumsi sesi segera agar tidak bisa kirim ulang
            $request->session()->forget($sessionKey);

            if ($elapsedSeconds > $maxAllowedSeconds) {
                return redirect()
                    ->route('user.quiz.show', $quiz)
                    ->with('error', 'Waktu pengerjaan telah melebihi batas yang ditentukan.');
            }

            $daftarSoal = $quiz->daftar_soal ?? [];
            $totalSoal = count($daftarSoal);
            $jawabanInput = $request->input('jawaban', []);

            $jawabanTersimpan = [];
            $nilaiEssay = [];
            $totalAutoScore = 0.0;
            $hasEssay = false;

            foreach ($daftarSoal as $index => $soal) {
                $tipe = $soal['tipe'] ?? Quiz::TIPE_PILIHAN_GANDA;

                if ($tipe === Quiz::TIPE_ESSAY) {
                    $hasEssay = true;
                    $teks = trim((string) ($jawabanInput[$index] ?? ''));
                    $jawabanTersimpan[$index] = $teks !== '' ? $teks : null;
                    $nilaiEssay[$index] = null;
                } elseif ($tipe === Quiz::TIPE_MATCHING) {
                    $pasangan = $soal['pasangan'] ?? [];
                    $inputPairs = is_array($jawabanInput[$index] ?? null) ? $jawabanInput[$index] : [];
                    $savedPairs = [];
                    $matched = 0;

                    foreach ($pasangan as $pIdx => $pair) {
                        $chosen = trim((string) ($inputPairs[$pIdx] ?? ''));
                        $savedPairs[$pIdx] = $chosen !== '' ? $chosen : null;

                        if ($chosen !== '' && $chosen === trim((string) ($pair['kanan'] ?? ''))) {
                            $matched++;
                        }
                    }

                    $jawabanTersimpan[$index] = $savedPairs;
                    $pairCount = count($pasangan);
                    $totalAutoScore += $pairCount > 0 ? (($matched / $pairCount) * 100) : 0;
                } else {
                    $pilihanSiswa = isset($jawabanInput[$index]) ? (string) $jawabanInput[$index] : null;

                    if (!in_array($pilihanSiswa, ['A', 'B', 'C', 'D'], true)) {
                        $pilihanSiswa = null;
                    }

                    $jawabanTersimpan[$index] = $pilihanSiswa;

                    if ($pilihanSiswa !== null && $pilihanSiswa === ($soal['kunci_jawaban'] ?? '')) {
                        $totalAutoScore += 100;
                    }
                }
            }

            $nilai = $totalSoal > 0 ? (int) round($totalAutoScore / $totalSoal) : 0;
            $waktuPengerjaan = min($quiz->durasi, max(1, (int) ceil($elapsedSeconds / 60)));

            $hasil = HasilQuiz::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'jawaban' => $jawabanTersimpan,
                'nilai_essay' => $hasEssay ? $nilaiEssay : null,
                'nilai' => $nilai,
                'status_penilaian' => $hasEssay ? HasilQuiz::STATUS_MENUNGGU_KOREKSI : HasilQuiz::STATUS_SELESAI,
                'waktu_pengerjaan' => $waktuPengerjaan,
            ]);

            return redirect()
                ->route('user.quiz.hasil', $hasil)
                ->with('success', $hasEssay
                    ? 'Jawaban quiz berhasil dikumpulkan! Soal essay menunggu koreksi dari guru.'
                    : 'Jawaban quiz berhasil dikumpulkan!');
        } finally {
            $lock->release();
        }
    }

    public function hasil(Request $request, HasilQuiz $hasil)
    {
        abort_unless($hasil->user_id === $request->user()->id, 403);

        $hasil->load('quiz.kategori');
        $quiz = $hasil->quiz;
        $daftarSoal = $quiz->daftar_soal ?? [];
        $jawabanSiswa = $hasil->jawaban ?? [];
        $nilaiEssay = $hasil->nilai_essay ?? [];

        $reviewItems = [];
        $jumlahBenar = 0;
        $jumlahSalah = 0;
        $jumlahEssay = 0;

        foreach ($daftarSoal as $index => $soal) {
            $tipe = $soal['tipe'] ?? Quiz::TIPE_PILIHAN_GANDA;
            $pembahasan = $soal['pembahasan'] ?: 'Pelajari kembali materi terkait untuk memahami konsep pada soal ini.';

            if ($tipe === Quiz::TIPE_ESSAY) {
                $jumlahEssay++;
                $skorEssay = $nilaiEssay[$index] ?? null;

                $reviewItems[] = [
                    'nomor' => $index + 1,
                    'tipe' => $tipe,
                    'pertanyaan' => $soal['pertanyaan'] ?? '',
                    'jawaban_essay' => $jawabanSiswa[$index] ?? null,
                    'kata_kunci' => $soal['kata_kunci'] ?? '',
                    'skor_essay' => $skorEssay,
                    'is_correct' => $skorEssay !== null ? ((int) $skorEssay >= 60) : null,
                    'pembahasan' => $pembahasan,
                ];
            } elseif ($tipe === Quiz::TIPE_MATCHING) {
                $pasangan = $soal['pasangan'] ?? [];
                $savedPairs = is_array($jawabanSiswa[$index] ?? null) ? $jawabanSiswa[$index] : [];
                $detailPairs = [];
                $matched = 0;

                foreach ($pasangan as $pIdx => $pair) {
                    $chosen = $savedPairs[$pIdx] ?? null;
                    $right = $pair['kanan'] ?? '';
                    $pairOk = $chosen !== null && $chosen === $right;
                    if ($pairOk) {
                        $matched++;
                    }
                    $detailPairs[] = [
                        'kiri' => $pair['kiri'] ?? '-',
                        'kanan_benar' => $right,
                        'kanan_siswa' => $chosen ?? 'Tidak dijawab',
                        'is_correct' => $pairOk,
                    ];
                }

                $allMatched = count($pasangan) > 0 && $matched === count($pasangan);
                if ($allMatched) {
                    $jumlahBenar++;
                } else {
                    $jumlahSalah++;
                }

                $reviewItems[] = [
                    'nomor' => $index + 1,
                    'tipe' => $tipe,
                    'pertanyaan' => $soal['pertanyaan'] ?? '',
                    'pairs' => $detailPairs,
                    'matched' => $matched,
                    'total_pairs' => count($pasangan),
                    'is_correct' => $allMatched,
                    'pembahasan' => $pembahasan,
                ];
            } else {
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
                    'tipe' => $tipe,
                    'pertanyaan' => $soal['pertanyaan'] ?? '',
                    'pilihan_siswa' => $pilihanSiswa,
                    'teks_siswa' => $pilihanSiswa ? ($pilihanList[$pilihanSiswa] ?? '-') : 'Tidak dijawab',
                    'kunci_jawaban' => $kunci,
                    'teks_kunci' => $pilihanList[$kunci] ?? '-',
                    'is_correct' => $isCorrect,
                    'pembahasan' => $pembahasan,
                ];
            }
        }

        $totalSoal = count($daftarSoal);

        return view('user.quiz.hasil', compact(
            'hasil',
            'quiz',
            'reviewItems',
            'jumlahBenar',
            'jumlahSalah',
            'jumlahEssay',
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

    private function sessionAttemptKey(int $quizId): string
    {
        return "quiz_attempt_{$quizId}";
    }
}
