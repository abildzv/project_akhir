<?php

namespace App\Repositories;

use App\Interfaces\PerusahaanInterface;
use Illuminate\Database\Eloquent\Collection;

class PerusahaanRepository implements PerusahaanInterface
{
    public function getByJurusan(int $jurusanId): Collection
    {
        $data = config('Perusahaan');

        $perusahaan = $data[$jurusanId]['perusahaan'] ?? [];

        return new Collection(
            array_map(
                fn ($item) => (object) $item,
                $perusahaan
            )
        );
    }
}