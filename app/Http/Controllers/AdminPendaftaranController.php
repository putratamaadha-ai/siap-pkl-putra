<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelompok;
use App\Models\AuditLog;
use App\Models\BerkasPendaftaran;
use App\Models\Bidang;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPendaftaranController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $pendaftarans = Pendaftaran::with(['user', 'bidang', 'anggotaKelompoks.bidang', 'berkasPendaftarans'])
            ->latest()
            ->get();

        $bidangs = Bidang::withCount('pendaftarans')
            ->orderBy('nama_bidang')
            ->get()
            ->map(function (Bidang $bidang) {
                $bidang->slot_terpakai = $bidang->slotTerpakai();
                $bidang->sisa_kuota = $bidang->sisaKuota();

                return $bidang;
            });

        $auditLogs = AuditLog::with('user')
            ->latest()
            ->limit(20)
            ->get();

        return view('dashboards.admin', [
            'title' => 'Dashboard Admin Instansi',
            'user' => $user,
            'pendaftarans' => $pendaftarans,
            'bidangs' => $bidangs,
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

        if ($validated['status'] === 'diterima' && $pendaftaran->status !== 'diterima') {
            $pendaftaran->loadMissing('anggotaKelompoks');
            $kebutuhanPerBidang = [];

            $kebutuhanPerBidang[$pendaftaran->bidang_id] = ($kebutuhanPerBidang[$pendaftaran->bidang_id] ?? 0) + 1;
            foreach ($pendaftaran->anggotaKelompoks as $anggota) {
                $bId = $anggota->bidang_id ?: $pendaftaran->bidang_id;
                $kebutuhanPerBidang[$bId] = ($kebutuhanPerBidang[$bId] ?? 0) + 1;
            }

            foreach ($kebutuhanPerBidang as $bId => $butuh) {
                $bidang = Bidang::find($bId);
                if (! $bidang) {
                    continue;
                }
                $sisa = $bidang->sisaKuota($pendaftaran->id);
                if ($butuh > $sisa) {
                    return back()->withErrors([
                        'status' => "Sisa kuota bidang \"{$bidang->nama_bidang}\" tidak mencukupi (tersisa {$sisa} slot, butuh {$butuh} slot).",
                    ]);
                }
            }
        }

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

        return back()->with('success', "Status pendaftaran {$namaPeserta} diperbarui menjadi {$validated['status']}.");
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

        return back()->with('success', "Verifikasi berkas \"{$berkas->nama_berkas}\" berhasil disimpan.");
    }

    public function moveBidang(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $validated = $request->validate([
            'bidang_id' => ['required', 'exists:bidangs,id'],
            'anggota_kelompok_id' => ['nullable', 'exists:anggota_kelompoks,id'],
        ], [
            'bidang_id.required' => 'Bidang tujuan wajib dipilih.',
            'bidang_id.exists' => 'Bidang tujuan tidak ditemukan.',
        ]);

        $bidangTujuan = Bidang::findOrFail($validated['bidang_id']);

        if (! $bidangTujuan->is_aktif) {
            return back()->withErrors([
                'bidang_id' => "Bidang \"{$bidangTujuan->nama_bidang}\" sedang nonaktif.",
            ]);
        }

        // Mode 1: Pindahkan 1 anggota kelompok tertentu saja (pecah bidang)
        if (! empty($validated['anggota_kelompok_id'])) {
            $anggota = AnggotaKelompok::with('bidang')
                ->where('id', $validated['anggota_kelompok_id'])
                ->where('pendaftaran_id', $pendaftaran->id)
                ->firstOrFail();

            $bidangSaatIniId = (int) ($anggota->bidang_id ?: $pendaftaran->bidang_id);
            if ($bidangSaatIniId === (int) $bidangTujuan->id) {
                return back()->with('info', "Anggota {$anggota->nama_lengkap} sudah berada pada bidang tersebut.");
            }

            if ($bidangTujuan->sisaKuota(null, $anggota->id) < 1) {
                return back()->withErrors([
                    'bidang_id' => "Sisa kuota bidang \"{$bidangTujuan->nama_bidang}\" sudah penuh.",
                ]);
            }

            $bidangLamaNama = $anggota->bidang?->nama_bidang ?? ($pendaftaran->bidang->nama_bidang ?? 'Bidang awal');
            $anggota->update(['bidang_id' => $bidangTujuan->id]);

            AuditLog::create([
                'user_id' => $request->user()?->id,
                'peran' => $request->user()?->role,
                'aktivitas' => 'Pindah Bidang Anggota Kelompok',
                'keterangan' => "Memindahkan anggota {$anggota->nama_lengkap} dari \"{$bidangLamaNama}\" ke \"{$bidangTujuan->nama_bidang}\"",
                'ip_address' => $request->ip(),
            ]);

            return back()->with('success', "Anggota {$anggota->nama_lengkap} dipindahkan ke bidang \"{$bidangTujuan->nama_bidang}\".");
        }

        // Mode 2: Pindahkan ketua + anggota yang belum dipecah bidangnya
        if ((int) $pendaftaran->bidang_id === (int) $bidangTujuan->id) {
            return back()->with('info', 'Peserta utama sudah berada pada bidang tersebut.');
        }

        $anggotaIkutKetua = $pendaftaran->anggotaKelompoks()
            ->where(function ($q) use ($pendaftaran) {
                $q->whereNull('bidang_id')
                    ->orWhere('bidang_id', $pendaftaran->bidang_id);
            })
            ->count();

        $kebutuhanSlot = 1 + $anggotaIkutKetua;
        $sisaDiTujuan = $bidangTujuan->sisaKuota($pendaftaran->id);

        if ($kebutuhanSlot > $sisaDiTujuan) {
            return back()->withErrors([
                'bidang_id' => "Sisa kuota bidang \"{$bidangTujuan->nama_bidang}\" tidak mencukupi (tersisa {$sisaDiTujuan} slot, butuh {$kebutuhanSlot} slot).",
            ]);
        }

        $bidangLamaId = $pendaftaran->bidang_id;
        $bidangLamaNama = $pendaftaran->bidang->nama_bidang ?? 'Bidang #' . $pendaftaran->bidang_id;

        $pendaftaran->update(['bidang_id' => $bidangTujuan->id]);

        $pendaftaran->anggotaKelompoks()
            ->where(function ($q) use ($bidangLamaId) {
                $q->whereNull('bidang_id')
                    ->orWhere('bidang_id', $bidangLamaId);
            })
            ->update(['bidang_id' => $bidangTujuan->id]);

        $namaPeserta = $pendaftaran->user->name ?? 'Peserta #' . $pendaftaran->user_id;

        AuditLog::create([
            'user_id' => $request->user()?->id,
            'peran' => $request->user()?->role,
            'aktivitas' => 'Pindah Bidang Peserta',
            'keterangan' => "Memindahkan pendaftaran {$namaPeserta} dari \"{$bidangLamaNama}\" ke \"{$bidangTujuan->nama_bidang}\"",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Pendaftaran {$namaPeserta} berhasil dipindahkan ke bidang \"{$bidangTujuan->nama_bidang}\".");
    }
}