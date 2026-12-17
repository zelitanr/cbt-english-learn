<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_quiz', function (Blueprint $table) {
            $table->json('nilai_essay')->nullable()->after('jawaban');
            $table->enum('status_penilaian', ['selesai', 'menunggu_koreksi'])->default('selesai')->after('nilai');
            $table->text('catatan_guru')->nullable()->after('status_penilaian');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_quiz', function (Blueprint $table) {
            $table->dropColumn(['nilai_essay', 'status_penilaian', 'catatan_guru']);
        });
    }
};
