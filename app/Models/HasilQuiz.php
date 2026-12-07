<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilQuiz extends Model
{
    protected $table = 'hasil_quiz';

    protected $fillable = [
        'user_id',
        'quiz_id',
        'jawaban',
        'nilai',
        'waktu_pengerjaan',
    ];

    protected function casts(): array
    {
        return [
            'jawaban' => 'array',
            'nilai' => 'integer',
            'waktu_pengerjaan' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Predikat nilai berdasarkan skor akhir.
     */
    public function predikat(): string
    {
        if ($this->nilai >= 90) {
            return 'Sangat Baik';
        }
        if ($this->nilai >= 75) {
            return 'Baik';
        }
        if ($this->nilai >= 60) {
            return 'Cukup';
        }

        return 'Perlu Evaluasi';
    }

    public function isLulus(): bool
    {
        $ambangBatas = $this->quiz?->ambang_batas ?? 75;

        return $this->nilai >= $ambangBatas;
    }
}
