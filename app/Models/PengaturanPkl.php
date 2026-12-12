<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanPkl extends Model
{
    protected $table = 'pengaturan_pkls';

    protected $fillable = [
        'pengajuan_dibuka',
        'tanggal_mulai',
        'tanggal_selesai',
        'pengumuman',
    ];

    protected $casts = [
        'pengajuan_dibuka' => 'boolean',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date'
    ];

    public static function current(): self
    {
        return static::first()?? static::create(['pengajuan_dibuka' => true]);
    }

    public function isOpen(): bool
    {
        if (! $this->pengajuan_dibuka) {
            return false;
        }

        $today = now()->startOfDay();

        if ($this->tanggal_mulai && $today->lt($this->tanggal_mulai)) {
            return false;
        }

        if ($this->tanggal_selesai && $today->gt($this->tanggal_selesai)) {
            return false;
        }

        return true;
    }
}
