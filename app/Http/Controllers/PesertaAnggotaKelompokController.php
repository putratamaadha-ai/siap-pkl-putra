<?php

namespace App\Http\Controllers;

use App\Models\AnggotaKelompok;
use App\Models\Bidang;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PesertaAnggotaKelompokController extends Controller
{
    private const MAX_ANGGOTA = 5;

    private function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nis_nim' => ['nullable', 'string', 'max:50'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'bidang_id' => ['nullable', 'exists:bidangs,id'],
        ];
    }

    private function messages(): array
    {
        return [
            'no_hp.regex' => 'Nomor HP anggota hanya boleh berisi angka, spasi, atau tanda +, -, ().',
            'no_hp.min' => 'Nomor HP anggota minimal 8 karakter.',
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $pendaftaran = Pendaftaran::where('user_id', $user->id)
            ->withCount('anggotaKelompoks')
            ->latest()
            ->first();

        if (! $pendaftaran || $pendaftaran->status !== 'menunggu') {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['anggota' => 'Anggota kelompok hanya dapat ditambah saat status pendaftaran menunggu.']);
        }

        if ($pendaftaran->anggota_kelompoks_count >= self::MAX_ANGGOTA) {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['anggota' => 'Jumlah anggota kelompok maksimal ' . self::MAX_ANGGOTA . ' orang.']);
        }

        $validated = $request->validate($this->rules(), $this->messages());

        $bidangTujuanId = ! empty($validated['bidang_id']) ? (int) $validated['bidang_id'] : (int) $pendaftaran->bidang_id;
        $bidangTujuan = Bidang::findOrFail($bidangTujuanId);

        if (! $bidangTujuan->is_aktif) {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['anggota' => "Bidang \"{$bidangTujuan->nama_bidang}\" sedang tidak aktif."]);
        }

        if ($bidangTujuan->sisaKuota() < 1) {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['anggota' => "Sisa kuota bidang \"{$bidangTujuan->nama_bidang}\" sudah penuh."]);
        }

        AnggotaKelompok::create([
            'pendaftaran_id' => $pendaftaran->id,
            'bidang_id' => $bidangTujuan->id,
            'nama_lengkap' => $validated['nama_lengkap'],
            'nis_nim' => $validated['nis_nim'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Anggota kelompok berhasil ditambahkan.');
    }

    public function update(Request $request, AnggotaKelompok $anggotaKelompok): RedirectResponse
    {
        $user = auth()->user();
        $anggotaKelompok->loadMissing('pendaftaran');

        if (! $anggotaKelompok->pendaftaran || (int) $anggotaKelompok->pendaftaran->user_id !== (int) $user->id) {
            abort(403);
        }

        if ($anggotaKelompok->pendaftaran->status !== 'menunggu') {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['anggota' => 'Data anggota kelompok sudah terkunci dan tidak dapat diubah.']);
        }

        $validated = $request->validate($this->rules(), $this->messages());

        $bidangLamaId = (int) ($anggotaKelompok->bidang_id ?: $anggotaKelompok->pendaftaran->bidang_id);
        $bidangBaruId = ! empty($validated['bidang_id']) ? (int) $validated['bidang_id'] : $bidangLamaId;
        $bidangBaru = Bidang::findOrFail($bidangBaruId);

        if ($bidangBaruId !== $bidangLamaId) {
            if (! $bidangBaru->is_aktif) {
                return redirect()
                    ->route('peserta.dashboard')
                    ->withErrors(['anggota' => "Bidang \"{$bidangBaru->nama_bidang}\" sedang tidak aktif."]);
            }

            if ($bidangBaru->sisaKuota(null, $anggotaKelompok->id) < 1) {
                return redirect()
                    ->route('peserta.dashboard')
                    ->withErrors(['anggota' => "Sisa kuota bidang \"{$bidangBaru->nama_bidang}\" sudah penuh."]);
            }
        }

        $anggotaKelompok->update([
            'bidang_id' => $bidangBaruId,
            'nama_lengkap' => $validated['nama_lengkap'],
            'nis_nim' => $validated['nis_nim'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Data anggota kelompok berhasil diperbarui.');
    }

    public function destroy(AnggotaKelompok $anggotaKelompok): RedirectResponse
    {
        $user = auth()->user();
        $anggotaKelompok->loadMissing('pendaftaran');

        if (! $anggotaKelompok->pendaftaran || (int) $anggotaKelompok->pendaftaran->user_id !== (int) $user->id) {
            abort(403);
        }

        if ($anggotaKelompok->pendaftaran->status !== 'menunggu') {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['anggota' => 'Anggota kelompok hanya dapat dihapus saat status pendaftaran menunggu.']);
        }

        $anggotaKelompok->delete();

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Anggota kelompok berhasil dihapus.');
    }
}