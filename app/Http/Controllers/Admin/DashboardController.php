<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilQuiz;
use App\Models\Kategori;
use App\Models\Materi;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSiswa = User::where('role', 'user')->count();

        $totalMateri = Materi::count();

        $totalKategori = Kategori::count();

        $totalQuiz = Quiz::count();

        $totalPengerjaan = HasilQuiz::count();

        $rataRataNilai = (int) round((float) HasilQuiz::avg('nilai'));

        $menungguKoreksi = HasilQuiz::where(
            'status_penilaian',
            HasilQuiz::STATUS_MENUNGGU_KOREKSI
        )->count();

        // Tampilkan setiap siswa hanya 1 kali
        // pada ringkasan nilai quiz terbaru
        $siswaNilaiTerbaru = User::where('role', 'user')
            ->whereHas('hasilQuizzes')
            ->with(['siswa.rombel'])
            ->withCount('hasilQuizzes')
            ->withAvg('hasilQuizzes', 'nilai')
            ->withMax('hasilQuizzes', 'nilai')
            ->withCount([
                'hasilQuizzes as pending_koreksi_count' => fn ($q) =>
                    $q->where(
                        'status_penilaian',
                        HasilQuiz::STATUS_MENUNGGU_KOREKSI
                    ),
            ])
            ->withMax('hasilQuizzes', 'created_at')
            ->orderByDesc('hasil_quizzes_max_created_at')
            ->take(8)
            ->get();

        $recentMateri = Materi::with('kategori')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalMateri',
            'totalKategori',
            'totalQuiz',
            'totalPengerjaan',
            'rataRataNilai',
            'menungguKoreksi',
            'siswaNilaiTerbaru',
            'recentMateri'
        ));
    }
}
