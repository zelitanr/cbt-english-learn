<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        $defaultRombels = [
            ['nama_rombel' => 'PPLG XI-1', 'jurusan' => 'PPLG', 'tingkat' => 'XI'],
            ['nama_rombel' => 'PPLG XI-2', 'jurusan' => 'PPLG', 'tingkat' => 'XI'],
            ['nama_rombel' => 'PPLG XI-3', 'jurusan' => 'PPLG', 'tingkat' => 'XI'],
            ['nama_rombel' => 'PPLG XI-4', 'jurusan' => 'PPLG', 'tingkat' => 'XI'],
            ['nama_rombel' => 'PPLG XI-5', 'jurusan' => 'PPLG', 'tingkat' => 'XI'],
        ];

        foreach ($defaultRombels as $r) {
            Rombel::updateOrCreate(['nama_rombel' => $r['nama_rombel']], $r);
        }

        $defaultRayons = [
            ['nama_rayon' => 'Cicurug 1', 'pembimbing' => 'Pembimbing Cicurug 1'],
            ['nama_rayon' => 'Cicurug 2', 'pembimbing' => 'Pembimbing Cicurug 2'],
            ['nama_rayon' => 'Cisarua 1', 'pembimbing' => 'Pembimbing Cisarua 1'],
            ['nama_rayon' => 'Tajur 1', 'pembimbing' => 'Pembimbing Tajur 1'],
            ['nama_rayon' => 'Wikrama 1', 'pembimbing' => 'Pembimbing Wikrama 1'],
        ];

        foreach ($defaultRayons as $ry) {
            Rayon::updateOrCreate(['nama_rayon' => $ry['nama_rayon']], $ry);
        }

        $rombelXi2 = Rombel::where('nama_rombel', 'PPLG XI-2')->first();
        $rayonCicurug = Rayon::where('nama_rayon', 'Cicurug 1')->first();

        $zelita = User::updateOrCreate(
            ['email' => 'zelita@smkwikrama.sch.id'],
            [
                'name' => 'Zelita Nurzahwa',
                'nis' => '12511421',
                'rombel' => 'PPLG XI-2',
                'password' => 'siswa123',
                'role' => 'user',
            ]
        );

        Siswa::updateOrCreate(
            ['user_id' => $zelita->id],
            [
                'nis' => '12511421',
                'nama_lengkap' => 'Zelita Nurzahwa',
                'rombel_id' => $rombelXi2?->id,
                'rayon_id' => $rayonCicurug?->id,
            ]
        );

        $kategoriData = [
            ['nama_kategori' => 'Vocabulary', 'deskripsi' => 'Penguasaan kosakata Bahasa Inggris.'],
            ['nama_kategori' => 'Grammar', 'deskripsi' => 'Pembelajaran tata bahasa Bahasa Inggris.'],
            ['nama_kategori' => 'Reading', 'deskripsi' => 'Pemahaman bacaan Bahasa Inggris.'],
            ['nama_kategori' => 'Writing', 'deskripsi' => 'Latihan menulis Bahasa Inggris.'],
            ['nama_kategori' => 'Speaking', 'deskripsi' => 'Latihan berbicara Bahasa Inggris.'],
            ['nama_kategori' => 'Listening', 'deskripsi' => 'Latihan mendengarkan Bahasa Inggris.'],
        ];

        foreach ($kategoriData as $item) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                ['deskripsi' => $item['deskripsi']]
            );
        }
    }
}
