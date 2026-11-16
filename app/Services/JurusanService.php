<?php

namespace App\Services;

use App\Interfaces\JurusanInterface;
use Illuminate\Database\Eloquent\Collection;

class JurusanService
{
    protected JurusanInterface $jurusan;

    public function __construct(JurusanInterface $jurusan)
    {
        $this->jurusan = $jurusan;
    }

    public function getAllJurusan(): Collection
    {
        return $this->jurusan->getAll();
    }

    public function getJurusanById(int $id): ?object
    {
        return $this->jurusan->getById($id);
    }
}
