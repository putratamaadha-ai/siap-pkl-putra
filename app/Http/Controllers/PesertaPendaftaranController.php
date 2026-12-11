<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesertaPendaftaranController extends Controller
{
    private function rules(
        Request $request,
        bool $isCreate = true,
        ?Pendaftaran $pendaftaran = null
    ): array {
        $mulaiRules = ['required', 'date'];
        $tanggalMulaiInput = $request->input('tanggal_mulai');

        if ($isCreate) {
            $mulaiRules[] = 'after_or_equal:today';
        } elseif ($pendaftaran && $tanggalMulaiInput !== $pendaftaran->tanggal_mulai?->toDateString()) {
            $mulaiRules[] = 'after_or_equal:today';
        }

        $selesaiRules = ['required', 'date', 'after_or_equal:tanggal_mulai'];

        if ($request->filled('tanggal_mulai')) {
            try {
                $maxSelesai = Carbon::parse($tanggalMulaiInput)
                    ->addMonths(6)
                    ->toDateString();
                $selesaiRules[] = 'before_or_equal:' . $maxSelesai;
            } catch (\Throwable) {
                // Biar rule 'date' yang menangani format tanggal tidak valid
            }
        }

        return [
            'asal_sekolah_kampus' => ['required', 'string', 'max:255'],
            'jurusan' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'min:8', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'bidang_id' => ['required', 'exists:bidangs,id'],
            'tanggal_mulai' => $mulaiRules,
            'tanggal_selesai' => $selesaiRules,
        ];
    }

    private function messages(): array
    {
        return [
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka, spasi, atau tanda +, -, ().',
            'no_hp.min' => 'Nomor HP minimal 8 karakter.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai PKL tidak boleh lebih awal dari hari ini.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'tanggal_selesai.before_or_equal' => 'Durasi PKL maksimal 6 bulan dari tanggal mulai.',
        ];
    }

    public function create(): View|RedirectResponse
    {
        $user = auth()->user();

        $activePendaftaran = Pendaftaran::where('user_id', $user->id)
            ->whereIn('status', ['menunggu', 'diterima'])
            ->latest()
            ->first();

        if ($activePendaftaran) {
            return redirect()
                ->route('peserta.dashboard')
                ->with('info', 'Kamu sudah memiliki pengajuan pendaftaran yang sedang diproses atau diterima.');
        }

        $bidangs = Bidang::where('is_aktif', true)
            ->orderBy('nama_bidang')
            ->get()
            ->map(function (Bidang $bidang) {
                $bidang->sisa_kuota = $bidang->sisaKuota();

                return $bidang;
            });

        return view('peserta.pendaftaran-create', [
            'title' => 'Form Pendaftaran PKL',
            'user' => $user,
            'bidangs' => $bidangs,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate($this->rules($request, true), $this->messages());

        $bidang = Bidang::where('id', $validated['bidang_id'])
            ->where('is_aktif', true)
            ->firstOrFail();

        if ($bidang->sisaKuota() < 1) {
            return back()
                ->withInput()
                ->withErrors(['bidang_id' => 'Kuota pada bidang ' . $bidang->nama_bidang . ' sudah penuh.']);
        }

        Pendaftaran::create([
            'user_id' => $user->id,
            'bidang_id' => $bidang->id,
            'asal_sekolah_kampus' => $validated['asal_sekolah_kampus'],
            'jurusan' => $validated['jurusan'],
            'no_hp' => $validated['no_hp'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Pendaftaran PKL berhasil dikirim dan sedang menunggu verifikasi.');
    }

    public function update(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $user = auth()->user();

        if ((int) $pendaftaran->user_id !== (int) $user->id) {
            abort(403);
        }

        if ($pendaftaran->status !== 'menunggu') {
            return redirect()
                ->route('peserta.dashboard')
                ->withErrors(['pendaftaran' => 'Data pendaftaran hanya dapat diubah saat status masih menunggu.']);
        }

        $validated = $request->validate($this->rules($request, false, $pendaftaran), $this->messages());

        $bidangBaru = Bidang::findOrFail($validated['bidang_id']);

        if (! $bidangBaru->is_aktif && (int) $bidangBaru->id !== (int) $pendaftaran->bidang_id) {
            return back()
                ->withInput()
                ->withErrors(['bidang_id' => 'Bidang tujuan yang dipilih sedang tidak aktif.']);
        }

        if ((int) $bidangBaru->id !== (int) $pendaftaran->bidang_id) {
            // Hitung ketua + anggota yang ikut bidang ketua
            $anggotaIkutKetua = $pendaftaran->anggotaKelompoks()
                ->where(function ($q) use ($pendaftaran) {
                    $q->whereNull('bidang_id')
                        ->orWhere('bidang_id', $pendaftaran->bidang_id);
                })
                ->count();

            $kebutuhanSlot = 1 + $anggotaIkutKetua;

            if ($bidangBaru->sisaKuota($pendaftaran->id) < $kebutuhanSlot) {
                return back()
                    ->withInput()
                    ->withErrors(['bidang_id' => "Sisa kuota bidang {$bidangBaru->nama_bidang} tidak mencukupi (butuh {$kebutuhanSlot} slot)."]);
            }
        }

        $bidangLamaId = $pendaftaran->bidang_id;

        $pendaftaran->update([
            'bidang_id' => $bidangBaru->id,
            'asal_sekolah_kampus' => $validated['asal_sekolah_kampus'],
            'jurusan' => $validated['jurusan'],
            'no_hp' => $validated['no_hp'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
        ]);

        // Anggota yang sebelumnya sama dengan bidang ketua ikut menyesuaikan
        $pendaftaran->anggotaKelompoks()
            ->where(function ($q) use ($bidangLamaId) {
                $q->whereNull('bidang_id')
                    ->orWhere('bidang_id', $bidangLamaId);
            })
            ->update(['bidang_id' => $bidangBaru->id]);

        return redirect()
            ->route('peserta.dashboard')
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }
}