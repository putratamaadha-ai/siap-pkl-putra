<?php

namespace App\Http\Controllers;

use App\Models\BerkasPendaftaran;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PesertaBerkasController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $pendaftaran = Pendaftaran::where('user_id', $user->id)
            ->latest()
            ->first();

        if (! $pendaftaran || $pendaftaran->status !== 'menunggu') {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['berkas' => 'Berkas hanya dapat diunggah saat status pendaftaran menunggu.']);
        }

        $validated = $request->validate([
            'nama_berkas' => ['required', 'string', 'max:255'],
            'berkas' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'berkas.mimes' => 'Format berkas harus PDF, JPG, JPEG, atau PNG.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $path = $request->file('berkas')->store('berkas-pendaftaran', 'public');

        BerkasPendaftaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'nama_berkas' => $validated['nama_berkas'],
            'file_path' => $path,
            'status_verifikasi' => 'belum_diperiksa',
        ]);

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Berkas pendaftaran berhasil diunggah.');
    }

    public function update(Request $request, BerkasPendaftaran $berkas): RedirectResponse
    {
        $user = auth()->user();
        $berkas->loadMissing('pendaftaran');

        if (! $berkas->pendaftaran || (int) $berkas->pendaftaran->user_id !== (int) $user->id) {
            abort(403);
        }

        if ($berkas->pendaftaran->status !== 'menunggu' || $berkas->status_verifikasi === 'valid') {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['berkas' => 'Berkas yang sudah terverifikasi valid atau pendaftaran sudah dikunci tidak dapat diubah.']);
        }

        $validated = $request->validate([
            'nama_berkas' => ['required', 'string', 'max:255'],
            'berkas' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'berkas.mimes' => 'Format berkas harus PDF, JPG, JPEG, atau PNG.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $dataUpdate = [
            'nama_berkas' => $validated['nama_berkas'],
            'status_verifikasi' => 'belum_diperiksa',
            'catatan_berkas' => null,
        ];

        if ($request->hasFile('berkas')) {
            if ($berkas->file_path && Storage::disk('public')->exists($berkas->file_path)) {
                Storage::disk('public')->delete($berkas->file_path);
            }
            $dataUpdate['file_path'] = $request->file('berkas')->store('berkas-pendaftaran', 'public');
        }

        $berkas->update($dataUpdate);

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Berkas pendaftaran berhasil diperbarui.');
    }

    public function destroy(BerkasPendaftaran $berkas): RedirectResponse
    {
        $user = auth()->user();
        $berkas->loadMissing('pendaftaran');

        if (! $berkas->pendaftaran || (int) $berkas->pendaftaran->user_id !== (int) $user->id) {
            abort(403);
        }

        if ($berkas->pendaftaran->status !== 'menunggu' || $berkas->status_verifikasi === 'valid') {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['berkas' => 'Berkas yang sudah terverifikasi valid atau pendaftaran sudah dikunci tidak dapat dihapus.']);
        }

        if ($berkas->file_path && Storage::disk('public')->exists($berkas->file_path)) {
            Storage::disk('public')->delete($berkas->file_path);
        }

        $berkas->delete();

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Berkas pendaftaran berhasil dihapus.');
    }
}