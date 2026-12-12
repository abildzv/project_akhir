<?php

namespace App\Services;

use App\Interfaces\PerusahaanInterface;
use Illuminate\Database\Eloquent\Collection;

class PerusahaanService
{
    protected PerusahaanInterface $perusahaan;

    public function __construct(PerusahaanInterface $perusahaan)
    {
        $this->perusahaan = $perusahaan;
    }

    public function getPerusahaanByJurusan(int $jurusanId): Collection
    {
        return $this->perusahaan->getByJurusan($jurusanId);
    }
}
