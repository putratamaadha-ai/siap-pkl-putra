<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelompok;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PesertaAnggotaKelompokController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $pendaftaran = Pendaftaran::where('user_id', $user->id)
            ->latest()
            ->first();

        if (! $pendaftaran) {
            return redirect()->route('peserta.pendaftaran.create')
                ->with('info', 'Silakan lengkapi pendaftaran PKL terlebih dahulu sebelum menambah anggota kelompok.');
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nis_nim' => ['nullable', 'string', 'max:50'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap anggota kelompok wajib diisi.',
            'nis_nim.max' => 'NIS/NIM maksimal 50 karakter.',
            'jurusan.max' => 'Jurusan maksimal 255 karakter.',
            'no_hp.max' => 'Nomor HP maksimal 30 karakter.',
        ]);

        AnggotaKelompok::create([
            'pendaftaran_id' => $pendaftaran->id,
            'nama_lengkap' => $validated['nama_lengkap'],
            'nis_nim' => $validated['nis_nim'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        return redirect()->route('peserta.dashboard')
            ->with('success', 'Anggota kelompok berhasil ditambahkan.');
    }

    public function destroy(AnggotaKelompok $anggotaKelompok): RedirectResponse
    {
        $user = auth()->user();

        $pendaftaran = Pendaftaran::where('user_id', $user->id)
            ->latest()
            ->first();

        if (! $pendaftaran || $anggotaKelompok->pendaftaran_id !== $pendaftaran->id) {
            abort(403);
        }

        $anggotaKelompok->delete();

        return redirect()->route('peserta.dashboard')
            ->with('success', 'Anggota kelompok berhasil dihapus.');
    }
}