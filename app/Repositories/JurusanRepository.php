<?php

namespace App\Repositories;

use App\Interfaces\JurusanInterface;
use App\Models\Jurusan;
use Illuminate\Database\Eloquent\Collection;

class JurusanRepository implements JurusanInterface
{
    public function getAll(): Collection
    {
        return Jurusan::all();
    }

    public function getById(int $id): ?Jurusan
    {
        return Jurusan::find($id);
    }
}