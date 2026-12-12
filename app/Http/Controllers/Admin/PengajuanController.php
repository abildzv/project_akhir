<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\StatusPengajuan;
use App\Interfaces\DokumenStorageInterface;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengajuanController extends Controller
{
    /**
     * Menampilkan daftar pengajuan.
     */
    public function index(Request $request)
    {
        $query = Pengajuan::with('user');

        // Pencarian nama dan NIS
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Statistik pengajuan
        $totalPengajuan = Pengajuan::count();

        $menungguVerifikasi = Pengajuan::where(
            'status',
            StatusPengajuan::Menunggu->value
        )->count();

        $disetujui = Pengajuan::where(
            'status',
            StatusPengajuan::Disetujui->value
        )->count();

        $ditolak = Pengajuan::where(
            'status',
            StatusPengajuan::Ditolak->value
        )->count();

        // Ambil data pengajuan
        $pengajuan = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengajuan', compact(
            'totalPengajuan',
            'menungguVerifikasi',
            'disetujui',
            'ditolak',
            'pengajuan'
        ));
    }

    /**
     * Menampilkan detail pengajuan.
     */
    public function show(int $id)
    {
        $pengajuan = Pengajuan::with('user')
            ->findOrFail($id);

        return view('admin.pengajuan-detail', compact('pengajuan'));
    }

    /**
     * Menyetujui atau menolak pengajuan.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:disetujui,ditolak',
            ],
            'catatan' => [
                'required_if:status,ditolak',
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'status.required' => 'Status pengajuan wajib dipilih.',
            'status.in' => 'Status pengajuan tidak valid.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);

        // Ubah status sesuai pilihan admin
        $pengajuan->status = StatusPengajuan::from(
            $validated['status']
        );

        // Simpan pesan jika ditolak.
        // Hapus catatan lama jika pengajuan disetujui.
        $pengajuan->catatan = $validated['status'] === 'ditolak'
            ? $validated['catatan']
            : null;

        $pengajuan->save();

        $pesan = $validated['status'] === 'disetujui'
            ? 'Pengajuan PKL berhasil disetujui.'
            : 'Pengajuan PKL berhasil ditolak. Pesan penolakan berhasil disimpan.';

        return redirect()
            ->route('admin.pengajuan.show', $pengajuan->id)
            ->with('success', $pesan);
    }

    /**
     * Mengunduh dokumen pengajuan.
     */
    public function dokumen(
        int $id,
        DokumenStorageInterface $storage
    ): StreamedResponse {
        $pengajuan = Pengajuan::findOrFail($id);

        abort_unless(
            $storage->ada($pengajuan->dokumen_path),
            404,
            'Dokumen tidak ditemukan.'
        );

        return $storage->unduh(
            $pengajuan->dokumen_path,
            $pengajuan->dokumen_nama
        );
    }
}