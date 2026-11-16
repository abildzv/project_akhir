<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Jurusan;

interface JurusanInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Jurusan;
}