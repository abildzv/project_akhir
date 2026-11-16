<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    protected $table = 'jurusans';

    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
    ];

    public function perusahaan(): HasMany
    {
        return $this->hasMany(Perusahaan::class, 'jurusan_id');
    }
}