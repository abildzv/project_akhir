@extends('layouts.admin')

@section('title', 'Pengaturan | PKL Online')
@section('page-heading', 'Pengaturan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endpush

@section('content')

@php
    // $pengaturan dikirim dari PengaturanController@index
    $pengaturan = $pengaturan ?? null;

    $dibukaSetting = $pengaturan ? (bool) $pengaturan->pengajuan_dibuka : true;
    $sedangBuka    = $pengaturan ? $pengaturan->isOpen() : true;
@endphp

<div class="pengaturan-page">

    {{-- =====================================================
         1. HEADER (banner)
         ===================================================== --}}
    <div class="pengaturan-header">
        <div>
            <span class="pengaturan-eyebrow">AKUN ADMINISTRATOR</span>
            <h1>Pengaturan</h1>
            <p>Kelola profil akun dan pengaturan pengajuan PKL.</p>
        </div>
        <div class="pengaturan-header-icon">
            <i class="bi bi-gear-fill"></i>
        </div>
    </div>

    {{-- =====================================================
         2. NOTIFIKASI
         ===================================================== --}}
    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- =====================================================
         3. KARTU PENGATURAN
         ===================================================== --}}
    <div class="pengaturan-layout">

        {{-- 3a. Profil admin --}}
        <div class="pengaturan-card">
            <div class="pengaturan-card-header">
                <div class="pengaturan-icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div>
                    <h5>Profil Administrator</h5>
                    <p>Ubah informasi akun admin.</p>
                </div>
            </div>

            <form action="{{ route('admin.pengaturan.profil.update') }}"
                  method="POST">
                @csrf
                @method('PUT')

                {{-- Pratinjau avatar + nama --}}
                <div class="profil-preview">
                    <div class="profil-avatar">
                        {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <h6>{{ $admin->name ?? 'Administrator' }}</h6>
                        <span>Administrator</span>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label for="name">Nama Admin</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $admin->name) }}"
                           required>
                </div>

                <div class="form-group-custom">
                    <label for="email">Email Admin</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $admin->email) }}"
                           required>
                </div>

                <button type="submit" class="btn-simpan">
                    <i class="bi bi-save"></i>
                    Simpan Perubahan
                </button>
            </form>
        </div>

        {{-- 3b. Pengaturan pengajuan PKL --}}
        <div class="pengaturan-card">
            <div class="pengaturan-card-header">
                <div class="pengaturan-icon pengajuan">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <h5>Pengaturan Pengajuan PKL</h5>
                    <p>Atur kapan siswa dapat mengajukan PKL.</p>
                </div>
            </div>

            <form action="{{ route('admin.pengaturan.pengajuan.update') }}"
                  method="POST">
                @csrf
                @method('PUT')

                {{-- Saklar buka / tutup --}}
                <div class="toggle-row">
                    <div>
                        <strong>Pengajuan PKL dibuka</strong>
                        <span>Matikan untuk menutup pengajuan baru dari siswa.</span>
                    </div>

                    <label class="switch" for="pengajuan_dibuka">
                        <input type="hidden" name="pengajuan_dibuka" value="0">
                        <input type="checkbox"
                               id="pengajuan_dibuka"
                               name="pengajuan_dibuka"
                               value="1"
                               {{ old('pengajuan_dibuka', $dibukaSetting) ? 'checked' : '' }}>
                        <span class="switch-slider"></span>
                    </label>
                </div>

                {{-- Periode pengajuan --}}
                <div class="form-row-2">
                    <div class="form-group-custom">
                        <label for="tanggal_mulai">Tanggal Pembukaan</label>
                        <input type="date"
                               id="tanggal_mulai"
                               name="tanggal_mulai"
                               value="{{ old('tanggal_mulai', $pengaturan?->tanggal_mulai?->format('Y-m-d')) }}">
                    </div>

                    <div class="form-group-custom">
                        <label for="tanggal_selesai">Tanggal Penutupan</label>
                        <input type="date"
                               id="tanggal_selesai"
                               name="tanggal_selesai"
                               value="{{ old('tanggal_selesai', $pengaturan?->tanggal_selesai?->format('Y-m-d')) }}">
                    </div>
                </div>

                <p class="form-hint">
                    Kosongkan tanggal jika pengajuan tidak dibatasi periode.
                </p>

                {{-- Pengumuman untuk siswa --}}
                <div class="form-group-custom">
                    <label for="pengumuman">Pengumuman untuk Siswa</label>
                    <textarea id="pengumuman"
                              name="pengumuman"
                              rows="3"
                              maxlength="500"
                              placeholder="Contoh: Pengajuan PKL dibuka 1 sampai 30 November.">{{ old('pengumuman', $pengaturan?->pengumuman) }}</textarea>
                    <small>Ditampilkan kepada siswa, terutama saat pengajuan ditutup.</small>
                </div>

                <button type="submit" class="btn-simpan">
                    <i class="bi bi-save"></i>
                    Simpan Pengaturan
                </button>
            </form>
        </div>

        {{-- 3c. Informasi sistem --}}
        <div class="pengaturan-card info-sistem-card">
            <div class="pengaturan-card-header">
                <div class="pengaturan-icon sistem">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div>
                    <h5>Informasi Sistem</h5>
                    <p>Informasi aplikasi pengajuan PKL.</p>
                </div>
            </div>

            <div class="info-sistem-row">
                <span>Nama Aplikasi</span>
                <strong>Sistem Pengajuan PKL</strong>
            </div>

            <div class="info-sistem-row">
                <span>Versi Aplikasi</span>
                <strong>1.0.0</strong>
            </div>

            <div class="info-sistem-row">
                <span>Pengguna Aktif</span>
                <strong>{{ $admin->name }}</strong>
            </div>

            <div class="info-sistem-row">
                <span>Pengajuan PKL</span>
                @if ($sedangBuka)
                    <span class="status-aktif">
                        <i class="bi bi-circle-fill"></i> Dibuka
                    </span>
                @else
                    <span class="status-tutup">
                        <i class="bi bi-circle-fill"></i> Ditutup
                    </span>
                @endif
            </div>

            <div class="info-sistem-row">
                <span>Status</span>
                <span class="status-aktif">
                    <i class="bi bi-circle-fill"></i> Aktif
                </span>
            </div>
        </div>

    </div>
</div>
@endsection