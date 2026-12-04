<?php

namespace App\Http\Controllers;

use App\Models\BerkasPendaftaran;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PesertaBerkasController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $pendaftaran = Pendaftaran::where('user_id', $user->id)
            ->latest()
            ->first();

        if (! $pendaftaran) {
            return redirect()->route('peserta.pendaftaran.create')
                ->with('info', 'Silakan lengkapi pendaftaran PKL terlebih dahulu sebelum mengunggah berkas.');
        }

        $validated = $request->validate([
            'nama_berkas' => ['required', 'string', 'max:255'],
            'berkas' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'nama_berkas.required' => 'Nama berkas wajib diisi.',
            'berkas.required' => 'Pilih file berkas terlebih dahulu.',
            'berkas.mimes' => 'Format berkas harus PDF, JPG, JPEG, atau PNG.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $path = $request->file('berkas')->store("berkas-pendaftaran/{$pendaftaran->id}", 'public');

        BerkasPendaftaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'nama_berkas' => $validated['nama_berkas'],
            'file_path' => $path,
            'status_verifikasi' => 'belum_diperiksa',
        ]);

        return redirect()->route('peserta.dashboard')
            ->with('success', 'Berkas pendaftaran berhasil diunggah.');
    }
}