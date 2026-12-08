<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilQuiz;
use App\Models\Quiz;
use App\Models\User;
use App\Exports\RekapNilaiExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RekapNilaiController extends Controller
{
    public function index(Request $request)
    {
        $semester = $request->query('semester');
        $rombel = $request->query('rombel');
        $quizId = $request->query('quiz_id');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = $this->filteredQuery($semester, $rombel, $quizId, $search);

        $allMatching = (clone $baseQuery)->with('quiz')->get();
        $totalPengerjaan = $allMatching->count();
        $rataRata = $totalPengerjaan > 0 ? (int) round($allMatching->avg('nilai')) : 0;
        $nilaiTertinggi = $totalPengerjaan > 0 ? (int) $allMatching->max('nilai') : 0;
        $jumlahLulus = $allMatching->filter(fn (HasilQuiz $h): bool => $h->isLulus())->count();

        $rekaps = $baseQuery->latest()->paginate(15)->withQueryString();
        $quizzes = Quiz::orderBy('judul')->get();
        $daftarRombel = User::DAFTAR_ROMBEL;

        return view('admin.rekap.index', compact(
            'rekaps',
            'quizzes',
            'daftarRombel',
            'semester',
            'rombel',
            'quizId',
            'search',
            'totalPengerjaan',
            'rataRata',
            'nilaiTertinggi',
            'jumlahLulus'
        ));
    }

    public function export(Request $request)
    {
        $semester = $request->query('semester');
        $rombel = $request->query('rombel');
        $quizId = $request->query('quiz_id');
        $search = trim((string) $request->query('q', ''));

        return Excel::download(
            new RekapNilaiExport($semester, $rombel, $quizId, $search),
            'rekap_nilai.xlsx'
        );
    }

    private function filteredQuery($semester, $rombel, $quizId, $search)
    {
        $query = HasilQuiz::with(['user', 'quiz.kategori'])
            ->whereHas('user', function ($q) {
                $q->where('role', 'user');
            });

        if ($semester) {
            $query->whereHas('quiz', function ($q) use ($semester) {
                $q->where('semester', $semester);
            });
        }

        if ($rombel) {
            $query->whereHas('user', function ($q) use ($rombel) {
                $q->where('rombel', $rombel);
            });
        }

        if ($quizId) {
            $query->where('quiz_id', $quizId);
        }

        if ($search != '') {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
