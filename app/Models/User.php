<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const DAFTAR_ROMBEL = [
        'PPLG XI-1',
        'PPLG XI-2',
        'PPLG XI-3',
        'PPLG XI-4',
        'PPLG XI-5',
    ];

    protected $fillable = ['name', 'nis', 'email', 'username', 'password', 'role', 'rombel', 'foto_profil'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class);
    }

    public function materis(): HasMany
    {
        return $this->hasMany(Materi::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function hasilQuizzes(): HasMany
    {
        return $this->hasMany(HasilQuiz::class);
    }

    public function materiSelesais(): HasMany
    {
        return $this->hasMany(MateriSelesai::class);
    }

    public function completedMateris(): BelongsToMany
    {
        return $this->belongsToMany(Materi::class, 'materi_selesai')->withTimestamps();
    }
}