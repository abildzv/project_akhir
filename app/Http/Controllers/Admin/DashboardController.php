<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengajuan = Pengajuan::count();

        $menunggu = Pengajuan::where('status', 'menunggu')->count();

        $disetujui = Pengajuan::where('status', 'disetujui')->count();

        $ditolak = Pengajuan::where('status', 'ditolak')->count();

        $pengajuanTerbaru = Pengajuan::latest()
            ->take(5)
            ->get();

        // Grafik pengajuan selama 7 bulan terakhir
        $awalBulan = now()->startOfMonth()->subMonths(6);
        $akhirBulan = now()->endOfMonth();

        $dataGrafik = Pengajuan::query()
            ->selectRaw("
                DATE_FORMAT(created_at, '%Y-%m') AS bulan,
                COUNT(*) AS total_pengajuan,
                SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) AS total_disetujui
            ")
            ->whereBetween('created_at', [$awalBulan, $akhirBulan])
            ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->get()
            ->keyBy('bulan');

        $namaBulan = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        $labels = [];
        $dataPengajuan = [];
        $dataDisetujui = [];

        for ($i = 0; $i < 7; $i++) {
            $bulan = $awalBulan->copy()->addMonths($i);
            $key = $bulan->format('Y-m');

            $labels[] = $namaBulan[$bulan->month - 1];

            $dataPengajuan[] = (int) ($dataGrafik[$key]->total_pengajuan ?? 0);

            $dataDisetujui[] = (int) ($dataGrafik[$key]->total_disetujui ?? 0);
        }

        $grafik = [
            'labels' => $labels,
            'pengajuan' => $dataPengajuan,
            'disetujui' => $dataDisetujui,
        ];

        return view('admin.dashboard', compact(
            'pengajuanTerbaru',
            'totalPengajuan',
            'menunggu',
            'disetujui',
            'ditolak',
            'grafik'
        ));
    }
}