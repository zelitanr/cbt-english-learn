<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load(['siswa.rombel', 'siswa.rayon']);

        return view('profile.show', [
            'user' => $user,
        ]);
    }

    public function edit(Request $request)
    {
        $user = $request->user()->load(['siswa.rombel', 'siswa.rayon']);

        return view('profile.edit', [
            'user' => $user,
            'rombels' => Rombel::orderBy('nama_rombel')->get(),
            'rayons' => Rayon::orderBy('nama_rayon')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user()->load('siswa');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'foto_profil' => ['nullable', 'image', 'max:2048'],
        ];

        if ($user->isUser()) {
            $siswaId = $user->siswa?->id;
            $rules['nis'] = [
                'required',
                'digits:8',
                Rule::unique('users', 'nis')->ignore($user->id),
                Rule::unique('siswa', 'nis')->ignore($siswaId),
            ];
            $rules['rombel_id'] = ['required', 'exists:rombel,id'];
            $rules['rayon_id'] = ['nullable', 'exists:rayon,id'];
            $rules['no_hp'] = ['nullable', 'string', 'max:20'];
            $rules['alamat'] = ['nullable', 'string', 'max:500'];
        }

        $validated = $request->validate($rules, [
            'nis.digits' => 'NIS harus terdiri dari 8 digit.',
        ]);

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $validated['foto_profil'] = $request->file('foto_profil')->store('profiles', 'public');
        }

        DB::transaction(function () use ($user, $validated) {
            $userPayload = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (isset($validated['foto_profil'])) {
                $userPayload['foto_profil'] = $validated['foto_profil'];
            }

            if ($user->isUser()) {
                $rombel = Rombel::find($validated['rombel_id']);
                $userPayload['nis'] = $validated['nis'];
                $userPayload['rombel'] = $rombel?->nama_rombel;

                Siswa::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nis' => $validated['nis'],
                        'nama_lengkap' => $validated['name'],
                        'rombel_id' => $validated['rombel_id'],
                        'rayon_id' => $validated['rayon_id'] ?? null,
                        'no_hp' => $validated['no_hp'] ?? null,
                        'alamat' => $validated['alamat'] ?? null,
                    ]
                );
            }

            $user->update($userPayload);
        });

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
}
