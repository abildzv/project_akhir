<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface PerusahaanInterface
{
    public function getByJurusan(int $jurusanId): Collection;
}