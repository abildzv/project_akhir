@extends('layouts.admin')

@section('title', 'Dashboard Admin | PKL Online')
@section('page-heading', 'Dashboard Admin')

@section('content')

    {{-- =====================================================
         1. BANNER SELAMAT DATANG
    ====================================================== --}}
    <div class="welcome-section">
        <div>
            <span class="welcome-label">ADMINISTRATION OVERVIEW</span>
            <h1>Selamat datang, Admin! 👋</h1>
            <p>Pantau pengajuan dan laporan PKL siswa dalam satu tempat.</p>
        </div>

        <div class="welcome-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
    </div>


    {{-- =====================================================
         2. KARTU STATISTIK
    ====================================================== --}}
    <div class="stats-grid">

        {{-- Total Pengajuan --}}
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon blue">
                    <i class="bi bi-files"></i>
                </div>
                <span class="stat-tag">Total data</span>
            </div>

            <div class="stat-number">{{ $totalPengajuan }}</div>
            <div class="stat-title">Total Pengajuan</div>
            <div class="stat-note">Seluruh pengajuan PKL siswa</div>
        </div>

        {{-- Menunggu Verifikasi --}}
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon orange">
                    <i class="bi bi-clock-history"></i>
                </div>
                <span class="stat-tag">Perlu diperiksa</span>
            </div>

            <div class="stat-number">{{ $menunggu }}</div>
            <div class="stat-title">Menunggu Verifikasi</div>
            <div class="stat-note">Pengajuan belum diproses</div>
        </div>

        {{-- Disetujui --}}
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <span class="stat-tag">Selesai</span>
            </div>

            <div class="stat-number">{{ $disetujui }}</div>
            <div class="stat-title">Disetujui</div>
            <div class="stat-note">Pengajuan telah disetujui</div>
        </div>

        {{-- Ditolak --}}
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon red">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <span class="stat-tag">Ditolak</span>
            </div>

            <div class="stat-number">{{ $ditolak }}</div>
            <div class="stat-title">Pengajuan Ditolak</div>
            <div class="stat-note">Pengajuan yang ditolak</div>
        </div>

    </div>


    {{-- =====================================================
         3. GRID DASHBOARD
    ====================================================== --}}
    <div class="dashboard-grid">

        {{-- ================= KOLOM KIRI ================= --}}
        <div class="dashboard-left">

            {{-- 3A. GRAFIK STATISTIK PENGAJUAN --}}
            <div class="panel chart-panel">
                <div class="panel-header">
                    <div>
                        <h5>Statistik Pengajuan PKL</h5>
                        <p>Perbandingan pengajuan dan persetujuan per bulan</p>
                    </div>

                    <span class="chart-period">7 Bulan Terakhir</span>
                </div>

                {{-- Legend Grafik --}}
                <div class="chart-legend">
                    <span>
                        <i class="legend-dot purple-dot"></i>
                        Pengajuan
                    </span>

                    <span>
                        <i class="legend-dot lavender-dot"></i>
                        Disetujui
                    </span>
                </div>

                {{-- Canvas Grafik --}}
                <div class="chart-container">
                    <canvas id="pengajuanChart"></canvas>
                </div>
            </div>


            {{-- 3B. TABEL PENGAJUAN TERBARU --}}
            <div class="panel activity-panel">
                <div class="panel-header">
                    <div>
                        <h5>Pengajuan Terbaru</h5>
                        <p>Data pengajuan PKL terbaru</p>
                    </div>

                    <a href="{{ url('/admin/pengajuan') }}" class="panel-link">
                        Lihat semua
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Instansi</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pengajuanTerbaru as $pengajuan)
                                <tr>

                                    {{-- Nama Siswa --}}
                                    <td>
                                        <div class="student-cell">
                                            <div class="student-avatar">
                                                {{ strtoupper(substr($pengajuan['nama'], 0, 1)) }}
                                            </div>

                                            <span>{{ $pengajuan['nama'] }}</span>
                                        </div>
                                    </td>

                                    {{-- Instansi --}}
                                    <td>
                                        {{ $pengajuan['instansi'] }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        @if ($pengajuan['status'] === 'Disetujui')
                                            <span class="status-badge status-approved">
                                                Disetujui
                                            </span>
                                        @elseif ($pengajuan['status'] === 'Ditolak')
                                            <span class="status-badge status-rejected">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="status-badge status-pending">
                                                Menunggu
                                            </span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4">
                                        Belum ada pengajuan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>


        {{-- ================= KOLOM KANAN ================= --}}
        <div class="dashboard-right">

            {{-- 3C. DIAGRAM DONAT STATUS PENGAJUAN --}}
            <div class="panel donut-panel">
                <div class="panel-header">
                    <div>
                        <h5>Status Pengajuan</h5>
                        <p>Ringkasan status seluruh pengajuan</p>
                    </div>

                    <i class="bi bi-pie-chart panel-heading-icon"></i>
                </div>

                <div class="donut-content">

                    {{-- Grafik Donat --}}
                    <div class="donut-chart-wrap">
                        <canvas id="statusChart"></canvas>

                        <div class="donut-center">
                            <strong>{{ $totalPengajuan }}</strong>
                            <span>Total</span>
                        </div>
                    </div>

                    {{-- Legend Donat --}}
                    <div class="donut-legend">

                        <div class="donut-legend-item">
                            <span class="legend-dot purple-dot"></span>

                            <div class="legend-info">
                                <span>Menunggu</span>
                                <strong>{{ $menunggu }}</strong>
                            </div>
                        </div>

                        <div class="donut-legend-item">
                            <span class="legend-dot lavender-dot"></span>

                            <div class="legend-info">
                                <span>Disetujui</span>
                                <strong>{{ $disetujui }}</strong>
                            </div>
                        </div>

                        <div class="donut-legend-item">
                            <span class="legend-dot orange-dot"></span>

                            <div class="legend-info">
                                <span>Ditolak</span>
                                <strong>{{ $ditolak }}</strong>
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            {{-- 3D. AKTIVITAS TERBARU --}}
            <div class="panel recent-panel">
                <div class="panel-header">
                    <div>
                        <h5>Aktivitas Terbaru</h5>
                        <p>Ringkasan pengajuan terakhir</p>
                    </div>

                    <i class="bi bi-activity panel-heading-icon"></i>
                </div>

                @forelse ($pengajuanTerbaru->take(4) as $aktivitas)
                    <div class="recent-item">

                        {{-- Avatar Inisial --}}
                        <div class="recent-avatar">
                            {{ strtoupper(substr($aktivitas['nama'], 0, 1)) }}
                        </div>

                        {{-- Informasi Siswa --}}
                        <div class="recent-info">
                            <strong>{{ $aktivitas['nama'] }}</strong>
                            <span>{{ $aktivitas['instansi'] }}</span>
                        </div>

                        {{-- Status --}}
                        <div>
                            @if ($aktivitas['status'] === 'Disetujui')
                                <span class="status-badge status-approved">
                                    Disetujui
                                </span>
                            @elseif ($aktivitas['status'] === 'Ditolak')
                                <span class="status-badge status-rejected">
                                    Ditolak
                                </span>
                            @else
                                <span class="status-badge status-pending">
                                    Menunggu
                                </span>
                            @endif
                        </div>

                    </div>
                @empty
                    <p class="text-secondary mb-0">
                        Belum ada aktivitas.
                    </p>
                @endforelse

            </div>

        </div>

    </div>


    {{-- =====================================================
         4. SCRIPT CHART.JS
    ====================================================== --}}

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Warna Grafik
            const purple = '#6551D9';
            const lavender = '#A99AFB';
            const orange = '#FFB547';
            const gridColor = '#ECEBFA';


            // =================================================
            // 4A. GRAFIK GARIS STATISTIK PENGAJUAN
            // =================================================

            const chartElement = document.getElementById('pengajuanChart');

            if (chartElement) {
                const ctx = chartElement.getContext('2d');

                // Gradasi Pengajuan
                const gradPurple = ctx.createLinearGradient(0, 0, 0, 290);
                gradPurple.addColorStop(0, 'rgba(101, 81, 217, 0.32)');
                gradPurple.addColorStop(1, 'rgba(101, 81, 217, 0)');

                // Gradasi Disetujui
                const gradLavender = ctx.createLinearGradient(0, 0, 0, 290);
                gradLavender.addColorStop(0, 'rgba(169, 154, 251, 0.30)');
                gradLavender.addColorStop(1, 'rgba(169, 154, 251, 0)');

                new Chart(chartElement, {
                    type: 'line',

                    data: {
                        labels: @json($grafik['labels']),

                        datasets: [
                            {
                                label: 'Pengajuan',
                                data: @json($grafik['pengajuan']),
                                borderColor: purple,
                                backgroundColor: gradPurple,
                                fill: true,
                                tension: 0.4,
                                borderWidth: 3,
                                pointRadius: 0,
                                pointHoverRadius: 6,
                                pointHoverBackgroundColor: '#fff',
                                pointHoverBorderColor: purple,
                                pointHoverBorderWidth: 3
                            },
                            {
                                label: 'Disetujui',
                                data: @json($grafik['disetujui']),
                                borderColor: lavender,
                                backgroundColor: gradLavender,
                                fill: true,
                                tension: 0.4,
                                borderWidth: 3,
                                pointRadius: 0,
                                pointHoverRadius: 6,
                                pointHoverBackgroundColor: '#fff',
                                pointHoverBorderColor: lavender,
                                pointHoverBorderWidth: 3
                            }
                        ]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            mode: 'index',
                            intersect: false
                        },

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                backgroundColor: '#201747',
                                padding: 12,
                                cornerRadius: 10,
                                usePointStyle: true,
                                boxPadding: 6
                            }
                        },

                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },

                                border: {
                                    display: false
                                },

                                ticks: {
                                    color: '#7B82A3'
                                }
                            },

                            y: {
                                beginAtZero: true,

                                grid: {
                                    color: gridColor,
                                    borderDash: [4, 4]
                                },

                                border: {
                                    display: false
                                },

                                ticks: {
                                    stepSize: 10,
                                    color: '#7B82A3'
                                }
                            }
                        }
                    }
                });
            }


            // =================================================
            // 4B. DIAGRAM DONAT STATUS PENGAJUAN
            // =================================================

            const statusElement = document.getElementById('statusChart');

            if (statusElement) {
                new Chart(statusElement, {
                    type: 'doughnut',

                    data: {
                        labels: [
                            'Menunggu',
                            'Disetujui',
                            'Ditolak'
                        ],

                        datasets: [
                            {
                                data: [
                                    {{ $menunggu }},
                                    {{ $disetujui }},
                                    {{ $ditolak }}
                                ],

                                backgroundColor: [
                                    purple,
                                    lavender,
                                    orange
                                ],

                                borderWidth: 0,
                                hoverOffset: 5
                            }
                        ]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '74%',

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                backgroundColor: '#201747',
                                padding: 12
                            }
                        }
                    }
                });
            }

        });
    </script>

@endsection