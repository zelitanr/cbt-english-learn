<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Materi;
use App\Models\MateriSelesai;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori');

        $query = Materi::with('kategori')->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        $materis = $query->paginate(6)->withQueryString();
        $kategoris = Kategori::orderBy('id')->get();

        $completedMateriIds = MateriSelesai::where('user_id', $request->user()->id)
            ->pluck('materi_id')
            ->all();

        return view('user.materi.index', compact(
            'materis',
            'kategoris',
            'search',
            'kategoriId',
            'completedMateriIds'
        ));
    }

    public function show(Request $request, Materi $materi)
    {
        $materi->load(['kategori', 'user']);

        $isCompleted = MateriSelesai::where('user_id', $request->user()->id)
            ->where('materi_id', $materi->id)
            ->exists();

        $nextMateri = Materi::where('id', '>', $materi->id)
            ->orderBy('id')
            ->first();

        return view('user.materi.show', compact('materi', 'isCompleted', 'nextMateri'));
    }

    public function complete(Request $request, Materi $materi)
    {
        MateriSelesai::firstOrCreate([
            'user_id' => $request->user()->id,
            'materi_id' => $materi->id,
        ]);

        $nextMateri = Materi::where('id', '>', $materi->id)
            ->orderBy('id')
            ->first();

        if ($nextMateri) {
            return redirect()
                ->route('user.materi.show', $nextMateri)
                ->with('success', 'Materi "' . $materi->judul . '" ditandai selesai! Lanjut ke materi berikutnya.');
        }

        return redirect()
            ->route('user.materi.index')
            ->with('success', 'Selamat! Materi "' . $materi->judul . '" telah selesai dipelajari.');
    }
}
