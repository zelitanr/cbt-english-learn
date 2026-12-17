<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:15360'],
        ], [
            'gambar.image' => 'File gambar harus berupa gambar yang valid.',
            'gambar.max' => 'Ukuran gambar maksimal 3 MB.',
            'audio.mimes' => 'Format audio harus mp3, wav, ogg, m4a, atau aac.',
            'audio.max' => 'Ukuran file audio maksimal 15 MB.',
        ]);

        $validated['user_id'] = $request->user()->id;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('materi/images', 'public');
        }

        if ($request->hasFile('audio')) {
            $validated['audio'] = $request->file('audio')->store('materi/audio', 'public');
        }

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
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:15360'],
        ], [
            'gambar.image' => 'File gambar harus berupa gambar yang valid.',
            'gambar.max' => 'Ukuran gambar maksimal 3 MB.',
            'audio.mimes' => 'Format audio harus mp3, wav, ogg, m4a, atau aac.',
            'audio.max' => 'Ukuran file audio maksimal 15 MB.',
        ]);

        if ($request->boolean('hapus_gambar') && $materi->gambar) {
            Storage::disk('public')->delete($materi->gambar);
            $validated['gambar'] = null;
        }

        if ($request->hasFile('gambar')) {
            if ($materi->gambar && Storage::disk('public')->exists($materi->gambar)) {
                Storage::disk('public')->delete($materi->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('materi/images', 'public');
        }

        if ($request->boolean('hapus_audio') && $materi->audio) {
            Storage::disk('public')->delete($materi->audio);
            $validated['audio'] = null;
        }

        if ($request->hasFile('audio')) {
            if ($materi->audio && Storage::disk('public')->exists($materi->audio)) {
                Storage::disk('public')->delete($materi->audio);
            }
            $validated['audio'] = $request->file('audio')->store('materi/audio', 'public');
        }

        $materi->update($validated);

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        if ($materi->gambar && Storage::disk('public')->exists($materi->gambar)) {
            Storage::disk('public')->delete($materi->gambar);
        }

        if ($materi->audio && Storage::disk('public')->exists($materi->audio)) {
            Storage::disk('public')->delete($materi->audio);
        }

        $materi->delete();

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil dihapus.');
    }
}
