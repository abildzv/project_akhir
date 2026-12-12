<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $jurusans = [
            ['kode_jurusan' => 'RPL', 'nama_jurusan' => 'Rekayasa Perangkat Lunak'],
            ['kode_jurusan' => 'DPIB', 'nama_jurusan' => 'Desain Pemodelan dan Informasi Bangunan'],
            ['kode_jurusan' => 'KULINER', 'nama_jurusan' => 'Kuliner'],
            ['kode_jurusan' => 'AKL', 'nama_jurusan' => 'Akuntansi'],
            ['kode_jurusan' => 'TKP', 'nama_jurusan' => 'Teknik Konstruksi dan Pembangunan'],
            ['kode_jurusan' => 'TP', 'nama_jurusan' => 'Teknik Pengelasan'],
            ['kode_jurusan' => 'TPTUP', 'nama_jurusan' => 'Teknik Pendingin dan Tata Udara'],
        ];

        foreach ($jurusans as $jurusan) {
            DB::table('jurusans')->updateOrInsert(
                ['kode_jurusan' => $jurusan['kode_jurusan']],
                ['nama_jurusan' => $jurusan['nama_jurusan']]
            );
        }
    }
}