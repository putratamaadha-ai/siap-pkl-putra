<?php

namespace App\Http\Controllers;

use App\Models\BerkasPendaftaran;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPendaftaranController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $pendaftarans = Pendaftaran::with(['user', 'bidang', 'anggotaKelompoks', 'berkasPendaftarans'])
            ->latest()
            ->get();

        return view('dashboards.admin', [
            'title' => 'Dashboard Admin Instansi',
            'user' => $user,
            'pendaftarans' => $pendaftarans,
        ]);
    }

    public function updateStatus(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diterima,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status pendaftaran wajib dipilih.',
            'status.in' => 'Status pendaftaran tidak valid.',
        ]);

        $pendaftaran->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Status pendaftaran {$pendaftaran->user->name} diperbarui menjadi {$validated['status']}.");
    }

    public function verifyBerkas(Request $request, BerkasPendaftaran $berkas): RedirectResponse
    {
        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:belum_diperiksa,valid,tidak_valid'],
            'catatan_berkas' => ['nullable', 'string', 'max:1000'],
        ], [
            'status_verifikasi.required' => 'Status verifikasi berkas wajib dipilih.',
            'status_verifikasi.in' => 'Status verifikasi berkas tidak valid.',
        ]);

        $berkas->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'catatan_berkas' => $validated['catatan_berkas'] ?? null,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Verifikasi berkas \"{$berkas->nama_berkas}\" berhasil disimpan.");
    }
}