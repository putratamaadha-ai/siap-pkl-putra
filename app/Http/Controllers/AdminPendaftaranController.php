<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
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

        $auditLogs = AuditLog::with('user')
            ->latest()
            ->limit(20)
            ->get();

        return view('dashboards.admin', [
            'title' => 'Dashboard Admin Instansi',
            'user' => $user,
            'pendaftarans' => $pendaftarans,
            'auditLogs' => $auditLogs,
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

        $namaPeserta = $pendaftaran->user->name ?? 'Peserta #' . $pendaftaran->user_id;
        $catatan = $validated['catatan_admin'] ? " | Catatan: {$validated['catatan_admin']}" : '';

        AuditLog::create([
            'user_id' => $request->user()?->id,
            'peran' => $request->user()?->role,
            'aktivitas' => 'Update Status Pendaftaran',
            'keterangan' => "Mengubah status pendaftaran {$namaPeserta} menjadi {$validated['status']}{$catatan}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Status pendaftaran {$namaPeserta} diperbarui menjadi {$validated['status']}.");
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

        $namaPeserta = $berkas->pendaftaran?->user?->name ?? 'Peserta';
        $catatan = $validated['catatan_berkas'] ? " | Catatan: {$validated['catatan_berkas']}" : '';

        AuditLog::create([
            'user_id' => $request->user()?->id,
            'peran' => $request->user()?->role,
            'aktivitas' => 'Verifikasi Berkas Pendaftaran',
            'keterangan' => "Menandai berkas \"{$berkas->nama_berkas}\" milik {$namaPeserta} sebagai {$validated['status_verifikasi']}{$catatan}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Verifikasi berkas \"{$berkas->nama_berkas}\" berhasil disimpan.");
    }
}