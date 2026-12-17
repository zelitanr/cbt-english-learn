<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HasilQuiz;
use App\Models\Materi;
use App\Models\MateriSelesai;
use App\Models\Quiz;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('siswa.rombel');

        $totalMateri = Materi::count();

        $completedMateriIds = MateriSelesai::where('user_id', $user->id)
            ->pluck('materi_id')
            ->all();

        $materiSelesaiCount = count($completedMateriIds);
        $materiBelumCount = max(0, $totalMateri - $materiSelesaiCount);

        $totalQuiz = Quiz::count();

        $quizDikerjakanCount = HasilQuiz::where('user_id', $user->id)
            ->distinct('quiz_id')
            ->count('quiz_id');

        $progressQuizPercent = 0;
        if ($totalQuiz > 0) {
            $progressQuizPercent = ($quizDikerjakanCount / $totalQuiz) * 100;
        }

        $hasilTerakhir = HasilQuiz::with('quiz')
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        $materiTerbaru = Materi::with('kategori')
            ->latest()
            ->take(2)
            ->get();

        $quizTersedia = Quiz::with('kategori')
            ->latest()
            ->take(4)
            ->get();

        return view('user.dashboard', compact(
            'user',
            'totalMateri',
            'completedMateriIds',
            'materiSelesaiCount',
            'materiBelumCount',
            'totalQuiz',
            'quizDikerjakanCount',
            'progressQuizPercent',
            'hasilTerakhir',
            'materiTerbaru',
            'quizTersedia'
        ));
    }
}