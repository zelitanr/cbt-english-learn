<?php

namespace Tests\Feature;

use App\Models\HasilQuiz;
use App\Models\Kategori;
use App\Models\Materi;
use App\Models\Quiz;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnglishLearnFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Guru',
            'email' => 'admin@test.com',
            'password' => 'admin123',
            'role' => 'admin',
        ]);
    }

    private function createRombelAndRayon(): array
    {
        $rombel = Rombel::create([
            'nama_rombel' => 'PPLG XI-2',
            'jurusan' => 'PPLG',
            'tingkat' => 'XI',
        ]);
        $rayon = Rayon::create([
            'nama_rayon' => 'Cicurug 1',
            'pembimbing' => 'Pak Acep',
        ]);

        return [$rombel, $rayon];
    }

    private function createStudent(array $overrides = [], ?Rombel $rombel = null, ?Rayon $rayon = null): User
    {
        $nis = $overrides['nis'] ?? '12511421';
        $name = $overrides['name'] ?? 'Siswa Test';

        $user = User::create(array_merge([
            'name' => $name,
            'nis' => $nis,
            'rombel' => $rombel?->nama_rombel ?? 'PPLG XI-2',
            'email' => 'siswa@test.com',
            'password' => 'siswa123',
            'role' => 'user',
        ], $overrides));

        Siswa::create([
            'user_id' => $user->id,
            'nis' => $nis,
            'nama_lengkap' => $name,
            'rombel_id' => $rombel?->id,
            'rayon_id' => $rayon?->id,
        ]);

        return $user;
    }

    public function test_register_disabled_login_and_profile_with_rombel_rayon(): void
    {
        [$rombel, $rayon] = $this->createRombelAndRayon();
        $rombel2 = Rombel::create(['nama_rombel' => 'PPLG XI-3', 'jurusan' => 'PPLG', 'tingkat' => 'XI']);

        // Register route must be removed
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'Hack'])->assertNotFound();

        $student = $this->createStudent(['email' => 'budi@smkwikrama.sch.id', 'nis' => '12511499', 'name' => 'Budi Santoso'], $rombel, $rayon);

        $this->post('/login', [
            'email' => 'budi@smkwikrama.sch.id',
            'password' => 'siswa123',
        ])->assertRedirect(route('user.dashboard'));

        $this->get(route('admin.dashboard'))->assertForbidden();

        Storage::fake('public');
        $this->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('PPLG XI-2')
            ->assertSee('Cicurug 1');

        $this->put(route('profile.update'), [
            'name' => 'Budi Updated',
            'email' => 'budi@smkwikrama.sch.id',
            'nis' => '12511499',
            'rombel_id' => $rombel2->id,
            'rayon_id' => $rayon->id,
            'foto_profil' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertRedirect(route('profile.show'));

        $student->refresh()->load('siswa');
        $this->assertSame('Budi Updated', $student->name);
        $this->assertSame('PPLG XI-3', $student->rombel);
        $this->assertSame($rombel2->id, $student->siswa->rombel_id);
        Storage::disk('public')->assertExists($student->foto_profil);

        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_admin_rombel_rayon_siswa_crud_and_import(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.rombel.store'), [
                'nama_rombel' => 'PPLG XI-1',
                'jurusan' => 'PPLG',
                'tingkat' => 'XI',
            ])
            ->assertRedirect(route('admin.rombel.index'));

        $this->actingAs($admin)
            ->post(route('admin.rayon.store'), [
                'nama_rayon' => 'Cisarua 1',
                'pembimbing' => 'Ka Ayu',
            ])
            ->assertRedirect(route('admin.rayon.index'));

        $rombel = Rombel::where('nama_rombel', 'PPLG XI-1')->firstOrFail();
        $rayon = Rayon::where('nama_rayon', 'Cisarua 1')->firstOrFail();

        // Create single student
        $this->actingAs($admin)
            ->post(route('admin.siswa.store'), [
                'name' => 'Siti Aminah',
                'nis' => '12511455',
                'rombel_id' => $rombel->id,
                'rayon_id' => $rayon->id,
                'email' => 'siti@smkwikrama.sch.id',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.siswa.index'));

        $this->assertDatabaseHas('siswa', [
            'nis' => '12511455',
            'nama_lengkap' => 'Siti Aminah',
            'rombel_id' => $rombel->id,
            'rayon_id' => $rayon->id,
        ]);

        // Bulk import CSV (1 valid, 1 duplicate NIS)
        $csvContent = "nama_lengkap,nis,email,rombel,rayon,password\n"
            . "Andi Wijaya,12511466,andi@smkwikrama.sch.id,PPLG XI-1,Cisarua 1,andi12345\n"
            . "Duplikat Siti,12511455,dup@smkwikrama.sch.id,PPLG XI-1,Cisarua 1,dup12345\n";

        $csvFile = UploadedFile::fake()->createWithContent('siswa.csv', $csvContent);

        $this->actingAs($admin)
            ->post(route('admin.siswa.import'), ['file' => $csvFile])
            ->assertSessionHas('success')
            ->assertSessionHas('import_errors');

        $this->assertDatabaseHas('users', ['email' => 'andi@smkwikrama.sch.id', 'nis' => '12511466']);
        $this->assertDatabaseHas('siswa', ['nis' => '12511466', 'nama_lengkap' => 'Andi Wijaya']);
        $this->assertDatabaseMissing('users', ['email' => 'dup@smkwikrama.sch.id']);

        // Download template works
        $this->actingAs($admin)
            ->get(route('admin.siswa.template'))
            ->assertOk();
    }

    public function test_materi_listening_with_image_and_audio_upload(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        [$rombel, $rayon] = $this->createRombelAndRayon();
        $student = $this->createStudent([], $rombel, $rayon);

        $kategori = Kategori::create([
            'nama_kategori' => 'Listening',
            'deskripsi' => 'Latihan mendengarkan',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.materi.store'), [
                'kategori_id' => $kategori->id,
                'judul' => 'Listening Daily Dialogue',
                'konten' => 'Listen carefully to the audio.',
                'gambar' => UploadedFile::fake()->image('dialogue.jpg'),
                'audio' => UploadedFile::fake()->create('dialogue.mp3', 200, 'audio/mpeg'),
            ])
            ->assertRedirect(route('admin.materi.index'));

        $materi = Materi::where('judul', 'Listening Daily Dialogue')->firstOrFail();
        $this->assertNotNull($materi->gambar);
        $this->assertNotNull($materi->audio);
        Storage::disk('public')->assertExists($materi->gambar);
        Storage::disk('public')->assertExists($materi->audio);

        $this->actingAs($student)
            ->get(route('user.materi.show', $materi))
            ->assertOk()
            ->assertSee($materi->gambar)
            ->assertSee($materi->audio)
            ->assertSee('<audio controls', false);
    }

    public function test_quiz_mixed_types_protection_essay_grading_and_grouped_rekap(): void
    {
        $admin = $this->createAdmin();
        [$rombel, $rayon] = $this->createRombelAndRayon();
        $student = $this->createStudent(['name' => 'Zelita Nurzahwa', 'nis' => '12511421', 'email' => 'zelita@test.com'], $rombel, $rayon);
        $otherStudent = $this->createStudent(['name' => 'Siswa Lain', 'nis' => '12511488', 'email' => 'lain@test.com'], $rombel, $rayon);

        $kategori = Kategori::create(['nama_kategori' => 'Grammar', 'deskripsi' => 'Grammar']);

        // Admin creates quiz with Pilihan Ganda, Essay, and Matching
        $this->actingAs($admin)
            ->post(route('admin.quiz.store'), [
                'judul' => 'Quiz Komprehensif',
                'kategori_id' => $kategori->id,
                'deskripsi' => 'Menguji PG, Essay, dan Matching',
                'semester' => 'ganjil',
                'durasi' => 20,
                'ambang_batas' => 75,
                'maks_percobaan' => 2,
                'soal' => [
                    [
                        'tipe' => 'pilihan_ganda',
                        'pertanyaan' => 'She ___ English.',
                        'pilihan' => ['A' => 'study', 'B' => 'studies', 'C' => 'studying', 'D' => 'studied'],
                        'kunci_jawaban' => 'B',
                        'pembahasan' => 'Subjek She memakai Verb+es.',
                    ],
                    [
                        'tipe' => 'matching',
                        'pertanyaan' => 'Cocokkan kata berikut.',
                        'pasangan' => [
                            ['kiri' => 'Book', 'kanan' => 'Buku'],
                            ['kiri' => 'Water', 'kanan' => 'Air'],
                        ],
                        'pembahasan' => 'Book = Buku, Water = Air.',
                    ],
                    [
                        'tipe' => 'essay',
                        'pertanyaan' => 'Buatlah 1 kalimat Simple Present Tense!',
                        'kata_kunci' => 'Subject + V1(s/es)',
                        'pembahasan' => 'Gunakan verb 1.',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.quiz.index'));

        $quiz = Quiz::where('judul', 'Quiz Komprehensif')->firstOrFail();
        $this->assertSame(3, $quiz->jumlah_soal);

        // Admin Detail Quiz page works
        $this->actingAs($admin)
            ->get(route('admin.quiz.show', $quiz))
            ->assertOk()
            ->assertSee('Quiz Komprehensif')
            ->assertSee('Mencocokkan (Matching)')
            ->assertSee('Essay');

        // Protection: direct POST without visiting kerjakan (missing attempt_token) is rejected
        $this->actingAs($student)
            ->post(route('user.quiz.submit', $quiz), [
                'jawaban' => [0 => 'B'],
            ])
            ->assertRedirect(route('user.quiz.show', $quiz))
            ->assertSessionHas('error');
        $this->assertDatabaseCount('hasil_quiz', 0);

        // Start quiz legitimately and extract attempt_token
        $kerjakanResponse = $this->actingAs($student)->get(route('user.quiz.kerjakan', $quiz));
        $kerjakanResponse->assertOk();
        $token = session("quiz_attempt_{$quiz->id}.token");
        $this->assertNotEmpty($token);

        // Submit answers (PG right=100, Matching all right=100, Essay=pending)
        $submitResponse = $this->actingAs($student)
            ->post(route('user.quiz.submit', $quiz), [
                'attempt_token' => $token,
                'jawaban' => [
                    0 => 'B',
                    1 => [0 => 'Buku', 1 => 'Air'],
                    2 => 'I study English every day.',
                ],
            ]);

        $hasil1 = HasilQuiz::where('user_id', $student->id)->firstOrFail();
        $submitResponse->assertRedirect(route('user.quiz.hasil', $hasil1));
        $this->assertSame(HasilQuiz::STATUS_MENUNGGU_KOREKSI, $hasil1->status_penilaian);

        // Protection: resubmitting the same attempt_token is rejected
        $this->actingAs($student)
            ->post(route('user.quiz.submit', $quiz), [
                'attempt_token' => $token,
                'jawaban' => [0 => 'B'],
            ])
            ->assertRedirect(route('user.quiz.show', $quiz))
            ->assertSessionHas('error');
        $this->assertDatabaseCount('hasil_quiz', 1);

        // Protection: another student cannot view hasil1
        $this->actingAs($otherStudent)
            ->get(route('user.quiz.hasil', $hasil1))
            ->assertForbidden();

        // Second attempt by same student (so Zelita has 2 HasilQuiz rows)
        $this->actingAs($student)->get(route('user.quiz.kerjakan', $quiz))->assertOk();
        $token2 = session("quiz_attempt_{$quiz->id}.token");
        $this->actingAs($student)->post(route('user.quiz.submit', $quiz), [
            'attempt_token' => $token2,
            'jawaban' => [0 => 'B', 1 => [0 => 'Buku', 1 => 'Air'], 2 => 'She reads books.'],
        ]);
        $this->assertDatabaseCount('hasil_quiz', 2);

        // Third attempt blocked by maks_percobaan = 2
        $this->actingAs($student)
            ->get(route('user.quiz.kerjakan', $quiz))
            ->assertRedirect(route('user.quiz.show', $quiz))
            ->assertSessionHas('error');

        // Admin Dashboard & Rekap show Zelita ONLY ONCE
        $rekapHtml = $this->actingAs($admin)->get(route('admin.rekap.index'))->assertOk()->getContent();
        $this->assertSame(1, substr_count($rekapHtml, 'Zelita Nurzahwa'));

        $dashboardHtml = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
        $this->assertSame(1, substr_count($dashboardHtml, 'Zelita Nurzahwa'));

        // Admin clicks Detail on Zelita -> sees both quiz attempts
        $this->actingAs($admin)
            ->get(route('admin.rekap.siswa', $student))
            ->assertOk()
            ->assertSee('Zelita Nurzahwa')
            ->assertSee('2', false);

        // Admin grades Essay on hasil1 -> final score = (100 + 100 + 90) / 3 = 97
        $this->actingAs($admin)
            ->put(route('admin.rekap.koreksi', $hasil1), [
                'nilai_essay' => [2 => 90],
                'catatan_guru' => 'Kalimat sudah tepat!',
            ])
            ->assertRedirect(route('admin.rekap.detail', $hasil1));

        $hasil1->refresh();
        $this->assertSame(97, $hasil1->nilai);
        $this->assertSame(HasilQuiz::STATUS_SELESAI, $hasil1->status_penilaian);
        $this->assertSame('Kalimat sudah tepat!', $hasil1->catatan_guru);
    }
}
