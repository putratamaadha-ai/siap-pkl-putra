<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Bidang;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuperAdminBidangController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $bidangs = Bidang::withCount('pendaftarans')
            ->orderBy('nama_bidang')
            ->get()
            ->map(function (Bidang $bidang) {
                $bidang->slot_terpakai = $bidang->slotTerpakai();
                $bidang->sisa_kuota = $bidang->sisaKuota();

                return $bidang;
            });

        $pendaftarans = Pendaftaran::with(['user', 'bidang', 'anggotaKelompoks.bidang', 'berkasPendaftarans'])
            ->latest()
            ->get();

        $internalAccounts = User::whereIn('role', ['admin_instansi', 'super_admin'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        $auditLogs = AuditLog::with('user')
            ->latest()
            ->limit(20)
            ->get();

        $accountLogs = AuditLog::with('user')
            ->whereIn('aktivitas', ['Buat Akun Internal', 'Ubah Hak Akses Akun', 'Edit Akun Internal'])
            ->latest()
            ->limit(15)
            ->get();

        $rekapBidang = $bidangs->map(function (Bidang $bidang) use ($pendaftarans) {
            $itemBidang = $pendaftarans->where('bidang_id', $bidang->id);

            return [
                'nama_bidang' => $bidang->nama_bidang,
                'kuota' => $bidang->kuota,
                'sisa_kuota' => $bidang->sisa_kuota,
                'slot_terpakai' => $bidang->slot_terpakai,
                'is_aktif' => $bidang->is_aktif,
                'total' => $itemBidang->count(),
                'menunggu' => $itemBidang->where('status', 'menunggu')->count(),
                'diterima' => $itemBidang->where('status', 'diterima')->count(),
                'ditolak' => $itemBidang->where('status', 'ditolak')->count(),
            ];
        });

        $periodeRekap = $pendaftarans
            ->groupBy(function ($item) {
                $mulai = $item->tanggal_mulai?->format('d M Y') ?? '-';
                $selesai = $item->tanggal_selesai?->format('d M Y') ?? '-';

                return "{$mulai} - {$selesai}";
            })
            ->map(function ($items, $periode) {
                return [
                    'periode' => $periode,
                    'total' => $items->count(),
                    'diterima' => $items->where('status', 'diterima')->count(),
                    'menunggu' => $items->where('status', 'menunggu')->count(),
                    'ditolak' => $items->where('status', 'ditolak')->count(),
                ];
            })
            ->values();

        $stats = [
            'total_bidang' => $bidangs->count(),
            'bidang_aktif' => $bidangs->where('is_aktif', true)->count(),
            'total_pendaftar' => $pendaftarans->count(),
            'total_admin' => $internalAccounts->count(),
            'menunggu' => $pendaftarans->where('status', 'menunggu')->count(),
            'diterima' => $pendaftarans->where('status', 'diterima')->count(),
            'ditolak' => $pendaftarans->where('status', 'ditolak')->count(),
        ];

        return view('dashboards.super-admin', [
            'title' => 'Dashboard Super Admin',
            'user' => $user,
            'bidangs' => $bidangs,
            'pendaftarans' => $pendaftarans,
            'internalAccounts' => $internalAccounts,
            'auditLogs' => $auditLogs,
            'accountLogs' => $accountLogs,
            'rekapBidang' => $rekapBidang,
            'periodeRekap' => $periodeRekap,
            'stats' => $stats,
        ]);
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin_instansi', 'super_admin'])],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap akun internal wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username tersebut sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'role.required' => 'Peran akun wajib dipilih.',
            'role.in' => 'Peran akun tidak valid.',
        ]);

        $isActive = $request->boolean('is_active', true);

        $akunBaru = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => ! empty($validated['email']) ? $validated['email'] : "{$validated['username']}@internal.local",
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_active' => $isActive,
        ]);

        AuditLog::create([
            'user_id' => $request->user()?->id,
            'peran' => $request->user()?->role,
            'aktivitas' => 'Buat Akun Internal',
            'keterangan' => "Membuat akun internal \"{$akunBaru->name}\" (@{$akunBaru->username}) dengan peran {$akunBaru->role} (" . ($isActive ? 'aktif' : 'nonaktif') . ')',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('super-admin.dashboard')
            ->with('success', "Akun internal \"{$akunBaru->name}\" (@{$akunBaru->username}) berhasil dibuat.");
    }

    public function updateRole(Request $request, User $account): RedirectResponse
    {
        if (! in_array($account->role, ['admin_instansi', 'super_admin'], true)) {
            return redirect()->route('super-admin.dashboard')
                ->withErrors(['role' => 'Hanya akun internal yang dapat diubah di menu ini.']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($account->id)],
            'role' => ['required', Rule::in(['admin_instansi', 'super_admin'])],
            'is_active' => ['nullable', 'boolean'],
            'current_password' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama lengkap akun wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username tersebut sudah digunakan akun lain.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran tidak valid.',
            'current_password.required_with' => 'Masukkan password lama terlebih dahulu untuk mengganti password.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $passwordDiubah = ! empty($validated['password']);

        if ($passwordDiubah) {
            if (! Hash::check((string) ($validated['current_password'] ?? ''), (string) $account->password)) {
                return redirect()->route('super-admin.dashboard')
                    ->withErrors(['current_password' => 'Password lama tidak sesuai dengan akun yang diedit.']);
            }

            if (Hash::check((string) $validated['password'], (string) $account->password)) {
                return redirect()->route('super-admin.dashboard')
                    ->withErrors(['password' => 'Password baru tidak boleh sama dengan password lama.']);
            }
        }

        $isActive = $request->boolean('is_active');
        $isSelf = (int) $request->user()?->id === (int) $account->id;

        if ($isSelf) {
            if ($validated['role'] !== 'super_admin') {
                return redirect()->route('super-admin.dashboard')
                    ->withErrors(['role' => 'Anda tidak dapat menurunkan peran akun super_admin yang sedang digunakan sendiri.']);
            }
            if (! $isActive) {
                return redirect()->route('super-admin.dashboard')
                    ->withErrors(['is_active' => 'Anda tidak dapat menonaktifkan akun sendiri yang sedang aktif login.']);
            }
        }

        $namaLama = $account->name;
        $usernameLama = $account->username;
        $roleLama = $account->role;
        $statusLama = $account->is_active ? 'aktif' : 'nonaktif';

        $updateData = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'is_active' => $isActive,
        ];

        if ($passwordDiubah) {
            $updateData['password'] = $validated['password'];
        }

        $account->update($updateData);

        $statusBaru = $isActive ? 'aktif' : 'nonaktif';
        $ketPassword = $passwordDiubah ? ', password diperbarui' : '';

        AuditLog::create([
            'user_id' => $request->user()?->id,
            'peran' => $request->user()?->role,
            'aktivitas' => 'Edit Akun Internal',
            'keterangan' => "Mengedit akun \"{$namaLama}\" (@{$usernameLama}) -> \"{$account->name}\" (@{$account->username}): peran {$roleLama} -> {$validated['role']}, status {$statusLama} -> {$statusBaru}{$ketPassword}",
            'ip_address' => $request->ip(),
        ]);

        $pesan = $passwordDiubah
            ? "Data dan password akun \"{$account->name}\" (@{$account->username}) berhasil diperbarui."
            : "Data akun \"{$account->name}\" (@{$account->username}) berhasil diperbarui.";

        return redirect()->route('super-admin.dashboard')
            ->with('success', $pesan);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bidang' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'kuota' => ['required', 'integer', 'min:0'],
            'is_aktif' => ['nullable', 'boolean'],
        ], [
            'nama_bidang.required' => 'Nama bidang wajib diisi.',
            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.integer' => 'Kuota harus berupa angka.',
            'kuota.min' => 'Kuota minimal 0.',
        ]);

        Bidang::create([
            'nama_bidang' => $validated['nama_bidang'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kuota' => $validated['kuota'],
            'is_aktif' => $request->boolean('is_aktif'),
        ]);

        return redirect()->route('super-admin.dashboard')
            ->with('success', 'Bidang PKL baru berhasil ditambahkan.');
    }

    public function update(Request $request, Bidang $bidang): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bidang' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'kuota' => ['required', 'integer', 'min:0'],
            'is_aktif' => ['nullable', 'boolean'],
        ], [
            'nama_bidang.required' => 'Nama bidang wajib diisi.',
            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.integer' => 'Kuota harus berupa angka.',
            'kuota.min' => 'Kuota minimal 0.',
        ]);

        $bidang->update([
            'nama_bidang' => $validated['nama_bidang'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'kuota' => $validated['kuota'],
            'is_aktif' => $request->boolean('is_aktif'),
        ]);

        return redirect()->route('super-admin.dashboard')
            ->with('success', "Data bidang \"{$bidang->nama_bidang}\" berhasil diperbarui.");
    }

    public function destroy(Bidang $bidang): RedirectResponse
    {
        if ($bidang->pendaftarans()->exists()) {
            return redirect()->route('super-admin.dashboard')
                ->with('info', "Bidang \"{$bidang->nama_bidang}\" tidak bisa dihapus karena sudah memiliki data pendaftaran. Nonaktifkan saja statusnya jika tidak digunakan.");
        }

        $nama = $bidang->nama_bidang;
        $bidang->delete();

        return redirect()->route('super-admin.dashboard')
            ->with('success', "Bidang \"{$nama}\" berhasil dihapus.");
    }
}