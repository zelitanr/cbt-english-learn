<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $rombel = $request->query('rombel');

        $query = User::where('role', 'user')
            ->withCount(['materiSelesais', 'hasilQuizzes'])
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($rombel) {
            $query->where('rombel', $rombel);
        }

        $siswas = $query->paginate(10)->withQueryString();
        $daftarRombel = User::DAFTAR_ROMBEL;

        return view('admin.siswa.index', compact('siswas', 'daftarRombel', 'search', 'rombel'));
    }

    public function create()
    {
        return view('admin.siswa.create', [
            'daftarRombel' => User::DAFTAR_ROMBEL,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'digits:8', 'unique:users,nis'],
            'rombel' => ['required', Rule::in(User::DAFTAR_ROMBEL)],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:15'],
        ], [
            'nis.digits' => 'NIS harus terdiri dari 8 digit.',
        ]);

        $validated['role'] = 'user';

        User::create($validated);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(User $siswa)
    {
        abort_unless($siswa->isUser(), 404);

        return view('admin.siswa.edit', [
            'siswa' => $siswa,
            'daftarRombel' => User::DAFTAR_ROMBEL,
        ]);
    }

    public function update(Request $request, User $siswa)
    {
        abort_unless($siswa->isUser(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'digits:8', Rule::unique('users', 'nis')->ignore($siswa->id)],
            'rombel' => ['required', Rule::in(User::DAFTAR_ROMBEL)],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($siswa->id)],
            'password' => ['nullable', 'string', 'min:8', 'max:15'],
        ], [
            'nis.digits' => 'NIS harus terdiri dari 8 digit.',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $siswa->update($validated);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(User $siswa)
    {
        abort_unless($siswa->isUser(), 404);

        if ($siswa->foto_profil && Storage::disk('public')->exists($siswa->foto_profil)) {
            Storage::disk('public')->delete($siswa->foto_profil);
        }

        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
