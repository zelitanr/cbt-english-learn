<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nis', 20)->unique();
            $table->string('nama_lengkap');
            $table->foreignId('rombel_id')->nullable()->constrained('rombel')->nullOnDelete();
            $table->foreignId('rayon_id')->nullable()->constrained('rayon')->nullOnDelete();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        // Backfill data siswa dari users yang sudah ada agar data lama tetap terjaga
        $existingUsers = DB::table('users')->where('role', 'user')->get();
        $now = now();

        foreach ($existingUsers as $user) {
            $rombelId = null;

            if (!empty($user->rombel)) {
                $rombelId = DB::table('rombel')->where('nama_rombel', $user->rombel)->value('id');
                if (!$rombelId) {
                    $rombelId = DB::table('rombel')->insertGetId([
                        'nama_rombel' => $user->rombel,
                        'jurusan' => str_contains((string) $user->rombel, 'PPLG') ? 'PPLG' : null,
                        'tingkat' => str_contains((string) $user->rombel, 'XI') ? 'XI' : null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            $nis = $user->nis ?: str_pad((string) $user->id, 8, '0', STR_PAD_LEFT);
            $exists = DB::table('siswa')
                ->where('user_id', $user->id)
                ->orWhere('nis', $nis)
                ->exists();

            if (!$exists) {
                DB::table('siswa')->insert([
                    'user_id' => $user->id,
                    'nis' => $nis,
                    'nama_lengkap' => $user->name,
                    'rombel_id' => $rombelId,
                    'rayon_id' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
