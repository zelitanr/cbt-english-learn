<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RekapNilaiExport;
use App\Http\Controllers\Controller;
use App\Models\HasilQuiz;
use App\Models\Quiz;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RekapNilaiController extends Controller
{
    public function index(Request $request)
    {
        $semester = $request->query('semester');
        $rombelId = $request->query('rombel_id');
        $rayon = trim((string) $request->query('rayon', ''));
        $quizId = $request->query('quiz_id');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = $this->filteredHasilQuery(
            $semester,
            $rombelId,
            $rayon,
            $quizId,
            $search
        );

        $allMatching = (clone $baseQuery)->with('quiz')->get();

        $totalPengerjaan = $allMatching->count();
        $rataRata = $totalPengerjaan > 0
            ? (int) round($allMatching->avg('nilai'))
            : 0;

        $nilaiTertinggi = $totalPengerjaan > 0
            ? (int) $allMatching->max('nilai')
            : 0;

        $jumlahLulus = $allMatching
            ->filter(fn (HasilQuiz $h): bool => $h->isLulus())
            ->count();

        // Filter hasil quiz untuk menghitung rekap setiap siswa
        $hasilFilter = function (Builder $hq) use ($semester, $quizId) {
            if ($semester) {
                $hq->whereHas('quiz', function (Builder $qq) use ($semester) {
                    $qq->where('semester', $semester);
                });
            }

            if ($quizId) {
                $hq->where('quiz_id', $quizId);
            }
        };

        // Daftar siswa unik, setiap nama hanya tampil satu kali
        $siswaQuery = User::where('role', 'user')
            ->whereHas('hasilQuizzes', $hasilFilter)
            ->with(['siswa.rombel'])
            ->withCount([
                'hasilQuizzes as total_quiz' => $hasilFilter,
            ])
            ->withAvg([
                'hasilQuizzes as rata_nilai' => $hasilFilter,
            ], 'nilai')
            ->withMax([
                'hasilQuizzes as nilai_tertinggi' => $hasilFilter,
            ], 'nilai')
            ->withCount([
                'hasilQuizzes as menunggu_koreksi_count' => function (Builder $hq) use ($hasilFilter) {
                    $hasilFilter($hq);
                    $hq->where(
                        'status_penilaian',
                        HasilQuiz::STATUS_MENUNGGU_KOREKSI
                    );
                },
            ])
            ->withMax([
                'hasilQuizzes as terakhir_mengerjakan' => $hasilFilter,
            ], 'created_at');

        // Filter berdasarkan rombel
        if ($rombelId) {
            $siswaQuery->whereHas('siswa', function (Builder $sq) use ($rombelId) {
                $sq->where('rombel_id', $rombelId);
            });
        }

        // Filter berdasarkan rayon teks manual
        if ($rayon !== '') {
            $siswaQuery->whereHas('siswa', function (Builder $sq) use ($rayon) {
                $sq->where('rayon', 'like', "%{$rayon}%");
            });
        }

        // Pencarian nama dan NIS
        if ($search !== '') {
            $siswaQuery->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function (Builder $sq) use ($search) {
                        $sq->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%");
                    });
            });
        }

        $rekapSiswas = $siswaQuery
            ->orderByDesc('terakhir_mengerjakan')
            ->paginate(15)
            ->withQueryString();

        $quizzes = Quiz::orderBy('judul')->get();
        $rombels = Rombel::orderBy('nama_rombel')->get();

        return view('admin.rekap.index', compact(
            'rekapSiswas',
            'quizzes',
            'rombels',
            'semester',
            'rombelId',
            'rayon',
            'quizId',
            'search',
            'totalPengerjaan',
            'rataRata',
            'nilaiTertinggi',
            'jumlahLulus'
        ));
    }

    public function siswa(Request $request, User $user)
    {
        abort_unless($user->isUser(), 404);

        $user->load(['siswa.rombel']);

        $semester = $request->query('semester');
        $quizId = $request->query('quiz_id');

        $query = HasilQuiz::with(['quiz.kategori'])
            ->where('user_id', $user->id)
            ->latest();

        if ($semester) {
            $query->whereHas('quiz', function (Builder $q) use ($semester) {
                $q->where('semester', $semester);
            });
        }

        if ($quizId) {
            $query->where('quiz_id', $quizId);
        }

        $hasils = $query->paginate(15)->withQueryString();

        $quizzes = Quiz::orderBy('judul')->get();

        $allUserHasils = HasilQuiz::with('quiz')
            ->where('user_id', $user->id)
            ->get();

        $totalQuizDikerjakan = $allUserHasils->count();

        $rataRataSiswa = $totalQuizDikerjakan > 0
            ? (int) round($allUserHasils->avg('nilai'))
            : 0;

        $nilaiTertinggiSiswa = $totalQuizDikerjakan > 0
            ? (int) $allUserHasils->max('nilai')
            : 0;

        return view('admin.rekap.siswa', compact(
            'user',
            'hasils',
            'quizzes',
            'semester',
            'quizId',
            'totalQuizDikerjakan',
            'rataRataSiswa',
            'nilaiTertinggiSiswa'
        ));
    }

    public function detail(HasilQuiz $hasil)
    {
        $hasil->load([
            'user.siswa.rombel',
            'quiz.kategori',
        ]);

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

            if ($tipe === Quiz::TIPE_ESSAY) {
                $jumlahEssay++;

                $reviewItems[] = [
                    'index' => $index,
                    'nomor' => $index + 1,
                    'tipe' => $tipe,
                    'pertanyaan' => $soal['pertanyaan'] ?? '',
                    'jawaban_essay' => $jawabanSiswa[$index] ?? null,
                    'kata_kunci' => $soal['kata_kunci'] ?? '',
                    'skor_essay' => $nilaiEssay[$index] ?? null,
                    'pembahasan' => $soal['pembahasan'] ?? '',
                ];
            } elseif ($tipe === Quiz::TIPE_MATCHING) {
                $pasangan = $soal['pasangan'] ?? [];

                $savedPairs = is_array($jawabanSiswa[$index] ?? null)
                    ? $jawabanSiswa[$index]
                    : [];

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

                $allMatched = count($pasangan) > 0
                    && $matched === count($pasangan);

                if ($allMatched) {
                    $jumlahBenar++;
                } else {
                    $jumlahSalah++;
                }

                $reviewItems[] = [
                    'index' => $index,
                    'nomor' => $index + 1,
                    'tipe' => $tipe,
                    'pertanyaan' => $soal['pertanyaan'] ?? '',
                    'pairs' => $detailPairs,
                    'matched' => $matched,
                    'total_pairs' => count($pasangan),
                    'is_correct' => $allMatched,
                    'pembahasan' => $soal['pembahasan'] ?? '',
                ];
            } else {
                $pilihanSiswa = $jawabanSiswa[$index] ?? null;
                $kunci = $soal['kunci_jawaban'] ?? '';

                $isCorrect = $pilihanSiswa !== null
                    && $pilihanSiswa === $kunci;

                if ($isCorrect) {
                    $jumlahBenar++;
                } else {
                    $jumlahSalah++;
                }

                $pilihanList = $soal['pilihan'] ?? [];

                $reviewItems[] = [
                    'index' => $index,
                    'nomor' => $index + 1,
                    'tipe' => $tipe,
                    'pertanyaan' => $soal['pertanyaan'] ?? '',
                    'pilihan_siswa' => $pilihanSiswa,
                    'teks_siswa' => $pilihanSiswa
                        ? ($pilihanList[$pilihanSiswa] ?? '-')
                        : 'Tidak dijawab',
                    'kunci_jawaban' => $kunci,
                    'teks_kunci' => $pilihanList[$kunci] ?? '-',
                    'is_correct' => $isCorrect,
                    'pembahasan' => $soal['pembahasan'] ?? '',
                ];
            }
        }

        return view('admin.rekap.detail', compact(
            'hasil',
            'quiz',
            'reviewItems',
            'jumlahBenar',
            'jumlahSalah',
            'jumlahEssay'
        ));
    }

    public function simpanNilaiEssay(Request $request, HasilQuiz $hasil)
    {
        $hasil->load('quiz');

        $quiz = $hasil->quiz;
        $daftarSoal = $quiz->daftar_soal ?? [];
        $jawabanSiswa = $hasil->jawaban ?? [];

        $essayIndices = [];

        foreach ($daftarSoal as $idx => $soal) {
            if (($soal['tipe'] ?? Quiz::TIPE_PILIHAN_GANDA) === Quiz::TIPE_ESSAY) {
                $essayIndices[] = $idx;
            }
        }

        $rules = [
            'catatan_guru' => ['nullable', 'string', 'max:1000'],
        ];

        foreach ($essayIndices as $idx) {
            $rules["nilai_essay.{$idx}"] = [
                'required',
                'integer',
                'min:0',
                'max:100',
            ];
        }

        $validated = $request->validate($rules);

        $nilaiEssayInput = $validated['nilai_essay'] ?? [];
        $savedEssayScores = [];
        $totalScore = 0.0;
        $totalSoal = count($daftarSoal);

        foreach ($daftarSoal as $index => $soal) {
            $tipe = $soal['tipe'] ?? Quiz::TIPE_PILIHAN_GANDA;

            if ($tipe === Quiz::TIPE_ESSAY) {
                $score = (int) ($nilaiEssayInput[$index] ?? 0);

                $savedEssayScores[$index] = $score;
                $totalScore += $score;
            } elseif ($tipe === Quiz::TIPE_MATCHING) {
                $pasangan = $soal['pasangan'] ?? [];

                $savedPairs = is_array($jawabanSiswa[$index] ?? null)
                    ? $jawabanSiswa[$index]
                    : [];

                $matched = 0;

                foreach ($pasangan as $pIdx => $pair) {
                    if (($savedPairs[$pIdx] ?? null) === ($pair['kanan'] ?? '')) {
                        $matched++;
                    }
                }

                $pairCount = count($pasangan);

                $totalScore += $pairCount > 0
                    ? (($matched / $pairCount) * 100)
                    : 0;
            } else {
                if (($jawabanSiswa[$index] ?? null) === ($soal['kunci_jawaban'] ?? '')) {
                    $totalScore += 100;
                }
            }
        }

        $nilaiAkhir = $totalSoal > 0
            ? (int) round($totalScore / $totalSoal)
            : 0;

        $hasil->update([
            'nilai_essay' => !empty($savedEssayScores)
                ? $savedEssayScores
                : null,
            'nilai' => $nilaiAkhir,
            'status_penilaian' => HasilQuiz::STATUS_SELESAI,
            'catatan_guru' => $validated['catatan_guru'] ?? null,
        ]);

        return redirect()
            ->route('admin.rekap.detail', $hasil)
            ->with(
                'success',
                "Penilaian essay disimpan. Nilai akhir diperbarui menjadi {$nilaiAkhir}/100."
            );
    }

    public function export(Request $request)
    {
        $semester = $request->query('semester');
        $rombelId = $request->query('rombel_id');
        $rayon = trim((string) $request->query('rayon', ''));
        $quizId = $request->query('quiz_id');
        $search = trim((string) $request->query('q', ''));

        return Excel::download(
            new RekapNilaiExport(
                $semester,
                $rombelId,
                $rayon,
                $quizId,
                $search
            ),
            'rekap_nilai.xlsx'
        );
    }

    private function filteredHasilQuery(
        $semester,
        $rombelId,
        $rayon,
        $quizId,
        $search
    ): Builder {
        $query = HasilQuiz::with([
            'user.siswa.rombel',
            'quiz.kategori',
        ])->whereHas('user', function ($q) {
            $q->where('role', 'user');
        });

        if ($semester) {
            $query->whereHas('quiz', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }

        if ($rombelId) {
            $query->whereHas('user.siswa', function ($q) use ($rombelId) {
                $q->where('rombel_id', $rombelId);
            });
        }

        // Filter Rayon berdasarkan teks pada tabel siswa
        if ($rayon !== '') {
            $query->whereHas('user.siswa', function ($q) use ($rayon) {
                $q->where('rayon', 'like', "%{$rayon}%");
            });
        }

        if ($quizId) {
            $query->where('quiz_id', $quizId);
        }

        if ($search !== '') {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function ($sq) use ($search) {
                        $sq->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%");
                    });
            });
        }

        return $query;
    }
}
