<?php

use App\Http\Controllers\AdminPendaftaranController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\InternalAuthController;
use App\Http\Controllers\PesertaAnggotaKelompokController;
use App\Http\Controllers\PesertaBerkasController;
use App\Http\Controllers\PesertaPendaftaranController;
use App\Http\Controllers\SuperAdminBidangController;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login-internal', [InternalAuthController::class, 'showLoginForm'])->name('login.internal');
Route::post('/login-internal', [InternalAuthController::class, 'login'])->name('login.internal.submit');
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::post('/logout', [InternalAuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/peserta/dashboard', function () {
        $user = auth()->user();$pendaftaran = Pendaftaran::with(['bidang', 'anggotaKelompoks', 'berkasPendaftarans'])
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        return view('dashboards.peserta', [
            'title' => 'Dashboard Peserta',
            'user' => $user,
            'pendaftaran' => $pendaftaran,
        ]);
    })->name('peserta.dashboard');

    Route::get('/peserta/pendaftaran/create', [PesertaPendaftaranController::class, 'create'])
        ->name('peserta.pendaftaran.create');
    Route::post('/peserta/pendaftaran', [PesertaPendaftaranController::class, 'store'])
        ->name('peserta.pendaftaran.store');
    Route::patch('/peserta/pendaftaran/{pendaftaran}', [PesertaPendaftaranController::class, 'update'])
        ->name('peserta.pendaftaran.update');

    Route::post('/peserta/berkas', [PesertaBerkasController::class, 'store'])
        ->name('peserta.berkas.store');
    Route::patch('/peserta/berkas/{berkas}', [PesertaBerkasController::class, 'update'])
        ->name('peserta.berkas.update');
    Route::delete('/peserta/berkas/{berkas}', [PesertaBerkasController::class, 'destroy'])
        ->name('peserta.berkas.destroy');

    Route::post('/peserta/anggota-kelompok', [PesertaAnggotaKelompokController::class, 'store'])
        ->name('peserta.anggota.store');
    Route::patch('/peserta/anggota-kelompok/{anggotaKelompok}', [PesertaAnggotaKelompokController::class, 'update'])
        ->name('peserta.anggota.update');
    Route::delete('/peserta/anggota-kelompok/{anggotaKelompok}', [PesertaAnggotaKelompokController::class, 'destroy'])
        ->name('peserta.anggota.destroy');
});

Route::middleware(['auth', 'role:admin_instansi'])->group(function () {
    Route::get('/admin/dashboard', [AdminPendaftaranController::class, 'index'])
        ->name('admin.dashboard');
});

Route::middleware(['auth', 'role:admin_instansi,super_admin'])->group(function () {
    Route::patch('/admin/pendaftaran/{pendaftaran}/status', [AdminPendaftaranController::class, 'updateStatus'])
        ->name('admin.pendaftaran.status');
    Route::patch('/admin/pendaftaran/{pendaftaran}/bidang', [AdminPendaftaranController::class, 'moveBidang'])
        ->name('admin.pendaftaran.bidang');
    Route::patch('/admin/berkas/{berkas}/verifikasi', [AdminPendaftaranController::class, 'verifyBerkas'])
        ->name('admin.berkas.verifikasi');
});

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/super-admin/dashboard', [SuperAdminBidangController::class, 'index'])
        ->name('super-admin.dashboard');
    Route::post('/super-admin/akun-internal', [SuperAdminBidangController::class, 'storeAdmin'])
        ->name('super-admin.akun.store');
    Route::patch('/super-admin/akun-internal/{account}/role', [SuperAdminBidangController::class, 'updateRole'])
        ->name('super-admin.akun.role');
    Route::post('/super-admin/bidang', [SuperAdminBidangController::class, 'store'])
        ->name('super-admin.bidang.store');
    Route::patch('/super-admin/bidang/{bidang}', [SuperAdminBidangController::class, 'update'])
        ->name('super-admin.bidang.update');
    Route::delete('/super-admin/bidang/{bidang}', [SuperAdminBidangController::class, 'destroy'])
        ->name('super-admin.bidang.destroy');
});