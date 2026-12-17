<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SiswaController extends Controller
{
    
public function index(Request $request)
{
    $search = trim((string) $request->query('q', ''));
    $rombelId = $request->query('rombel_id');
    $rayon = trim((string) $request->query('rayon', ''));

    $query = User::where('role', 'user')
        ->with(['siswa.rombel'])
        ->withCount(['materiSelesais', 'hasilQuizzes'])
        ->latest();

    // Pencarian nama, NIS, email, dan rayon
    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhereHas('siswa', function ($sq) use ($search) {
                    $sq->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('rayon', 'like', "%{$search}%");
                });
        });
    }

    // Filter berdasarkan rombel
    if ($rombelId) {
        $query->whereHas('siswa', function ($sq) use ($rombelId) {
            $sq->where('rombel_id', $rombelId);
        });
    }

    // Filter berdasarkan rayon manual
    if ($rayon !== '') {
        $query->whereHas('siswa', function ($sq) use ($rayon) {
            $sq->where('rayon', 'like', "%{$rayon}%");
        });
    }

    $siswas = $query->paginate(10)->withQueryString();
    $rombels = Rombel::orderBy('nama_rombel')->get();

    return view('admin.siswa.index', compact(
        'siswas',
        'rombels',
        'search',
        'rombelId'
    ));
}

    public function create()
    {
        return view('admin.siswa.create', [
            'rombels' => Rombel::orderBy('nama_rombel')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'digits:8', 'unique:users,nis', 'unique:siswa,nis'],
            'rombel_id' => ['required', 'exists:rombel,id'],
            'rayon' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:15'],
        ], [
            'nis.digits' => 'NIS harus terdiri dari 8 digit.',
            'nis.unique' => 'NIS sudah terdaftar pada data siswa.',
            'email.unique' => 'Email sudah terdaftar.',
        ]);

        $rombel = Rombel::findOrFail($validated['rombel_id']);

        DB::transaction(function () use ($validated, $rombel) {
            $user = User::create([
                'name' => $validated['name'],
                'nis' => $validated['nis'],
                'rombel' => $rombel->nama_rombel,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'user',
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $validated['nis'],
                'nama_lengkap' => $validated['name'],
                'rombel_id' => $rombel->id,
                'rayon' => $validated['rayon'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(User $siswa)
    {
        abort_unless($siswa->isUser(), 404);

        $siswa->load('siswa');

        return view('admin.siswa.edit', [
            'siswa' => $siswa,
            'rombels' => Rombel::orderBy('nama_rombel')->get(),
        ]);
    }

    public function update(Request $request, User $siswa)
    {
        abort_unless($siswa->isUser(), 404);

        $siswa->load('siswa');
        $siswaRecordId = $siswa->siswa?->id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => [
                'required',
                'digits:8',
                Rule::unique('users', 'nis')->ignore($siswa->id),
                Rule::unique('siswa', 'nis')->ignore($siswaRecordId),
            ],
            'rombel_id' => ['required', 'exists:rombel,id'],
            'rayon' => ['nullable', 'string', 'max:100'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($siswa->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:15'],
        ], [
            'nis.digits' => 'NIS harus terdiri dari 8 digit.',
            'nis.unique' => 'NIS sudah digunakan siswa lain.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        $rombel = Rombel::findOrFail($validated['rombel_id']);

        DB::transaction(function () use ($siswa, $validated, $rombel) {
            $userPayload = [
                'name' => $validated['name'],
                'nis' => $validated['nis'],
                'rombel' => $rombel->nama_rombel,
                'email' => $validated['email'],
            ];

            if (!empty($validated['password'])) {
                $userPayload['password'] = $validated['password'];
            }

            $siswa->update($userPayload);

            Siswa::updateOrCreate(
                ['user_id' => $siswa->id],
                [
                    'nis' => $validated['nis'],
                    'nama_lengkap' => $validated['name'],
                    'rombel_id' => $rombel->id,
                    'rayon' => $validated['rayon'] ?? null,
                    'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                    'no_hp' => $validated['no_hp'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                ]
            );
        });

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(User $siswa)
    {
        abort_unless($siswa->isUser(), 404);

        if ($siswa->foto_profil && Storage::disk('public')->exists($siswa->foto_profil)) {
            Storage::disk('public')->delete($siswa->foto_profil);
        }

        $siswa->delete();

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ], [
            'file.required' => 'Pilih file Excel atau CSV terlebih dahulu.',
            'file.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
        ]);

        try {
            $spreadsheet = IOFactory::load(
                $request->file('file')->getRealPath()
            );
        } catch (\Throwable $e) {
            return back()->with(
                'error',
                'File tidak dapat dibaca. Pastikan format Excel/CSV valid.'
            );
        }

        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

        if (count($rows) < 2) {
            return back()->with(
                'error',
                'File kosong atau tidak memiliki baris data siswa.'
            );
        }

        $rawHeaders = array_map(
            fn ($h) => strtolower(trim((string) $h)),
            $rows[0]
        );

        $colMap = [];

        foreach ($rawHeaders as $idx => $header) {
            $normalized = str_replace([' ', '-'], '_', $header);
            $colMap[$normalized] = $idx;
        }

        $namaCol = $colMap['nama_lengkap'] ?? $colMap['nama'] ?? $colMap['name'] ?? null;
        $nisCol = $colMap['nis'] ?? null;
        $emailCol = $colMap['email'] ?? null;
        $rombelCol = $colMap['rombel'] ?? null;
        $rayonCol = $colMap['rayon'] ?? null;
        $jkCol = $colMap['jenis_kelamin'] ?? $colMap['jk'] ?? null;
        $hpCol = $colMap['no_hp'] ?? $colMap['hp'] ?? null;
        $alamatCol = $colMap['alamat'] ?? null;
        $passCol = $colMap['password'] ?? null;

        if (
            $namaCol === null ||
            $nisCol === null ||
            $emailCol === null ||
            $rombelCol === null
        ) {
            return back()->with(
                'error',
                'Header kolom wajib minimal: nama_lengkap, nis, email, rombel.'
            );
        }

        $rombelMap = Rombel::all()->keyBy(
            fn ($r) => strtolower(trim($r->nama_rombel))
        );

        $existingNis = array_flip(
            User::whereNotNull('nis')->pluck('nis')
                ->merge(Siswa::pluck('nis'))
                ->map(fn ($v) => (string) $v)
                ->all()
        );

        $existingEmails = array_flip(
            User::pluck('email')
                ->map(fn ($v) => strtolower((string) $v))
                ->all()
        );

        $seenNis = [];
        $seenEmails = [];
        $imported = 0;
        $errors = [];

        foreach (array_slice($rows, 1, null, true) as $rowIdx => $row) {
            $lineNumber = $rowIdx + 1;

            $nama = trim((string) ($row[$namaCol] ?? ''));
            $nis = trim((string) ($row[$nisCol] ?? ''));
            $email = strtolower(trim((string) ($row[$emailCol] ?? '')));
            $rombelNama = trim((string) ($row[$rombelCol] ?? ''));

            $rayonNama = $rayonCol !== null
                ? trim((string) ($row[$rayonCol] ?? ''))
                : '';

            $jk = $jkCol !== null
                ? strtoupper(trim((string) ($row[$jkCol] ?? '')))
                : '';

            $noHp = $hpCol !== null
                ? trim((string) ($row[$hpCol] ?? ''))
                : null;

            $alamat = $alamatCol !== null
                ? trim((string) ($row[$alamatCol] ?? ''))
                : null;

            $password = $passCol !== null
                ? trim((string) ($row[$passCol] ?? ''))
                : '';

            if ($nama === '' && $nis === '' && $email === '' && $rombelNama === '') {
                continue;
            }

            if ($nama === '') {
                $errors[] = "Baris {$lineNumber}: Nama lengkap wajib diisi.";
                continue;
            }

            if (!preg_match('/^\d{8}$/', $nis)) {
                $errors[] = "Baris {$lineNumber}: NIS '{$nis}' harus tepat 8 digit angka.";
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Baris {$lineNumber}: Format email '{$email}' tidak valid.";
                continue;
            }

            if (isset($existingNis[$nis]) || isset($seenNis[$nis])) {
                $errors[] = "Baris {$lineNumber}: NIS {$nis} duplikat atau sudah terdaftar.";
                continue;
            }

            if (isset($existingEmails[$email]) || isset($seenEmails[$email])) {
                $errors[] = "Baris {$lineNumber}: Email {$email} duplikat atau sudah terdaftar.";
                continue;
            }

            $rombel = $rombelMap->get(strtolower($rombelNama));

            if (!$rombel) {
                $errors[] = "Baris {$lineNumber}: Rombel '{$rombelNama}' belum terdaftar di Kelola Rombel.";
                continue;
            }

            if ($jk !== '' && !in_array($jk, ['L', 'P'], true)) {
                $errors[] = "Baris {$lineNumber}: Jenis kelamin harus 'L' atau 'P' (atau kosongkan).";
                continue;
            }

            if ($password === '') {
                $password = $nis;
            } elseif (strlen($password) < 8 || strlen($password) > 15) {
                $errors[] = "Baris {$lineNumber}: Password harus 8-15 karakter.";
                continue;
            }

            DB::transaction(function () use (
                $nama,
                $nis,
                $email,
                $rombel,
                $rayonNama,
                $jk,
                $noHp,
                $alamat,
                $password
            ) {
                $user = User::create([
                    'name' => $nama,
                    'nis' => $nis,
                    'rombel' => $rombel->nama_rombel,
                    'email' => $email,
                    'password' => $password,
                    'role' => 'user',
                ]);

                Siswa::create([
                    'user_id' => $user->id,
                    'nis' => $nis,
                    'nama_lengkap' => $nama,
                    'rombel_id' => $rombel->id,
                    'rayon' => $rayonNama !== '' ? $rayonNama : null,
                    'jenis_kelamin' => $jk !== '' ? $jk : null,
                    'no_hp' => $noHp !== '' ? $noHp : null,
                    'alamat' => $alamat !== '' ? $alamat : null,
                ]);
            });

            $seenNis[$nis] = true;
            $seenEmails[$email] = true;
            $imported++;
        }

        if ($imported === 0 && !empty($errors)) {
            return back()
                ->with('error', 'Import gagal. Tidak ada data siswa yang berhasil diimpor.')
                ->with('import_errors', $errors);
        }

        if (!empty($errors)) {
            return back()
                ->with(
                    'success',
                    "Berhasil mengimpor {$imported} siswa. Terdapat " . count($errors) . ' baris yang dilewati.'
                )
                ->with('import_errors', $errors);
        }

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', "Berhasil mengimpor {$imported} data siswa.");
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [
            'nama_lengkap',
            'nis',
            'email',
            'rombel',
            'rayon',
            'jenis_kelamin',
            'password'
        ];

        $sample = [
            'Budi Santoso',
            '12511499',
            'budi.santoso@smkwikrama.sch.id',
            'PPLG XI-1',
            'Cicurug 1',
            'L',
            'siswa123'
        ];

        $sheet->fromArray([$headers, $sample], null, 'A1');

        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'template_import_siswa.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
