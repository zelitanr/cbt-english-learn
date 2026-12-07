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

        $recentHasil = HasilQuiz::with(['user', 'quiz'])
            ->latest()
            ->take(5)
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
            'recentHasil',
            'recentMateri'
        ));
    }
}
