@extends('layouts.admin')

@section('title', 'Data Pengajuan PKL')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengajuan.css') }}">
@endpush

@section('content')
    <div class="pengajuan-page">

        {{-- HEADER HALAMAN --}}
        <div class="pengajuan-header">
            <div>
                <span class="pengajuan-eyebrow">MANAJEMEN PKL</span>
                <h1>Data Pengajuan PKL</h1>
                <p>Kelola dan pantau seluruh pengajuan PKL siswa.</p>
            </div>

            <div class="pengajuan-header-icon">
                <i class="bi bi-clipboard2-check"></i>
            </div>
        </div>

        {{-- RINGKASAN PENGAJUAN --}}
        <div class="pengajuan-stats">

            {{-- TOTAL PENGAJUAN --}}
            <div class="pengajuan-stat-card">
                <div class="pengajuan-stat-icon stat-blue">
                    <i class="bi bi-files"></i>
                </div>

                <div>
                    <p>Total Pengajuan</p>
                    <h3>{{ $totalPengajuan ?? 0 }}</h3>
                </div>
            </div>

            {{-- PENGAJUAN MENUNGGU --}}
            <div class="pengajuan-stat-card">
                <div class="pengajuan-stat-icon stat-orange">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div>
                    <p>Menunggu</p>
                    <h3>{{ $menungguVerifikasi ?? 0 }}</h3>
                </div>
            </div>

            {{-- PENGAJUAN DISETUJUI --}}
            <div class="pengajuan-stat-card">
                <div class="pengajuan-stat-icon stat-green">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div>
                    <p>Disetujui</p>
                    <h3>{{ $disetujui ?? 0 }}</h3>
                </div>
            </div>

            {{-- PENGAJUAN DITOLAK --}}
            <div class="pengajuan-stat-card">
                <div class="pengajuan-stat-icon stat-red">
                    <i class="bi bi-x-circle"></i>
                </div>

                <div>
                    <p>Ditolak</p>
                    <h3>{{ $ditolak ?? 0 }}</h3>
                </div>
            </div>

        </div>

        {{-- PANEL DATA PENGAJUAN --}}
        <div class="pengajuan-panel">

            {{-- HEADER PANEL --}}
            <div class="pengajuan-panel-header">
                <div>
                    <h2>Daftar Pengajuan</h2>
                    <p>Informasi pengajuan PKL yang dikirimkan siswa.</p>
                </div>

                <span class="pengajuan-total">
                    {{ isset($pengajuan) ? $pengajuan->total() : 0 }} data
                </span>
            </div>

            {{-- FORM PENCARIAN DAN FILTER --}}
            <form
                action="{{ url('/admin/pengajuan') }}"
                method="GET"
                class="pengajuan-filter"
            >

                {{-- INPUT PENCARIAN --}}
                <div class="pengajuan-search">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama siswa atau NIS..."
                        aria-label="Cari nama siswa atau NIS"
                    >
                </div>

                {{-- FILTER STATUS --}}
                <div class="pengajuan-filter-status">
                    <i class="bi bi-funnel"></i>

                    <select
                        name="status"
                        aria-label="Filter status"
                    >
                        <option value="">Semua Status</option>

                        <option
                            value="menunggu"
                            {{ request('status') === 'menunggu' ? 'selected' : '' }}
                        >
                            Menunggu
                        </option>

                        <option
                            value="disetujui"
                            {{ request('status') === 'disetujui' ? 'selected' : '' }}
                        >
                            Disetujui
                        </option>

                        <option
                            value="ditolak"
                            {{ request('status') === 'ditolak' ? 'selected' : '' }}
                        >
                            Ditolak
                        </option>
                    </select>
                </div>

                {{-- TOMBOL CARI --}}
                <button
                    type="submit"
                    class="btn-filter"
                >
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                {{-- TOMBOL RESET --}}
                <a
                    href="{{ url('/admin/pengajuan') }}"
                    class="btn-reset"
                >
                    Reset
                </a>

            </form>

            {{-- TABEL DATA PENGAJUAN --}}
            <div class="pengajuan-table-wrapper">

                <table class="pengajuan-table">

                    {{-- HEADER KOLOM --}}
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>NIS/NISN</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Tempat PKL</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Dokumen Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    {{-- ISI TABEL --}}
                    <tbody>

                        @forelse($pengajuan ?? [] as $item)

                            @php
                                // STATUS PENGAJUAN
                                $status = $item->status instanceof \App\Enums\StatusPengajuan
                                    ? $item->status->value
                                    : ($item->status ?? 'menunggu');

                                $status = strtolower((string) $status);

                                // DATA SISWA
                                $user = $item->user;

                                $nama = $item->nama
                                    ?? $user?->name
                                    ?? '-';

                                $nis = $item->nis ?? '-';
                                $kelas = $item->kelas ?? '-';
                                $jurusan = $item->jurusan ?? '-';

                                // TEMPAT PKL
                                $tempat = $item->instansi ?? '-';

                                // DOKUMEN PENGAJUAN
                                $dokumen = $item->dokumen_path;

                                // CLASS STATUS
                                $statusClass = match ($status) {
                                    'menunggu' => 'status-menunggu',
                                    'disetujui' => 'status-disetujui',
                                    'ditolak' => 'status-ditolak',
                                    default => 'status-menunggu',
                                };

                                // NOMOR URUT
                                $nomor = $loop->iteration;

                                if (method_exists($pengajuan, 'currentPage')) {
                                    $nomor += ($pengajuan->currentPage() - 1)
                                        * $pengajuan->perPage();
                                }
                            @endphp

                            <tr>

                                {{-- NOMOR --}}
                                <td>
                                    {{ $nomor }}
                                </td>

                                {{-- NAMA SISWA --}}
                                <td>
                                    <div class="pengajuan-student">

                                        <div class="pengajuan-avatar">
                                            {{ strtoupper(substr($nama, 0, 1)) }}
                                        </div>

                                        <strong>
                                            {{ $nama }}
                                        </strong>

                                    </div>
                                </td>

                                {{-- NIS/NISN --}}
                                <td>
                                    {{ $nis }}
                                </td>

                                {{-- KELAS --}}
                                <td>
                                    {{ $kelas }}
                                </td>

                                {{-- JURUSAN --}}
                                <td>
                                    {{ $jurusan }}
                                </td>

                                {{-- TEMPAT PKL --}}
                                <td>
                                    {{ $tempat }}
                                </td>

                                {{-- TANGGAL PENGAJUAN --}}
                                <td>
                                    {{ $item->created_at
                                        ? $item->created_at->format('d M Y')
                                        : '-' }}
                                </td>

                                {{-- DOKUMEN PENGAJUAN --}}
                                <td>
                                    @if($dokumen)
                                        <a
                                            href="{{ route('admin.pengajuan.dokumen', $item->id) }}"
                                            class="btn-detail"
                                            title="Unduh dokumen"
                                        >
                                            <i class="bi bi-file-earmark-pdf"></i>
                                            Lihat Dokumen
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                {{-- STATUS PENGAJUAN --}}
                                <td>
                                    <span class="pengajuan-badge {{ $statusClass }}">
                                        <span></span>
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>

                                {{-- AKSI DETAIL --}}
                                <td>
                                    <a
                                        href="{{ route('admin.pengajuan.show', $item->id) }}"
                                        class="btn-detail"
                                        title="Lihat detail"
                                    >
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            {{-- KONDISI DATA KOSONG --}}
                            <tr>
                                <td colspan="10">

                                    <div class="pengajuan-empty">
                                        <i class="bi bi-inbox"></i>

                                        <h3>Belum ada pengajuan</h3>

                                        <p>
                                            Data pengajuan siswa akan muncul di sini.
                                        </p>
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if(isset($pengajuan) && method_exists($pengajuan, 'links'))
                <div class="pengajuan-pagination">
                    {{ $pengajuan->withQueryString()->links() }}
                </div>
            @endif

        </div>

    </div>
@endsection