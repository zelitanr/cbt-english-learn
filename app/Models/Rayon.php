<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    protected $table = 'rayon';

    protected $fillable = [
        'nama_rayon',
        'pembimbing',
    ];

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }
}
