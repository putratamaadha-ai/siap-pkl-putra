<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\InternalAuthController;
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
        return view('dashboards.peserta');
    })->name('peserta.dashboard');
});

Route::middleware(['auth', 'role:admin_instansi'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('dashboards.admin');
    })->name('admin.dashboard');
});

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/super-admin/dashboard', function () {
        return view('dashboards.super-admin');
    })->name('super-admin.dashboard');
});