<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memanggil AdminSeeder
        $this->call(AdminSeeder::class);

        // Membuat akun siswa
        User::updateOrCreate(
            ['email' => 'zelita@smkwikrama.sch.id'],
            [
                'name' => 'Zelita Nurzahwa',
                'nis' => '12511421',
                'rombel' => 'PPLG XI-2',
                'password' => 'siswa123',
                'role' => 'user',
            ]
        );

        // Data kategori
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
