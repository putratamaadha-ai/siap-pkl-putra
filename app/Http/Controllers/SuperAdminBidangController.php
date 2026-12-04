<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuperAdminBidangController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $bidangs = Bidang::withCount('pendaftarans')
            ->latest()
            ->get();

        $stats = [
            'total_bidang' => $bidangs->count(),
            'bidang_aktif' => $bidangs->where('is_aktif', true)->count(),
            'total_pendaftar' => Pendaftaran::count(),
            'total_admin' => User::whereIn('role', ['admin_instansi', 'super_admin'])->count(),
        ];

        return view('dashboards.super-admin', [
            'title' => 'Dashboard Super Admin',
            'user' => $user,
            'bidangs' => $bidangs,
            'stats' => $stats,
        ]);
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