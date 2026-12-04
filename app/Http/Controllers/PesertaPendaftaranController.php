<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesertaPendaftaranController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $user = auth()->user();

        $existingPendaftaran = Pendaftaran::where('user_id', $user->id)
            ->latest()
            ->first();

        if ($existingPendaftaran) {
            return redirect()->route('peserta.dashboard')
                ->with('info', 'Kamu sudah memiliki data pendaftaran PKL aktif.');
        }

        $bidangs = Bidang::where('is_aktif', true)
            ->orderBy('nama_bidang')
            ->get();

        return view('peserta.pendaftaran-create', [
            'title' => 'Form Pendaftaran PKL',
            'user' => $user,
            'bidangs' => $bidangs,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $existingPendaftaran = Pendaftaran::where('user_id', $user->id)
            ->latest()
            ->first();

        if ($existingPendaftaran) {
            return redirect()->route('peserta.dashboard')
                ->with('info', 'Data pendaftaran PKL kamu sudah tersimpan.');
        }

        $validated = $request->validate([
            'bidang_id' => ['required', 'integer', 'exists:bidangs,id'],
            'asal_sekolah_kampus' => ['required', 'string', 'max:255'],
            'jurusan' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'bidang_id.required' => 'Pilih bidang tujuan terlebih dahulu.',
            'bidang_id.exists' => 'Bidang yang dipilih tidak valid.',
            'asal_sekolah_kampus.required' => 'Asal sekolah atau kampus wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        Pendaftaran::create([
            'user_id' => $user->id,
            'bidang_id' => $validated['bidang_id'],
            'asal_sekolah_kampus' => $validated['asal_sekolah_kampus'],
            'jurusan' => $validated['jurusan'],
            'no_hp' => $validated['no_hp'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'status' => 'menunggu',
        ]);

        return redirect()->route('peserta.dashboard')
            ->with('success', 'Pendaftaran PKL berhasil dikirim dan sedang menunggu verifikasi.');
    }
}