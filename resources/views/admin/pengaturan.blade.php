@extends('layouts.admin')

@section('title', 'Pengaturan | PKL Online')
@section('page-heading', 'Pengaturan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endpush

@section('content')

@php
    $dibukaSetting = $pengaturan ? (bool) $pengaturan->pengajuan_dibuka : true;
    $sedangBuka = $pengaturan ? $pengaturan->isOpen() : true;
@endphp

<div class="pengaturan-page">

    {{-- HEADER --}}
    <div class="pengaturan-header">
        <div>
            <span class="pengaturan-eyebrow">ADMINISTRATOR</span>
            <h1>Pengaturan</h1>
            <p>Kelola akun administrator dan sistem pengajuan Praktik Kerja Lapangan.</p>
        </div>

        <div class="pengaturan-header-icon">
            <i class="bi bi-gear-fill"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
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

    <div class="pengaturan-layout">

        {{-- PROFIL ADMIN --}}
        <div class="pengaturan-card profil-card">

            <div class="pengaturan-card-header">
                <div class="pengaturan-icon">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>
                    <h5>Profil Administrator</h5>
                    <p>Kelola informasi akun administrator.</p>
                </div>
            </div>

            <form action="{{ route('admin.pengaturan.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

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
                    <label for="name">Nama Administrator</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $admin->name) }}"
                        placeholder="Masukkan nama administrator"
                        required
                    >
                </div>

                <div class="form-group-custom">
                    <label for="email">Email Administrator</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $admin->email) }}"
                        placeholder="Masukkan email administrator"
                        required
                    >
                </div>

                <button type="submit" class="btn-simpan">
                    <i class="bi bi-save"></i>
                    Simpan Perubahan
                </button>
            </form>
        </div>

        {{-- PENGATURAN PENGAJUAN PKL --}}
        <div class="pengaturan-card pengajuan-card">

            <div class="pengaturan-card-header">
                <div class="pengaturan-icon pengajuan">
                    <i class="bi bi-calendar-check"></i>
                </div>

                <div>
                    <h5>Pengaturan Pengajuan PKL</h5>
                    <p>Atur periode dan ketersediaan pengajuan PKL siswa.</p>
                </div>
            </div>

            {{-- STATUS PENGAJUAN --}}
            <div class="pengajuan-status {{ $sedangBuka ? 'status-buka' : 'status-tutup' }}">
                <div class="status-icon">
                    <i class="bi {{ $sedangBuka ? 'bi-check-circle-fill' : 'bi-lock-fill' }}"></i>
                </div>

                <div class="status-description">
                    <strong>
                        {{ $sedangBuka ? 'Pengajuan PKL Sedang Dibuka' : 'Pengajuan PKL Sedang Ditutup' }}
                    </strong>

                    <span>
                        {{ $sedangBuka
                            ? 'Siswa dapat melakukan pengajuan PKL sesuai periode yang ditentukan.'
                            : 'Siswa belum dapat melakukan pengajuan PKL.' }}
                    </span>
                </div>

                <span class="status-badge">
                    {{ $sedangBuka ? 'DIBUKA' : 'DITUTUP' }}
                </span>
            </div>

            <form action="{{ route('admin.pengaturan.pengajuan.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- KONTROL PENGAJUAN --}}
                <div class="pengajuan-control">
                    <div>
                        <h6>Kontrol Pengajuan</h6>
                        <p>Aktifkan atau nonaktifkan pengajuan PKL siswa.</p>
                    </div>

                    <label class="switch" for="pengajuan_dibuka">
                        <input type="hidden" name="pengajuan_dibuka" value="0">

                        <input
                            type="checkbox"
                            id="pengajuan_dibuka"
                            name="pengajuan_dibuka"
                            value="1"
                            {{ old('pengajuan_dibuka', $dibukaSetting) ? 'checked' : '' }}
                        >

                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="pengaturan-divider"></div>

                {{-- PERIODE --}}
                <div class="section-form-title">
                    <div class="section-form-icon">
                        <i class="bi bi-calendar-range"></i>
                    </div>

                    <div>
                        <h6>Periode Pengajuan</h6>
                        <p>Tentukan jadwal pembukaan dan penutupan pengajuan.</p>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group-custom">
                        <label for="tanggal_mulai">
                            <i class="bi bi-calendar-plus"></i>
                            Tanggal Pembukaan
                        </label>

                        <input
                            type="date"
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            value="{{ old('tanggal_mulai', $pengaturan?->tanggal_mulai?->format('Y-m-d')) }}"
                        >
                    </div>

                    <div class="form-group-custom">
                        <label for="tanggal_selesai">
                            <i class="bi bi-calendar-x"></i>
                            Tanggal Penutupan
                        </label>

                        <input
                            type="date"
                            id="tanggal_selesai"
                            name="tanggal_selesai"
                            value="{{ old('tanggal_selesai', $pengaturan?->tanggal_selesai?->format('Y-m-d')) }}"
                        >
                    </div>
                </div>

                <div class="form-hint">
                    <i class="bi bi-info-circle"></i>
                    Kosongkan tanggal jika pengajuan tidak dibatasi periode.
                </div>

                <div class="pengaturan-divider"></div>

                {{-- PENGUMUMAN --}}
                <div class="section-form-title">
                    <div class="section-form-icon">
                        <i class="bi bi-megaphone"></i>
                    </div>

                    <div>
                        <h6>Pengumuman untuk Siswa</h6>
                        <p>Berikan informasi terkait proses pengajuan PKL.</p>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label for="pengumuman">Isi Pengumuman</label>

                    <textarea
                        id="pengumuman"
                        name="pengumuman"
                        rows="4"
                        maxlength="500"
                        placeholder="Tuliskan pengumuman atau informasi pengajuan PKL untuk siswa..."
                    >{{ old('pengumuman', $pengaturan?->pengumuman) }}</textarea>

                    <small>Maksimal 500 karakter. Pengumuman dapat ditampilkan pada halaman siswa.</small>
                </div>

                <div class="pengajuan-footer">
                    <div class="footer-info">
                        <i class="bi bi-shield-check"></i>
                        Periksa kembali pengaturan sebelum menyimpan.
                    </div>

                    <button type="submit" class="btn-simpan">
                        <i class="bi bi-check2-circle"></i>
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
