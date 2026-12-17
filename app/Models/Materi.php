<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
        'user_id',
        'kategori_id',
        'judul',
        'konten',
        'gambar',
        'audio',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function selesaiUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'materi_selesai')->withTimestamps();
    }
}
