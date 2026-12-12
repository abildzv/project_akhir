<?php

namespace App\Http\Controllers;

use App\Services\JurusanService;
use App\Services\PerusahaanService;

class PerusahaanController extends Controller
{
    protected JurusanService $jurusanService;
    protected PerusahaanService $perusahaanService;

    public function __construct(
        JurusanService $jurusanService,
        PerusahaanService $perusahaanService
    ) {
        $this->jurusanService = $jurusanService;
        $this->perusahaanService = $perusahaanService;
    }

    public function index(int $jurusanId)
    {
        $jurusan = $this->jurusanService->getJurusanById($jurusanId);

        if (!$jurusan) {
            abort(404, 'Jurusan tidak ditemukan.');
        }

        $perusahaan = $this->perusahaanService
            ->getPerusahaanByJurusan($jurusanId);

        return view('perusahaan.index', compact(
            'jurusan',
            'perusahaan'
        ));
    }
}