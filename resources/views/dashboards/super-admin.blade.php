<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Super Admin' }} — SIAP PKL</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body style="font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;" class="min-h-screen bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    <nav class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 sm:h-16 sm:px-6">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('super-admin.dashboard') }}" class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-semibold text-white shadow-sm sm:h-9 sm:w-9 sm:rounded-xl">
                        PKL
                    </span>
                    <div class="leading-tight">
                        <span class="block text-sm font-semibold tracking-tight text-slate-900">SIAP PKL</span>
                        <span class="hidden text-[11px] text-slate-500 sm:block">Disperkim Kota Samarinda</span>
                    </div>
                </a>
                <span class="rounded-full border border-violet-200 bg-violet-50 px-2.5 py-0.5 text-[11px] font-semibold text-violet-700">
                    {{ $user->role }}
                </span>
            </div>

            <div class="flex items-center gap-2.5">
                <span class="hidden text-xs font-medium text-slate-600 md:inline">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    @if (session('success') || session('info'))
        <div class="pointer-events-none fixed inset-x-0 top-5 z-50 flex flex-col items-center gap-2 px-4">
            @if (session('success'))
                <div data-flash-toast class="pointer-events-auto flex w-full max-w-lg items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50/95 px-4 py-3 text-xs font-medium text-emerald-800 shadow-lg backdrop-blur-xs transition-all duration-300 sm:text-sm">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="dismissFlash(this.parentElement)" aria-label="Tutup notifikasi" class="shrink-0 rounded-lg px-1.5 py-0.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100">
                        &times;
                    </button>
                </div>
            @endif

            @if (session('info'))
                <div data-flash-toast class="pointer-events-auto flex w-full max-w-lg items-center justify-between gap-3 rounded-xl border border-blue-200 bg-blue-50/95 px-4 py-3 text-xs font-medium text-blue-800 shadow-lg backdrop-blur-xs transition-all duration-300 sm:text-sm">
                    <span>{{ session('info') }}</span>
                    <button type="button" onclick="dismissFlash(this.parentElement)" aria-label="Tutup notifikasi" class="shrink-0 rounded-lg px-1.5 py-0.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                        &times;
                    </button>
                </div>
            @endif
        </div>
    @endif

    @if ($errors->any())
        <div id="validation-error-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs" role="alertdialog" aria-modal="true" onclick="if (event.target === this) this.classList.add('hidden')">
            <div class="w-full max-w-md space-y-4 rounded-2xl border border-rose-200 bg-white p-5 shadow-2xl">
                <div class="flex items-start justify-between gap-2">
                    <h2 class="text-base font-semibold text-rose-700">Periksa Kembali</h2>
                    <button type="button" onclick="document.getElementById('validation-error-modal').classList.add('hidden')" aria-label="Tutup modal" class="rounded-lg px-1.5 py-0.5 text-sm font-semibold text-slate-500 hover:bg-slate-100">
                        &times;
                    </button>
                </div>
                <ul class="list-inside list-disc space-y-1 text-xs text-rose-800 sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <div class="flex justify-end pt-1">
                    <button type="button" onclick="document.getElementById('validation-error-modal').classList.add('hidden')" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-rose-700">
                        Mengerti
                    </button>
                </div>
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-6xl space-y-4 px-4 py-5 sm:space-y-6 sm:px-6 sm:py-8">
        <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div>
                <h1 class="text-lg font-semibold tracking-tight text-slate-900 sm:text-2xl">{{ $title ?? 'Dashboard Super Admin' }}</h1>
                <p class="mt-0.5 text-xs text-slate-600 sm:text-sm">
                    Halo, <span class="font-semibold text-slate-900">{{ $user->name }}</span>. Kelola akun internal, bidang &amp; kuota, laporan, pendaftaran, dan audit log.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4 sm:gap-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Total Bidang</p>
                    <p class="mt-1 text-xl font-semibold text-slate-900">{{ $stats['total_bidang'] }}</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-700">Bidang Aktif</p>
                    <p class="mt-1 text-xl font-semibold text-emerald-700">{{ $stats['bidang_aktif'] }}</p>
                </div>
                <div class="rounded-xl border border-blue-200 bg-blue-50/60 p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-700">Total Pendaftar</p>
                    <p class="mt-1 text-xl font-semibold text-blue-700">{{ $stats['total_pendaftar'] }}</p>
                </div>
                <div class="rounded-xl border border-violet-200 bg-violet-50/60 p-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-violet-700">Akun Pengelola</p>
                    <p class="mt-1 text-xl font-semibold text-violet-700">{{ $stats['total_admin'] }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-1.5 rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm sm:grid-cols-5">
            <button
                type="button"
                id="sa-tab-btn-akun"
                onclick="switchSaTab('akun')"
                class="flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-2.5 py-2 text-xs font-semibold text-white transition"
            >
                <span>Akun</span>
                <span class="rounded-full bg-white/20 px-1.5 py-0.5 text-[10px]">{{ $internalAccounts->count() }}</span>
            </button>
            <button
                type="button"
                id="sa-tab-btn-bidang"
                onclick="switchSaTab('bidang')"
                class="flex items-center justify-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
            >
                <span>Bidang</span>
                <span class="rounded-full bg-slate-200 px-1.5 py-0.5 text-[10px] text-slate-700">{{ $bidangs->count() }}</span>
            </button>
            <button
                type="button"
                id="sa-tab-btn-laporan"
                onclick="switchSaTab('laporan')"
                class="flex items-center justify-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
            >
                <span>Laporan</span>
            </button>
            <button
                type="button"
                id="sa-tab-btn-pendaftar"
                onclick="switchSaTab('pendaftar')"
                class="flex items-center justify-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
            >
                <span>Pendaftar</span>
                <span class="rounded-full bg-slate-200 px-1.5 py-0.5 text-[10px] text-slate-700">{{ $pendaftarans->count() }}</span>
            </button>
            <button
                type="button"
                id="sa-tab-btn-aktivitas"
                onclick="switchSaTab('aktivitas')"
                class="col-span-2 flex items-center justify-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 sm:col-span-1"
            >
                <span>Audit Log</span>
                <span class="rounded-full bg-slate-200 px-1.5 py-0.5 text-[10px] text-slate-700">{{ $auditLogs->count() }}</span>
            </button>
        </div>

        <section id="sa-panel-akun" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Kelola Akun Internal &amp; Hak Akses</h2>
                <p class="mt-0.5 text-xs text-slate-500">Buat akun Admin Instansi / Super Admin baru atau klik <span class="font-medium text-slate-700">Edit</span> pada akun untuk mengubah data, peran, status aktif, maupun password.</p>
            </div>

            <form method="POST" action="{{ route('super-admin.akun.store') }}" class="grid grid-cols-1 items-end gap-2.5 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 sm:grid-cols-2 lg:grid-cols-6">
                @csrf

                <div>
                    <label for="akun_name" class="mb-1 block text-[11px] font-medium text-slate-700">Nama Lengkap</label>
                    <input type="text" id="akun_name" name="name" value="{{ old('name') }}" required placeholder="Nama petugas" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                </div>

                <div>
                    <label for="akun_username" class="mb-1 block text-[11px] font-medium text-slate-700">Username</label>
                    <input type="text" id="akun_username" name="username" value="{{ old('username') }}" required placeholder="admin_bidang1" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                </div>

                <div>
                    <label for="akun_password" class="mb-1 block text-[11px] font-medium text-slate-700">Password</label>
                    <div class="relative flex items-center">
                        <input type="password" id="akun_password" name="password" required placeholder="Minimal 6 karakter" class="w-full rounded-xl border border-slate-300 bg-white py-2 pr-14 pl-3 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                        <button type="button" onclick="togglePasswordVisibility('akun_password', this)" class="absolute right-2 rounded-md px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                            Lihat
                        </button>
                    </div>
                </div>

                <div>
                    <label for="akun_role" class="mb-1 block text-[11px] font-medium text-slate-700">Peran / Hak Akses</label>
                    <select id="akun_role" name="role" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                        <option value="admin_instansi" @selected(old('role') === 'admin_instansi')>admin_instansi</option>
                        <option value="super_admin" @selected(old('role') === 'super_admin')>super_admin</option>
                    </select>
                </div>

                <div class="flex h-9 items-center">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-600/20">
                        <span>Akun Aktif</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        Buat Akun
                    </button>
                </div>
            </form>

            <div class="space-y-2.5">
                <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Daftar Akun Internal ({{ $internalAccounts->count() }})</h3>
                <div class="space-y-2.5">
                    @foreach ($internalAccounts as $account)
                        @php
                            $isSelf = (int) $user->id === (int) $account->id;
                            $editFormId = 'edit-akun-form-' . $account->id;
                            $editBtnId = 'edit-akun-btn-' . $account->id;
                            $oldPassId = 'edit-old-pass-' . $account->id;
                            $newPassId = 'edit-new-pass-' . $account->id;
                        @endphp
                        <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                            <div class="flex flex-wrap items-center justify-between gap-2.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-slate-900 sm:text-sm">{{ $account->name }}</span>
                                    <span class="text-xs text-slate-500">@<span>{{ $account->username }}</span></span>
                                    <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-700">
                                        {{ $account->role }}
                                    </span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $account->is_active ? 'border border-emerald-200 bg-emerald-50 text-emerald-700' : 'border border-rose-200 bg-rose-50 text-rose-700' }}">
                                        {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                    @if ($isSelf)
                                        <span class="rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 text-[10px] font-medium text-blue-700">Akun Anda</span>
                                    @endif
                                </div>

                                <button
                                    type="button"
                                    id="{{ $editBtnId }}"
                                    onclick="toggleEditAccount(@js($editFormId), this)"
                                    class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                >
                                    Edit
                                </button>
                            </div>

                            <form id="{{ $editFormId }}" method="POST" action="{{ route('super-admin.akun.role', $account) }}" class="mt-3 hidden space-y-3 border-t border-slate-100 pt-3">
                                @csrf
                                @method('PATCH')

                                <div class="grid grid-cols-1 items-end gap-2.5 sm:grid-cols-2 lg:grid-cols-6">
                                    <div>
                                        <label class="mb-1 block text-[10px] font-medium text-slate-600">Nama</label>
                                        <input type="text" name="name" value="{{ $account->name }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-[10px] font-medium text-slate-600">Username</label>
                                        <input type="text" name="username" value="{{ $account->username }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-[10px] font-medium text-slate-600">Password Lama (Wajib jika ganti)</label>
                                        <div class="relative flex items-center">
                                            <input
                                                type="password"
                                                id="{{ $oldPassId }}"
                                                name="current_password"
                                                autocomplete="current-password"
                                                placeholder="Password saat ini"
                                                class="w-full rounded-xl border border-slate-300 bg-white py-1.5 pr-12 pl-2.5 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                                            >
                                            <button type="button" onclick="togglePasswordVisibility(@js($oldPassId), this)" class="absolute right-1.5 rounded-md px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                                                Lihat
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-[10px] font-medium text-slate-600">Password Baru (Opsional)</label>
                                        <div class="relative flex items-center">
                                            <input
                                                type="password"
                                                id="{{ $newPassId }}"
                                                name="password"
                                                autocomplete="new-password"
                                                placeholder="Kosongkan jika tetap"
                                                class="w-full rounded-xl border border-slate-300 bg-white py-1.5 pr-12 pl-2.5 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                                            >
                                            <button type="button" onclick="togglePasswordVisibility(@js($newPassId), this)" class="absolute right-1.5 rounded-md px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                                                Lihat
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-[10px] font-medium text-slate-600">Peran</label>
                                        <select name="role" @disabled($isSelf) class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 disabled:bg-slate-100 disabled:text-slate-500 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                                            <option value="admin_instansi" @selected($account->role === 'admin_instansi')>admin_instansi</option>
                                            <option value="super_admin" @selected($account->role === 'super_admin')>super_admin</option>
                                        </select>
                                        @if ($isSelf)
                                            <input type="hidden" name="role" value="{{ $account->role }}">
                                        @endif
                                    </div>

                                    <div class="flex h-8 items-center">
                                        <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-medium text-slate-700">
                                            <input type="checkbox" name="is_active" value="1" @checked($account->is_active) @disabled($isSelf) class="rounded border-slate-300 text-blue-600 disabled:opacity-60 focus:ring-blue-600/20">
                                            <span>Aktif</span>
                                        </label>
                                        @if ($isSelf)
                                            <input type="hidden" name="is_active" value="1">
                                        @endif
                                    </div>
                                </div>

                                <div class="flex justify-end gap-2">
                                    <button
                                        type="button"
                                        onclick="toggleEditAccount(@js($editFormId), document.getElementById(@js($editBtnId)))"
                                        class="rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="button"
                                        onclick="openConfirmModal(@js($editFormId), @js('Yakin ingin menyimpan perubahan pada akun ' . $account->name . ' (@' . $account->username . ')?'))"
                                        class="rounded-xl bg-slate-900 px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800"
                                    >
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-2 border-t border-slate-100 pt-3">
                <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Riwayat Akun Admin</h3>
                @if ($accountLogs->isNotEmpty())
                    <div class="divide-y divide-slate-200/80">
                        @foreach ($accountLogs as $alog)
                            <div class="flex flex-col justify-between gap-1 py-2 text-xs sm:flex-row sm:items-center">
                                <div>
                                    <span class="font-semibold text-slate-900">{{ $alog->aktivitas }}</span>
                                    <span class="text-slate-600"> &mdash; {{ $alog->keterangan }}</span>
                                </div>
                                <span class="shrink-0 text-[11px] text-slate-400">{{ $alog->created_at?->format('d M Y H:i') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-500">Belum ada riwayat pembuatan atau perubahan akun admin.</p>
                @endif
            </div>
        </section>

        <section id="sa-panel-bidang" class="hidden space-y-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Kelola Bidang &amp; Kuota PKL</h2>
                <p class="mt-0.5 text-xs text-slate-500">Tambah, ubah kuota/status aktif, atau hapus bidang yang belum memiliki pendaftaran.</p>
            </div>

            <form method="POST" action="{{ route('super-admin.bidang.store') }}" class="grid grid-cols-1 items-end gap-2.5 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 sm:grid-cols-2 lg:grid-cols-5">
                @csrf

                <div>
                    <label for="nama_bidang" class="mb-1 block text-[11px] font-medium text-slate-700">Nama Bidang</label>
                    <input type="text" id="nama_bidang" name="nama_bidang" value="{{ old('nama_bidang') }}" required placeholder="Contoh: Tata Ruang & Bangunan" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                </div>

                <div>
                    <label for="deskripsi" class="mb-1 block text-[11px] font-medium text-slate-700">Deskripsi</label>
                    <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Deskripsi singkat (opsional)" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                </div>

                <div>
                    <label for="kuota" class="mb-1 block text-[11px] font-medium text-slate-700">Kuota</label>
                    <input type="number" id="kuota" name="kuota" min="0" value="{{ old('kuota', 5) }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                </div>

                <div class="flex h-9 items-center">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="checkbox" name="is_aktif" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-600/20">
                        <span>Bidang Aktif</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        Tambah Bidang
                    </button>
                </div>
            </form>

            <div class="space-y-3">
                @forelse ($bidangs as $bidang)
                    <div class="space-y-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-xs font-semibold text-slate-900 sm:text-sm">{{ $bidang->nama_bidang }}</p>
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $bidang->is_aktif ? 'border border-emerald-200 bg-emerald-50 text-emerald-700' : 'border border-rose-200 bg-rose-50 text-rose-700' }}">
                                    {{ $bidang->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <span class="text-[11px] text-slate-500">
                                    (Sisa: {{ $bidang->sisa_kuota ?? $bidang->kuota }}/{{ $bidang->kuota }} &bull; {{ $bidang->pendaftarans_count }} pengajuan)
                                </span>
                            </div>

                            <form id="delete-bidang-form-{{ $bidang->id }}" method="POST" action="{{ route('super-admin.bidang.destroy', $bidang) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="button"
                                    onclick="openConfirmModal('delete-bidang-form-{{ $bidang->id }}', @js('Yakin hapus bidang ' . $bidang->nama_bidang . '? Tindakan ini tidak dapat dibatalkan.'), 'danger')"
                                    class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>

                        <form method="POST" action="{{ route('super-admin.bidang.update', $bidang) }}" class="grid grid-cols-1 items-end gap-2.5 sm:grid-cols-2 lg:grid-cols-5">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label class="mb-1 block text-[11px] font-medium text-slate-700">Nama Bidang</label>
                                <input type="text" name="nama_bidang" value="{{ $bidang->nama_bidang }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                            </div>

                            <div>
                                <label class="mb-1 block text-[11px] font-medium text-slate-700">Deskripsi</label>
                                <input type="text" name="deskripsi" value="{{ $bidang->deskripsi }}" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                            </div>

                            <div>
                                <label class="mb-1 block text-[11px] font-medium text-slate-700">Kuota</label>
                                <input type="number" name="kuota" min="0" value="{{ $bidang->kuota }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                            </div>

                            <div class="flex h-8 items-center">
                                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-700">
                                    <input type="checkbox" name="is_aktif" value="1" @checked($bidang->is_aktif) class="rounded border-slate-300 text-blue-600 focus:ring-blue-600/20">
                                    <span>Bidang Aktif</span>
                                </label>
                            </div>

                            <div>
                                <button type="submit" class="w-full rounded-xl bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada data bidang PKL.</p>
                @endforelse
            </div>
        </section>

        <section id="sa-panel-laporan" class="hidden space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Laporan Rekapitulasi Pendaftaran</h2>
                <p class="mt-0.5 text-xs text-slate-500">Ringkasan pengajuan, status penerimaan, peserta per bidang, dan periode pengajuan.</p>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs sm:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5">
                    <p class="font-medium text-slate-500">Total Pengajuan</p>
                    <p class="mt-1 text-lg font-semibold text-slate-900">{{ $stats['total_pendaftar'] }}</p>
                </div>
                <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                    <p class="font-medium text-amber-700">Menunggu</p>
                    <p class="mt-1 text-lg font-semibold text-amber-800">{{ $stats['menunggu'] }}</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-3.5">
                    <p class="font-medium text-emerald-700">Diterima</p>
                    <p class="mt-1 text-lg font-semibold text-emerald-800">{{ $stats['diterima'] }}</p>
                </div>
                <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-3.5">
                    <p class="font-medium text-rose-700">Ditolak</p>
                    <p class="mt-1 text-lg font-semibold text-rose-800">{{ $stats['ditolak'] }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div class="space-y-2 rounded-xl border border-slate-200 bg-slate-50/50 p-3.5">
                    <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-600">Rekap per Bidang</h3>
                    @forelse ($rekapBidang as $rb)
                        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white p-3 text-xs">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $rb['nama_bidang'] }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">
                                    Diterima: {{ $rb['diterima'] }} &bull; Menunggu: {{ $rb['menunggu'] }} &bull; Ditolak: {{ $rb['ditolak'] }} &bull; Sisa Kuota: {{ $rb['sisa_kuota'] ?? $rb['kuota'] }}/{{ $rb['kuota'] }}
                                </p>
                            </div>
                            <span class="shrink-0 rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 font-semibold text-blue-700">
                                {{ $rb['total'] }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada data bidang.</p>
                    @endforelse
                </div>

                <div class="space-y-2 rounded-xl border border-slate-200 bg-slate-50/50 p-3.5">
                    <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-600">Rekap per Periode</h3>
                    @forelse ($periodeRekap as $pr)
                        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white p-3 text-xs">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $pr['periode'] }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">
                                    Diterima: {{ $pr['diterima'] }} &bull; Menunggu: {{ $pr['menunggu'] }} &bull; Ditolak: {{ $pr['ditolak'] }}
                                </p>
                            </div>
                            <span class="shrink-0 rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 font-semibold text-indigo-700">
                                {{ $pr['total'] }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada periode pendaftaran.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="sa-panel-pendaftar" class="hidden space-y-3">
            @forelse ($pendaftarans as $item)
                @php
                    $statusBadge = match ($item->status) {
                        'diterima' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                        'ditolak' => 'bg-rose-50 text-rose-700 border border-rose-200',
                        default => 'bg-amber-50 text-amber-700 border border-amber-200',
                    };
                    $detailId = 'sa-detail-pendaftar-' . $item->id;
                    $subBerkasId = 'sa-sub-berkas-' . $item->id;
                    $subAksiId = 'sa-sub-aksi-' . $item->id;
                    $btnBerkasId = 'sa-btn-sub-berkas-' . $item->id;
                    $btnAksiId = 'sa-btn-sub-aksi-' . $item->id;
                @endphp

                <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-2xs">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-semibold text-slate-900">{{ $item->user->name ?? 'Peserta #' . $item->user_id }}</h3>
                                <span class="rounded border px-2 py-0.5 text-[11px] font-medium capitalize {{ $statusBadge }}">
                                    {{ $item->status }}
                                </span>
                                <span class="text-xs text-slate-500">
                                    &bull; {{ 1 + $item->anggotaKelompoks->count() }} orang &bull; {{ $item->berkasPendaftarans->count() }} berkas
                                </span>
                            </div>
                            <p class="text-xs text-slate-600">
                                {{ $item->asal_sekolah_kampus }} &bull; {{ $item->jurusan }} &bull; {{ $item->no_hp }}
                            </p>
                            <p class="text-xs text-slate-500">
                                Bidang: <span class="font-medium text-slate-700">{{ $item->bidang->nama_bidang ?? 'Bidang #' . $item->bidang_id }}</span>
                                &bull; {{ $item->tanggal_mulai?->format('d M Y') }} &mdash; {{ $item->tanggal_selesai?->format('d M Y') }}
                                @if ($item->durasi_text)
                                    <span class="font-medium text-blue-700">({{ $item->durasi_text }})</span>
                                @endif
                            </p>
                            @if ($item->catatan_admin)
                                <p class="text-xs text-slate-600">
                                    <span class="font-medium text-slate-700">Catatan Admin:</span> {{ $item->catatan_admin }}
                                </p>
                            @endif
                        </div>

                        <div class="shrink-0">
                            <button
                                type="button"
                                onclick="toggleSaDetailCard(@js($detailId), this)"
                                class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
                            >
                                Kelola
                            </button>
                        </div>
                    </div>

                    <div id="{{ $detailId }}" class="mt-4 hidden space-y-3 border-t border-slate-200/80 pt-3.5">
                        <div class="flex flex-wrap items-center gap-1.5 border-b border-slate-100 pb-2.5">
                            <button
                                type="button"
                                id="{{ $btnBerkasId }}"
                                onclick="switchSaCardSubTab({{ $item->id }}, 'berkas')"
                                class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-medium text-white transition"
                            >
                                Berkas &amp; Anggota
                            </button>
                            <button
                                type="button"
                                id="{{ $btnAksiId }}"
                                onclick="switchSaCardSubTab({{ $item->id }}, 'aksi')"
                                class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-200"
                            >
                                Bidang &amp; Status
                            </button>
                        </div>

                        <div id="{{ $subBerkasId }}" class="space-y-3.5">
                            @if ($item->anggotaKelompoks->isNotEmpty())
                                <div class="space-y-1.5">
                                    <h4 class="text-xs font-semibold text-slate-700">Anggota Kelompok ({{ $item->anggotaKelompoks->count() }})</h4>
                                    <div class="grid grid-cols-1 gap-2 text-xs sm:grid-cols-2 lg:grid-cols-3">
                                        @foreach ($item->anggotaKelompoks as $anggota)
                                            <div class="rounded-md border border-slate-200 bg-slate-50/70 px-3 py-2">
                                                <p class="font-medium text-slate-900">{{ $anggota->nama_lengkap }}</p>
                                                <p class="mt-0.5 text-[11px] text-slate-600">
                                                    {{ $anggota->nis_nim ?: '-' }} &bull; {{ $anggota->jurusan ?: '-' }} &bull; {{ $anggota->no_hp ?: '-' }}
                                                </p>
                                                <p class="mt-1 text-[11px] font-medium text-indigo-700">
                                                    Bidang: {{ $anggota->bidang->nama_bidang ?? ($item->bidang->nama_bidang ?? '-') }}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="space-y-2">
                                <h4 class="text-xs font-semibold text-slate-700">Berkas ({{ $item->berkasPendaftarans->count() }})</h4>
                                @forelse ($item->berkasPendaftarans as $berkas)
                                    @php
                                        $berkasBadge = match ($berkas->status_verifikasi) {
                                            'valid' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                            'tidak_valid' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                            default => 'bg-amber-50 text-amber-700 border border-amber-200',
                                        };
                                        $fileUrl = asset('storage/' . $berkas->file_path);
                                    @endphp
                                    <div class="space-y-2 rounded-md border border-slate-200 bg-slate-50/60 p-3">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex flex-wrap items-center gap-2.5 min-w-0">
                                                <p class="truncate text-xs font-semibold text-slate-900 sm:text-sm">{{ $berkas->nama_berkas }}</p>
                                                <button
                                                    type="button"
                                                    onclick="openBerkasPreview(@js($fileUrl), @js($berkas->nama_berkas))"
                                                    class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:underline"
                                                >
                                                    <span>Lihat File</span>
                                                    <span aria-hidden="true">&rarr;</span>
                                                </button>
                                            </div>
                                            <span class="shrink-0 rounded border px-2 py-0.5 text-[11px] font-medium capitalize {{ $berkasBadge }}">
                                                {{ str_replace('_', ' ', $berkas->status_verifikasi) }}
                                            </span>
                                        </div>

                                        <form method="POST" action="{{ route('admin.berkas.verifikasi', $berkas) }}" class="grid grid-cols-1 items-center gap-2 sm:grid-cols-12">
                                            @csrf
                                            @method('PATCH')

                                            <div class="sm:col-span-3">
                                                <select name="status_verifikasi" aria-label="Status verifikasi berkas" class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:outline-none">
                                                    <option value="belum_diperiksa" @selected($berkas->status_verifikasi === 'belum_diperiksa')>belum diperiksa</option>
                                                    <option value="valid" @selected($berkas->status_verifikasi === 'valid')>valid</option>
                                                    <option value="tidak_valid" @selected($berkas->status_verifikasi === 'tidak_valid')>tidak valid</option>
                                                </select>
                                            </div>

                                            <div class="sm:col-span-6">
                                                <input
                                                    type="text"
                                                    name="catatan_berkas"
                                                    value="{{ $berkas->catatan_berkas }}"
                                                    placeholder="Catatan berkas (opsional)"
                                                    class="w-full rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:outline-none"
                                                >
                                            </div>

                                            <div class="sm:col-span-3">
                                                <button type="submit" class="w-full rounded-md bg-slate-800 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-slate-900">
                                                    Simpan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-500">Belum ada berkas yang diunggah peserta.</p>
                                @endforelse
                            </div>
                        </div>

                        <div id="{{ $subAksiId }}" class="hidden grid-cols-1 gap-3 lg:grid-cols-2">
                            <form method="POST" action="{{ route('admin.pendaftaran.bidang', $item) }}" class="min-w-0 space-y-2 rounded-md border border-slate-200 bg-slate-50/50 p-3">
                                @csrf
                                @method('PATCH')

                                <label class="block text-xs font-medium text-slate-700">Pindahkan Bidang</label>
                                @if ($item->anggotaKelompoks->isNotEmpty())
                                    <select name="anggota_kelompok_id" aria-label="Pilih target pemindahan" class="w-full min-w-0 rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:outline-none">
                                        <option value="">Ketua ({{ $item->user->name ?? 'Peserta' }}) &amp; anggota searah</option>
                                        @foreach ($item->anggotaKelompoks as $anggota)
                                            <option value="{{ $anggota->id }}">
                                                Anggota: {{ $anggota->nama_lengkap }} ({{ $anggota->bidang->nama_bidang ?? ($item->bidang->nama_bidang ?? '-') }})
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                                <div class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-center">
                                    <select name="bidang_id" class="w-full min-w-0 flex-1 rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:outline-none">
                                        @foreach ($bidangs as $bidang)
                                            <option value="{{ $bidang->id }}" @selected((int) $item->bidang_id === (int) $bidang->id)>
                                                {{ $bidang->nama_bidang }} (Sisa: {{ $bidang->sisa_kuota ?? $bidang->kuota }}/{{ $bidang->kuota }} | {{ $bidang->is_aktif ? 'Aktif' : 'Nonaktif' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="w-full shrink-0 rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-indigo-700 sm:w-auto">
                                        Pindahkan
                                    </button>
                                </div>
                            </form>

                            <form method="POST" action="{{ route('admin.pendaftaran.status', $item) }}" class="min-w-0 space-y-2 rounded-md border border-slate-200 bg-slate-50/50 p-3">
                                @csrf
                                @method('PATCH')

                                <label class="block text-xs font-medium text-slate-700">Status &amp; Catatan Pendaftaran</label>
                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-12">
                                    <select name="status" class="sm:col-span-4 rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-blue-600 focus:outline-none">
                                        <option value="menunggu" @selected($item->status === 'menunggu')>menunggu</option>
                                        <option value="diterima" @selected($item->status === 'diterima')>diterima</option>
                                        <option value="ditolak" @selected($item->status === 'ditolak')>ditolak</option>
                                    </select>
                                    <input
                                        type="text"
                                        name="catatan_admin"
                                        value="{{ $item->catatan_admin }}"
                                        placeholder="Catatan (opsional)"
                                        class="sm:col-span-5 rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:outline-none"
                                    >
                                    <button type="submit" class="sm:col-span-3 rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700">
                                        Update
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-xs text-slate-600 sm:text-sm">
                    Belum ada data pendaftaran PKL yang masuk.
                </div>
            @endforelse
        </section>

        <section id="sa-panel-aktivitas" class="hidden space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Audit Log Aktivitas</h2>
                <p class="mt-0.5 text-xs text-slate-500">Catatan aktivitas pengguna, admin instansi, dan super admin.</p>
            </div>

            @if ($auditLogs->isNotEmpty())
                <div class="divide-y divide-slate-200/80">
                    @foreach ($auditLogs as $log)
                        <div class="flex flex-col justify-between gap-1.5 py-2.5 text-xs sm:flex-row sm:items-center">
                            <div class="space-y-0.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-slate-900">{{ $log->aktivitas }}</span>
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-medium text-slate-700">
                                        {{ $log->user->name ?? 'Sistem' }} ({{ $log->peran ?? '-' }})
                                    </span>
                                </div>
                                <p class="text-slate-600">{{ $log->keterangan }}</p>
                            </div>
                            <span class="shrink-0 text-[11px] text-slate-400">
                                {{ $log->created_at?->format('d M Y H:i') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500">Belum ada riwayat aktivitas yang tercatat.</p>
            @endif
        </section>
    </main>

    {{-- Modal Konfirmasi Aksi ("Yakin?") --}}
    <div
        id="action-confirm-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
        onclick="handleConfirmBackdrop(event)"
    >
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl">
            <h3 id="action-confirm-title" class="text-base font-semibold text-slate-900">Yakin ingin melanjutkan?</h3>
            <p id="action-confirm-message" class="mt-2 text-xs text-slate-600 sm:text-sm"></p>
            <div class="mt-5 flex justify-end gap-2">
                <button
                    type="button"
                    onclick="closeConfirmModal()"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Batal
                </button>
                <button
                    type="button"
                    id="action-confirm-submit"
                    class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700"
                >
                    Ya, Yakin
                </button>
            </div>
        </div>
    </div>

    {{-- Modal Pratinjau Berkas --}}
    <div
        id="berkas-preview-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/75 p-3 backdrop-blur-xs sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="berkas-preview-title"
        onclick="handleBackdropClick(event)"
    >
        <div class="flex h-[88vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3 sm:px-5">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pratinjau Berkas</p>
                    <h3 id="berkas-preview-title" class="truncate text-sm font-semibold text-slate-900 sm:text-base"></h3>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <a
                        id="berkas-preview-external"
                        href="#"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Tab Baru
                    </a>
                    <button
                        type="button"
                        onclick="closeBerkasPreview()"
                        aria-label="Tutup pratinjau"
                        class="flex h-8 w-8 items-center justify-center rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                    >
                        &times;
                    </button>
                </div>
            </div>

            <div class="flex flex-1 items-center justify-center overflow-auto bg-slate-100 p-3 sm:p-5">
                <img
                    id="berkas-preview-img"
                    src=""
                    alt=""
                    class="hidden max-h-full max-w-full rounded-xl object-contain shadow-sm"
                >
                <iframe
                    id="berkas-preview-pdf"
                    src=""
                    title="Pratinjau PDF"
                    class="hidden h-full w-full rounded-xl border border-slate-200 bg-white"
                ></iframe>
            </div>
        </div>
    </div>

    <script>
        const saTabStorageKey = 'siap_pkl_sa_tab_' + window.location.pathname;
        const saScrollStorageKey = 'siap_pkl_sa_scroll_' + window.location.pathname;
        let pendingConfirmFormId = null;

        function toggleEditAccount(boxId, btnEl) {
            const box = document.getElementById(boxId);
            if (!box) return;
            const isHidden = box.classList.toggle('hidden');
            if (btnEl) {
                btnEl.textContent = isHidden ? 'Edit' : 'Tutup';
            }
        }

        function togglePasswordVisibility(inputId, btnEl) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            if (btnEl) {
                btnEl.textContent = isPassword ? 'Sembunyi' : 'Lihat';
            }
        }

        function dismissFlash(el) {
            if (!el || el.dataset.dismissed) return;
            el.dataset.dismissed = '1';
            el.classList.add('opacity-0', '-translate-y-1');
            setTimeout(() => el.remove(), 300);
        }

        function toggleSaDetailCard(id, btnEl) {
            const box = document.getElementById(id);
            if (!box) return;
            const isHidden = box.classList.toggle('hidden');
            if (btnEl) {
                btnEl.textContent = isHidden ? 'Kelola' : 'Tutup';
            }
        }

        function switchSaCardSubTab(itemId, tab) {
            const berkasPanel = document.getElementById('sa-sub-berkas-' + itemId);
            const aksiPanel = document.getElementById('sa-sub-aksi-' + itemId);
            const btnBerkas = document.getElementById('sa-btn-sub-berkas-' + itemId);
            const btnAksi = document.getElementById('sa-btn-sub-aksi-' + itemId);

            if (!berkasPanel || !aksiPanel || !btnBerkas || !btnAksi) return;

            const isBerkas = tab === 'berkas';
            berkasPanel.classList.toggle('hidden', !isBerkas);
            aksiPanel.classList.toggle('hidden', isBerkas);
            aksiPanel.classList.toggle('grid', !isBerkas);

            btnBerkas.className = isBerkas
                ? 'rounded-md bg-slate-800 px-2.5 py-1 text-xs font-medium text-white transition'
                : 'rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-200';

            btnAksi.className = !isBerkas
                ? 'rounded-md bg-slate-800 px-2.5 py-1 text-xs font-medium text-white transition'
                : 'rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-200';
        }

        function switchSaTab(tab, persist = true) {
            const tabs = ['akun', 'bidang', 'laporan', 'pendaftar', 'aktivitas'];
            tabs.forEach((key) => {
                const panel = document.getElementById('sa-panel-' + key);
                const btn = document.getElementById('sa-tab-btn-' + key);
                const active = key === tab;

                panel.classList.toggle('hidden', !active);
                btn.className = active
                    ? 'flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-2.5 py-2 text-xs font-semibold text-white transition'
                    : 'flex items-center justify-center gap-1.5 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100';
            });

            if (persist) {
                sessionStorage.setItem(saTabStorageKey, tab);
            }
        }

        function openConfirmModal(formId, message, variant = 'default') {
            const form = document.getElementById(formId);
            if (form && typeof form.reportValidity === 'function' && !form.reportValidity()) {
                return;
            }

            pendingConfirmFormId = formId;
            const titleEl = document.getElementById('action-confirm-title');
            const submitBtn = document.getElementById('action-confirm-submit');

            titleEl.textContent = variant === 'danger' ? 'Yakin ingin menghapus?' : 'Yakin ingin menyimpan perubahan?';
            titleEl.className = variant === 'danger'
                ? 'text-base font-semibold text-rose-700'
                : 'text-base font-semibold text-slate-900';

            submitBtn.className = variant === 'danger'
                ? 'rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-700'
                : 'rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700';

            document.getElementById('action-confirm-message').textContent = message || 'Pastikan data sudah benar sebelum melanjutkan.';
            const modal = document.getElementById('action-confirm-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeConfirmModal() {
            pendingConfirmFormId = null;
            const modal = document.getElementById('action-confirm-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function handleConfirmBackdrop(event) {
            if (event.target.id === 'action-confirm-modal') {
                closeConfirmModal();
            }
        }

        document.getElementById('action-confirm-submit').addEventListener('click', function () {
            if (pendingConfirmFormId) {
                const form = document.getElementById(pendingConfirmFormId);
                if (form) {
                    form.submit();
                }
            }
        });

        function openBerkasPreview(url, title) {
            const modal = document.getElementById('berkas-preview-modal');
            const titleEl = document.getElementById('berkas-preview-title');
            const imgEl = document.getElementById('berkas-preview-img');
            const pdfEl = document.getElementById('berkas-preview-pdf');
            const extEl = document.getElementById('berkas-preview-external');

            titleEl.textContent = title || 'Berkas Pendaftaran';
            extEl.href = url;

            const cleanUrl = (url || '').split('?')[0].toLowerCase();
            if (cleanUrl.endsWith('.pdf')) {
                imgEl.classList.add('hidden');
                imgEl.removeAttribute('src');
                pdfEl.src = url;
                pdfEl.classList.remove('hidden');
            } else {
                pdfEl.classList.add('hidden');
                pdfEl.removeAttribute('src');
                imgEl.src = url;
                imgEl.alt = title || 'Pratinjau gambar berkas';
                imgEl.classList.remove('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeBerkasPreview() {
            const modal = document.getElementById('berkas-preview-modal');
            const imgEl = document.getElementById('berkas-preview-img');
            const pdfEl = document.getElementById('berkas-preview-pdf');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');

            imgEl.removeAttribute('src');
            pdfEl.removeAttribute('src');
            imgEl.classList.add('hidden');
            pdfEl.classList.add('hidden');
        }

        function handleBackdropClick(event) {
            if (event.target.id === 'berkas-preview-modal') {
                closeBerkasPreview();
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeBerkasPreview();
                closeConfirmModal();
                const errModal = document.getElementById('validation-error-modal');
                if (errModal) errModal.classList.add('hidden');
            }
        });

        window.addEventListener('beforeunload', function () {
            sessionStorage.setItem(saScrollStorageKey, String(window.scrollY));
        });

        window.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-flash-toast]').forEach((toast) => {
                setTimeout(() => dismissFlash(toast), 4500);
            });

            const savedTab = sessionStorage.getItem(saTabStorageKey);
            if (['akun', 'bidang', 'laporan', 'pendaftar', 'aktivitas'].includes(savedTab)) {
                switchSaTab(savedTab, false);
            }

            const savedY = sessionStorage.getItem(saScrollStorageKey);
            if (savedY !== null) {
                const targetY = parseInt(savedY, 10);
                if (!Number.isNaN(targetY) && targetY > 0) {
                    requestAnimationFrame(function () {
                        window.scrollTo({ top: targetY, behavior: 'instant' });
                    });
                }
                sessionStorage.removeItem(saScrollStorageKey);
            }
        });
    </script>
</body>
</html>