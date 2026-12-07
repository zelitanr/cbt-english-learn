<?php

namespace Tests\Feature;

use App\Models\HasilQuiz;
use App\Models\Kategori;
use App\Models\Materi;
use App\Models\Quiz;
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

    private function createStudent(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Siswa Test',
            'nis' => '12511421',
            'rombel' => 'PPLG XI-2',
            'email' => 'siswa@test.com',
            'password' => 'siswa123',
            'role' => 'user',
        ], $overrides));
    }

    public function test_phase_1_register_login_role_and_profile_password_flow(): void
    {
        // Register validation fails on invalid NIS (not 8 digits)
        $this->post('/register', [
            'name' => 'Budi',
            'nis' => '123',
            'rombel' => 'PPLG XI-1',
            'email' => 'budi@smkwikrama.sch.id',
            'password' => 'password1',
            'terms' => 'on',
        ])->assertSessionHasErrors('nis');

        // Successful register with 8-digit NIS & PPLG XI-1
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'nis' => '12511499',
            'rombel' => 'PPLG XI-1',
            'email' => 'budi@smkwikrama.sch.id',
            'password' => 'password1',
            'terms' => 'on',
        ]);
        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();

        // Student cannot access admin routes
        $this->get(route('admin.dashboard'))->assertForbidden();

        // Profile show & update with photo
        Storage::fake('public');
        $this->get(route('profile.show'))->assertOk()->assertSee('Budi Santoso')->assertSee('SMK Wikrama Bogor');
        $this->put(route('profile.update'), [
            'name' => 'Budi Updated',
            'email' => 'budi@smkwikrama.sch.id',
            'nis' => '12511499',
            'rombel' => 'PPLG XI-3',
            'foto_profil' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertRedirect(route('profile.show'));

        $student = User::where('email', 'budi@smkwikrama.sch.id')->firstOrFail();
        $this->assertSame('Budi Updated', $student->name);
        $this->assertSame('PPLG XI-3', $student->rombel);
        Storage::disk('public')->assertExists($student->foto_profil);

        // Change password
        $this->put(route('password.update'), [
            'current_password' => 'password1',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('profile.show'));

        // Logout and login with new password
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post('/login', [
            'email' => 'budi@smkwikrama.sch.id',
            'password' => 'newpass123',
        ])->assertRedirect(route('user.dashboard'));
    }

    public function test_phase_2_admin_kategori_materi_and_user_materi_flow(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent();

        // Admin creates kategori and materi
        $this->actingAs($admin)
            ->post(route('admin.kategori.store'), [
                'nama_kategori' => 'Grammar',
                'deskripsi' => 'Tata bahasa Inggris',
            ])
            ->assertRedirect(route('admin.kategori.index'));

        $kategori = Kategori::where('nama_kategori', 'Grammar')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.materi.store'), [
                'kategori_id' => $kategori->id,
                'judul' => 'Simple Present Tense',
                'konten' => 'Penjelasan Simple Present Tense.',
            ])
            ->assertRedirect(route('admin.materi.index'));

        $materi = Materi::where('judul', 'Simple Present Tense')->firstOrFail();

        // User views dashboard, searches materi, views detail, and marks complete
        $this->actingAs($student)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Simple Present Tense');

        $this->actingAs($student)
            ->get(route('user.materi.index', ['q' => 'NonExistentTopic']))
            ->assertOk()
            ->assertSee('Materi Tidak Ditemukan');

        $this->actingAs($student)
            ->get(route('user.materi.show', $materi))
            ->assertOk()
            ->assertSee('Simple Present Tense');

        $this->actingAs($student)
            ->post(route('user.materi.complete', $materi))
            ->assertRedirect(route('user.materi.index'));

        $this->assertDatabaseHas('materi_selesai', [
            'user_id' => $student->id,
            'materi_id' => $materi->id,
        ]);
    }

    public function test_phase_3_admin_siswa_crud_and_filter(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.siswa.store'), [
                'name' => 'Siti Aminah',
                'nis' => '12511455',
                'rombel' => 'PPLG XI-4',
                'email' => 'siti@smkwikrama.sch.id',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('admin.siswa.index'));

        $siswa = User::where('nis', '12511455')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.siswa.index', ['rombel' => 'PPLG XI-4']))
            ->assertOk()
            ->assertSee('Siti Aminah');

        $this->actingAs($admin)
            ->put(route('admin.siswa.update', $siswa), [
                'name' => 'Siti Aminah Updated',
                'nis' => '12511455',
                'rombel' => 'PPLG XI-5',
                'email' => 'siti@smkwikrama.sch.id',
            ])
            ->assertRedirect(route('admin.siswa.index'));

        $this->assertDatabaseHas('users', [
            'id' => $siswa->id,
            'name' => 'Siti Aminah Updated',
            'rombel' => 'PPLG XI-5',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.siswa.destroy', $siswa))
            ->assertRedirect(route('admin.siswa.index'));

        $this->assertDatabaseMissing('users', ['id' => $siswa->id]);
    }

    public function test_phase_4_5_6_quiz_submission_hasil_and_rekap_nilai(): void
    {
        $admin = $this->createAdmin();
        $student = $this->createStudent(['rombel' => 'PPLG XI-2']);
        $otherStudent = $this->createStudent([
            'name' => 'Siswa Lain',
            'nis' => '12511488',
            'email' => 'lain@test.com',
            'rombel' => 'PPLG XI-1',
        ]);

        $kategori = Kategori::create(['nama_kategori' => 'Grammar', 'deskripsi' => 'Grammar']);

        // Phase 4: Admin creates quiz
        $this->actingAs($admin)
            ->post(route('admin.quiz.store'), [
                'judul' => 'Quiz Present Tense',
                'kategori_id' => $kategori->id,
                'deskripsi' => 'Uji pemahaman present tense',
                'semester' => 'ganjil',
                'durasi' => 20,
                'ambang_batas' => 75,
                'maks_percobaan' => 2,
                'soal' => [
                    [
                        'pertanyaan' => 'She ___ English.',
                        'pilihan' => ['A' => 'study', 'B' => 'studies', 'C' => 'studying', 'D' => 'studied'],
                        'kunci_jawaban' => 'B',
                        'pembahasan' => 'Subjek She memakai Verb+es.',
                    ],
                    [
                        'pertanyaan' => 'They ___ football.',
                        'pilihan' => ['A' => 'play', 'B' => 'plays', 'C' => 'playing', 'D' => 'played'],
                        'kunci_jawaban' => 'A',
                        'pembahasan' => 'Subjek They memakai Verb 1 dasar.',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.quiz.index'));

        $quiz = Quiz::where('judul', 'Quiz Present Tense')->firstOrFail();
        $this->assertSame(2, $quiz->jumlah_soal);

        // User views quiz & starts quiz
        $this->actingAs($student)->get(route('user.quiz.index'))->assertOk()->assertSee('Quiz Present Tense');
        $this->actingAs($student)->get(route('user.quiz.show', $quiz))->assertOk()->assertSee('Min. Nilai 75');
        $this->actingAs($student)->get(route('user.quiz.kerjakan', $quiz))->assertOk()->assertSee('She ___ English.');

        // Phase 5: User submits 1 correct, 1 wrong => score 50
        $submitResponse = $this->actingAs($student)
            ->post(route('user.quiz.submit', $quiz), [
                'jawaban' => [0 => 'B', 1 => 'B'],
            ]);

        $hasil = HasilQuiz::where('user_id', $student->id)->where('quiz_id', $quiz->id)->firstOrFail();
        $submitResponse->assertRedirect(route('user.quiz.hasil', $hasil));
        $this->assertSame(50, $hasil->nilai);

        // Hasil page shows score, wrong/correct count, and pembahasan
        $this->actingAs($student)
            ->get(route('user.quiz.hasil', $hasil))
            ->assertOk()
            ->assertSee('50')
            ->assertSee('1 Benar')
            ->assertSee('1 Salah')
            ->assertSee('Subjek They memakai Verb 1 dasar.');

        // Other student cannot view someone else's hasil
        $this->actingAs($otherStudent)
            ->get(route('user.quiz.hasil', $hasil))
            ->assertForbidden();

        // Riwayat page shows the attempt
        $this->actingAs($student)
            ->get(route('user.quiz.riwayat'))
            ->assertOk()
            ->assertSee('Quiz Present Tense');

        // Phase 6: Admin views Rekap Nilai filtered by semester and rombel, and exports CSV
        $this->actingAs($admin)
            ->get(route('admin.rekap.index', ['semester' => 'ganjil', 'rombel' => 'PPLG XI-2']))
            ->assertOk()
            ->assertSee('Siswa Test')
            ->assertSee('Quiz Present Tense');

        $this->actingAs($admin)
            ->get(route('admin.rekap.index', ['semester' => 'genap', 'rombel' => 'PPLG XI-2']))
            ->assertOk()
            ->assertDontSee('Siswa Test');

        $this->actingAs($admin)
            ->get(route('admin.rekap.export', ['semester' => 'ganjil']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
