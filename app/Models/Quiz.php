<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    public const TIPE_PILIHAN_GANDA = 'pilihan_ganda';
    public const TIPE_ESSAY = 'essay';
    public const TIPE_MATCHING = 'matching';

    protected $table = 'quiz';

    protected $fillable = [
        'user_id',
        'kategori_id',
        'judul',
        'deskripsi',
        'daftar_soal',
        'jumlah_soal',
        'durasi',
        'semester',
        'ambang_batas',
        'maks_percobaan',
        'tenggat',
    ];

    protected function casts(): array
    {
        return [
            'daftar_soal' => 'array',
            'jumlah_soal' => 'integer',
            'durasi' => 'integer',
            'ambang_batas' => 'integer',
            'maks_percobaan' => 'integer',
            'tenggat' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function hasilQuizzes(): HasMany
    {
        return $this->hasMany(HasilQuiz::class);
    }

    public function hasEssayQuestions(): bool
    {
        foreach ($this->daftar_soal ?? [] as $soal) {
            if (($soal['tipe'] ?? self::TIPE_PILIHAN_GANDA) === self::TIPE_ESSAY) {
                return true;
            }
        }

        return false;
    }
}
