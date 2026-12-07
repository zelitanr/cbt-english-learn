<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Materi;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori');

        $query = Materi::with(['kategori', 'user'])->latest();

        if ($search !== '') {
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        $materis = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.materi.index', compact('materis', 'kategoris', 'search', 'kategoriId'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.materi.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;

        Materi::create($validated);

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Materi $materi)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.materi.edit', compact('materi', 'kategoris'));
    }

    public function update(Request $request, Materi $materi)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
        ]);

        $materi->update($validated);

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        $materi->delete();

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil dihapus.');
    }
}
