<?php

namespace App\Http\Controllers;

use App\Services\SiswaDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Pengajuan;
use Illuminate\Support\Carbon;

class SiswaDashboardController extends Controller
{
    public function __construct(private readonly SiswaDashboardService $service) {}

    public function index(Request $request): View
    {
        // Data lama dari service (siswa, statistik, pkl, aktivitas, grafik)
        $data = $this->service->data($request->user());

        // Data baru: grafik garis Analitik Pengajuan (6 bulan terakhir)
        $labels = [];
        $jumlah = [];

        foreach (range(5, 0) as $i) {
            $bulan = Carbon::now()->subMonths($i);

            $labels[] = $bulan->translatedFormat('M');
            $jumlah[] = Pengajuan::where('user_id', $request->user()->id)
                ->whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->count();
        }

        $data['grafikPengajuan'] = [
            'labels' => $labels,
            'data'   => $jumlah,
        ];

        return view('siswa.dashboard', $data);
    }
}