<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function index()
    {
        $admin = Auth::user();

        if (!$admin) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $pengaturan = PengaturanPkl::current();

        return view('admin.pengaturan', compact('admin', 'pengaturan'));
    }

    public function updateProfil(Request $request)
    {
        $admin = Auth::user();

        if (!$admin) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];
        $admin->save();

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }

    
    public function updatePengajuan(Request $request)
    {
        $validated = $request->validate([
            'pengajuan_dibuka' => ['required', 'boolean'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai'
            ],
            'pengumuman' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_selesai.after_or_equal' =>
                'Tanggal penutupan tidak boleh sebelum tanggal pembukaan.',
            'pengumuman.max' =>
                'Pengumuman maksimal 500 karakter.',
        ]);

        $pengaturan = PengaturanPkl::current();

        $pengaturan->update([
            'pengajuan_dibuka' => (bool) $validated['pengajuan_dibuka'],
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'pengumuman' => $validated['pengumuman'] ?? null,
        ]);

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan pengajuan PKL berhasil diperbarui.');
    }

}