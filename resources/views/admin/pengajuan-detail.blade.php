@extends('layouts.admin')

@section('title', 'Detail Pengajuan PKL')

@section('content')

<link rel="stylesheet" href="{{ asset('css/admin-detail.css') }}">

@php
    $status = $pengajuan->status instanceof \App\Enums\StatusPengajuan
        ? $pengajuan->status->value
        : ($pengajuan->status ?? 'menunggu');

    $status = strtolower((string) $status);

    $statusClass = match ($status) {
        'menunggu' => 'detail-status-menunggu',
        'diproses' => 'detail-status-diproses',
        'disetujui' => 'detail-status-disetujui',
        'ditolak' => 'detail-status-ditolak',
        default => 'detail-status-menunggu',
    };

    $nama = $pengajuan->nama
        ?? $pengajuan->user?->name
        ?? '-';
@endphp

<div class="detail-pengajuan-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <span class="detail-eyebrow">MANAJEMEN PKL</span>
            <h1>Detail Pengajuan PKL</h1>
            <p>Informasi lengkap pengajuan Praktik Kerja Lapangan siswa.</p>
        </div>

        <a href="{{ route('admin.pengajuan.index') }}" class="detail-back-button">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="detail-alert detail-alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="detail-alert detail-alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- STATUS --}}
    <div class="detail-status-card">
        <div>
            <span class="detail-label">Status Pengajuan</span>
            <h2>{{ ucfirst($status) }}</h2>
            <p>
                Pengajuan dikirim pada
                {{ $pengajuan->created_at
                    ? $pengajuan->created_at->format('d F Y, H:i')
                    : '-' }}
            </p>
        </div>

        <span class="detail-status-badge {{ $statusClass }}">
            {{ ucfirst($status) }}
        </span>
    </div>

    {{-- DATA SISWA --}}
    <div class="detail-card">
        <div class="detail-card-heading">
            <div class="detail-icon">
                <i class="bi bi-person"></i>
            </div>
            <div>
                <h2>Data Diri Siswa</h2>
                <p>Informasi identitas siswa yang mengajukan PKL.</p>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Nama Lengkap</span>
                <strong>{{ $nama }}</strong>
            </div>

            <div class="detail-item">
                <span>NIS / NISN</span>
                <strong>{{ $pengajuan->nis ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Kelas</span>
                <strong>{{ $pengajuan->kelas ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Jurusan</span>
                <strong>{{ $pengajuan->jurusan ?? '-' }}</strong>
            </div>
        </div>
    </div>

    {{-- DATA TEMPAT PKL --}}
    <div class="detail-card">
        <div class="detail-card-heading">
            <div class="detail-icon detail-icon-blue">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <h2>Informasi Tempat PKL</h2>
                <p>Informasi perusahaan tujuan Praktik Kerja Lapangan.</p>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item detail-item-full">
                <span>Nama Instansi / Tempat PKL</span>
                <strong>{{ $pengajuan->instansi ?? '-' }}</strong>
            </div>
        </div>
    </div>

    {{-- DOKUMEN --}}
    <div class="detail-card">
        <div class="detail-card-heading">
            <div class="detail-icon detail-icon-purple">
                <i class="bi bi-file-earmark-pdf"></i>
            </div>
            <div>
                <h2>Dokumen Pengajuan</h2>
                <p>Dokumen PDF yang telah diunggah oleh siswa.</p>
            </div>
        </div>

        <div class="detail-document">
            <div class="detail-document-info">
                <div class="detail-document-icon">
                    <i class="bi bi-file-earmark-pdf"></i>
                </div>
                <div>
                    <strong>{{ $pengajuan->dokumen_nama ?? 'Dokumen Pengajuan' }}</strong>
                    <span>File PDF</span>
                </div>
            </div>

            @if($pengajuan->dokumen_path)
                <a href="{{ route('admin.pengajuan.dokumen', $pengajuan->id) }}"
                   class="detail-document-button">
                    <i class="bi bi-download"></i>
                    Unduh Dokumen
                </a>
            @else
                <span>Dokumen tidak tersedia.</span>
            @endif
        </div>
    </div>

    {{-- CATATAN --}}
    <div class="detail-card">
        <div class="detail-card-heading">
            <div class="detail-icon detail-icon-orange">
                <i class="bi bi-chat-left-text"></i>
            </div>
            <div>
                <h2>Catatan Admin</h2>
                <p>Catatan terkait pengajuan PKL siswa.</p>
            </div>
        </div>

        <div class="detail-note">
            {{ $pengajuan->catatan ?: 'Belum ada catatan dari admin.' }}
        </div>
    </div>

    {{-- KEPUTUSAN ADMIN --}}
    @if(!in_array($status, ['disetujui', 'ditolak']))

        <div class="detail-card">
            <div class="detail-card-heading">
                <div class="detail-icon detail-icon-orange">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div>
                    <h2>Keputusan Admin</h2>
                    <p>Tentukan hasil pemeriksaan pengajuan PKL siswa.</p>
                </div>
            </div>

            <div class="detail-decision">

                {{-- FORM MENYETUJUI --}}
                <form
                    action="{{ route('admin.pengajuan.updateStatus', $pengajuan->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="disetujui">

                    <button type="submit" class="btn-approve">
                        <i class="bi bi-check-circle"></i>
                        Setujui Pengajuan
                    </button>
                </form>

                {{-- FORM MENOLAK --}}
                <form
                    action="{{ route('admin.pengajuan.updateStatus', $pengajuan->id) }}"
                    method="POST"
                    class="reject-form"
                    onsubmit="return confirm('Apakah kamu yakin ingin menolak pengajuan ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" value="ditolak">

                    <div class="detail-item">
                        <label for="catatan">
                            Alasan Penolakan
                            <span style="color: red">*</span>
                        </label>

                        <textarea
                            name="catatan"
                            id="catatan"
                            rows="4"
                            maxlength="1000"
                            placeholder="Tuliskan alasan mengapa pengajuan PKL ditolak..."
                            required
                        >{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-reject">
                        <i class="bi bi-x-circle"></i>
                        Tolak Pengajuan
                    </button>
                </form>

            </div>
        </div>

    @else

        <div class="detail-card">
            <div class="detail-card-heading">
                <div class="detail-icon">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div>
                    <h2>Keputusan Sudah Diberikan</h2>
                    <p>Pengajuan ini sudah memiliki keputusan akhir.</p>
                </div>
            </div>

            @if($status === 'ditolak')
                <div class="detail-note">
                    <strong>Pesan penolakan:</strong>
                    <p>{{ $pengajuan->catatan }}</p>
                </div>
            @endif
        </div>

    @endif

    {{-- FOOTER --}}
    <div class="detail-footer">
        <a href="{{ route('admin.pengajuan.index') }}" class="detail-back-button">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Data Pengajuan
        </a>
    </div>

</div>

@endsection