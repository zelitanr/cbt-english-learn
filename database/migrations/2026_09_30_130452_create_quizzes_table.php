<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quiz', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->json('daftar_soal');
            $table->unsignedInteger('jumlah_soal')->default(0);
            $table->unsignedInteger('durasi'); // menit
            $table->enum('semester', ['ganjil', 'genap'])->default('ganjil');
            $table->unsignedInteger('ambang_batas')->default(75);
            $table->unsignedInteger('maks_percobaan')->default(2);
            $table->date('tenggat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz');
    }
};
