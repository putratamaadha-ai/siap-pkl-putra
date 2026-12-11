<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Admin Instansi' }} — SIAP PKL</title>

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
    <nav class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 sm:px-6">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-blue-600 text-xs font-semibold text-white">
                        PKL
                    </span>
                    <div class="leading-tight">
                        <span class="block text-sm font-semibold tracking-tight text-slate-900">SIAP PKL</span>
                        <span class="hidden text-[11px] text-slate-500 sm:block">Disperkim Kota Samarinda</span>
                    </div>
                </a>
                <span class="rounded border border-slate-200 bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700">
                    {{ $user->role }}
                </span>
            </div>

            <div class="flex items-center gap-2.5">
                <span class="hidden text-xs font-medium text-slate-600 md:inline">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">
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

    <main class="mx-auto max-w-6xl space-y-4 px-4 py-5 sm:space-y-5 sm:px-6 sm:py-6">
        <div class="space-y-4 rounded-lg border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
            <div>
                <h1 class="text-base font-semibold tracking-tight text-slate-900 sm:text-xl">{{ $title ?? 'Dashboard Admin Instansi' }}</h1>
                <p class="mt-0.5 text-xs text-slate-600 sm:text-sm">
                    Halo, <span class="font-medium text-slate-900">{{ $user->name }}</span>. Pilih <span class="font-medium text-slate-800">Kelola</span> pada pengajuan untuk memeriksa berkas atau mengubah status.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                <div class="rounded-md border border-slate-200 bg-slate-50/70 px-3 py-2.5">
                    <p class="text-[11px] font-medium text-slate-500">Total Pengajuan</p>
                    <p class="mt-0.5 text-lg font-semibold text-slate-900">{{ $pendaftarans->count() }}</p>
                </div>
                <div class="rounded-md border border-amber-200/80 bg-amber-50/50 px-3 py-2.5">
                    <p class="text-[11px] font-medium text-amber-700">Menunggu</p>
                    <p class="mt-0.5 text-lg font-semibold text-amber-700">{{ $pendaftarans->where('status', 'menunggu')->count() }}</p>
                </div>
                <div class="rounded-md border border-emerald-200/80 bg-emerald-50/50 px-3 py-2.5">
                    <p class="text-[11px] font-medium text-emerald-700">Diterima</p>
                    <p class="mt-0.5 text-lg font-semibold text-emerald-700">{{ $pendaftarans->where('status', 'diterima')->count() }}</p>
                </div>
                <div class="rounded-md border border-rose-200/80 bg-rose-50/50 px-3 py-2.5">
                    <p class="text-[11px] font-medium text-rose-700">Ditolak</p>
                    <p class="mt-0.5 text-lg font-semibold text-rose-700">{{ $pendaftarans->where('status', 'ditolak')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-1.5 rounded-lg border border-slate-200 bg-white p-1 shadow-2xs">
            <button
                type="button"
                id="admin-tab-btn-pendaftar"
                onclick="switchAdminTab('pendaftar')"
                class="inline-flex items-center gap-1.5 rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition"
            >
                <span>Pengajuan</span>
                <span class="rounded bg-white/20 px-1.5 py-0.2 text-[11px]">{{ $pendaftarans->count() }}</span>
            </button>
            <button
                type="button"
                id="admin-tab-btn-bidang"
                onclick="switchAdminTab('bidang')"
                class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-100"
            >
                <span>Bidang &amp; Kuota</span>
                <span class="rounded bg-slate-200/80 px-1.5 py-0.2 text-[11px] text-slate-700">{{ $bidangs->count() }}</span>
            </button>
            <button
                type="button"
                id="admin-tab-btn-aktivitas"
                onclick="switchAdminTab('aktivitas')"
                class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-100"
            >
                <span>Riwayat Aktivitas</span>
                <span class="rounded bg-slate-200/80 px-1.5 py-0.2 text-[11px] text-slate-700">{{ $auditLogs->count() }}</span>
            </button>
        </div>

        <section id="admin-panel-pendaftar" class="space-y-3">
            @if ($pendaftarans->isNotEmpty())
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-slate-200 bg-white px-3.5 py-2 shadow-2xs">
                    <span class="text-xs text-slate-500">Filter status:</span>
                    <div class="flex flex-wrap items-center gap-1">
                        <button type="button" data-filter-btn="semua" onclick="filterPendaftar('semua')" class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-medium text-white transition">
                            Semua ({{ $pendaftarans->count() }})
                        </button>
                        <button type="button" data-filter-btn="menunggu" onclick="filterPendaftar('menunggu')" class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-200">
                            Menunggu ({{ $pendaftarans->where('status', 'menunggu')->count() }})
                        </button>
                        <button type="button" data-filter-btn="diterima" onclick="filterPendaftar('diterima')" class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-200">
                            Diterima ({{ $pendaftarans->where('status', 'diterima')->count() }})
                        </button>
                        <button type="button" data-filter-btn="ditolak" onclick="filterPendaftar('ditolak')" class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-200">
                            Ditolak ({{ $pendaftarans->where('status', 'ditolak')->count() }})
                        </button>
                    </div>
                </div>
            @endif

            @forelse ($pendaftarans as $item)
                @php
                    $statusBadge = match ($item->status) {
                        'diterima' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                        'ditolak' => 'bg-rose-50 text-rose-700 border border-rose-200',
                        default => 'bg-amber-50 text-amber-700 border border-amber-200',
                    };
                    $detailId = 'detail-pendaftar-' . $item->id;
                    $subBerkasId = 'sub-berkas-' . $item->id;
                    $subAksiId = 'sub-aksi-' . $item->id;
                    $btnBerkasId = 'btn-sub-berkas-' . $item->id;
                    $btnAksiId = 'btn-sub-aksi-' . $item->id;
                @endphp

                <div data-pendaftar-status="{{ $item->status }}" class="rounded-lg border border-slate-200 bg-white p-4 shadow-2xs">
                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-semibold text-slate-900">{{ $item->user->name ?? 'Peserta #' . $item->user_id }}</h2>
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
                                onclick="toggleDetailCard(@js($detailId), this)"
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
                                onclick="switchCardSubTab({{ $item->id }}, 'berkas')"
                                class="rounded-md bg-slate-800 px-2.5 py-1 text-xs font-medium text-white transition"
                            >
                                Berkas &amp; Anggota
                            </button>
                            <button
                                type="button"
                                id="{{ $btnAksiId }}"
                                onclick="switchCardSubTab({{ $item->id }}, 'aksi')"
                                class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-200"
                            >
                                Bidang &amp; Status
                            </button>
                        </div>

                        <div id="{{ $subBerkasId }}" class="space-y-3.5">
                            @if ($item->anggotaKelompoks->isNotEmpty())
                                <div class="space-y-1.5">
                                    <h3 class="text-xs font-semibold text-slate-700">Anggota Kelompok ({{ $item->anggotaKelompoks->count() }})</h3>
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
                                <h3 class="text-xs font-semibold text-slate-700">Berkas ({{ $item->berkasPendaftarans->count() }})</h3>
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
                <div class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center text-xs text-slate-600 sm:text-sm">
                    Belum ada data pendaftaran PKL yang masuk.
                </div>
            @endforelse
        </section>

        <section id="admin-panel-bidang" class="hidden space-y-3 rounded-lg border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
            <div class="border-b border-slate-200/80 pb-2.5">
                <h2 class="text-sm font-semibold text-slate-900">Peserta per Bidang &amp; Kuota</h2>
                <p class="mt-0.5 text-xs text-slate-500">Kapasitas kuota, sisa slot, dan jumlah pendaftar pada tiap bidang Disperkim Kota Samarinda.</p>
            </div>

            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($bidangs as $bidang)
                    <div class="flex items-center justify-between gap-3 rounded-md border border-slate-200 bg-slate-50/60 p-3">
                        <div>
                            <p class="text-xs font-semibold text-slate-900 sm:text-sm">{{ $bidang->nama_bidang }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-500">
                                Sisa: <span class="font-medium text-slate-700">{{ $bidang->sisa_kuota ?? $bidang->kuota }}</span>/{{ $bidang->kuota }} &bull;
                                <span class="font-medium {{ $bidang->is_aktif ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $bidang->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </p>
                        </div>
                        <span class="shrink-0 rounded border border-slate-200 bg-white px-2 py-0.5 text-xs font-medium text-slate-700">
                            {{ $bidang->pendaftarans_count }} pengajuan
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="admin-panel-aktivitas" class="hidden space-y-3 rounded-lg border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
            <div class="border-b border-slate-200/80 pb-2.5">
                <h2 class="text-sm font-semibold text-slate-900">Riwayat Aktivitas Terbaru</h2>
                <p class="mt-0.5 text-xs text-slate-500">Catatan otomatis verifikasi berkas, perpindahan bidang, dan perubahan status pendaftaran.</p>
            </div>

            @if ($auditLogs->isNotEmpty())
                <div class="divide-y divide-slate-200/80">
                    @foreach ($auditLogs as $log)
                        <div class="flex flex-col justify-between gap-1 py-2 text-xs sm:flex-row sm:items-center">
                            <div class="space-y-0.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-slate-900">{{ $log->aktivitas }}</span>
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] text-slate-600">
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

    {{-- Modal Pratinjau Berkas --}}
    <div
        id="berkas-preview-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/70 p-3 backdrop-blur-2xs sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="berkas-preview-title"
        onclick="handleBackdropClick(event)"
    >
        <div class="flex h-[88vh] w-full max-w-4xl flex-col overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xl">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-4 py-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-medium text-slate-400">Pratinjau Berkas</p>
                    <h3 id="berkas-preview-title" class="truncate text-sm font-semibold text-slate-900"></h3>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <a
                        id="berkas-preview-external"
                        href="#"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Tab Baru
                    </a>
                    <button
                        type="button"
                        onclick="closeBerkasPreview()"
                        aria-label="Tutup pratinjau"
                        class="flex h-7 w-7 items-center justify-center rounded-md border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-100"
                    >
                        &times;
                    </button>
                </div>
            </div>

            <div class="flex flex-1 items-center justify-center overflow-auto bg-slate-100 p-3 sm:p-4">
                <img
                    id="berkas-preview-img"
                    src=""
                    alt=""
                    class="hidden max-h-full max-w-full rounded-md object-contain"
                >
                <iframe
                    id="berkas-preview-pdf"
                    src=""
                    title="Pratinjau PDF"
                    class="hidden h-full w-full rounded-md border border-slate-200 bg-white"
                ></iframe>
            </div>
        </div>
    </div>

    <script>
        const adminTabStorageKey = 'siap_pkl_admin_tab_' + window.location.pathname;
        const adminScrollStorageKey = 'siap_pkl_admin_scroll_' + window.location.pathname;

        function dismissFlash(el) {
            if (!el || el.dataset.dismissed) return;
            el.dataset.dismissed = '1';
            el.classList.add('opacity-0', '-translate-y-1');
            setTimeout(() => el.remove(), 300);
        }

        function toggleDetailCard(id, btnEl) {
            const box = document.getElementById(id);
            if (!box) return;
            const isHidden = box.classList.toggle('hidden');
            if (btnEl) {
                btnEl.textContent = isHidden ? 'Kelola' : 'Tutup';
            }
        }

        function switchCardSubTab(itemId, tab) {
            const berkasPanel = document.getElementById('sub-berkas-' + itemId);
            const aksiPanel = document.getElementById('sub-aksi-' + itemId);
            const btnBerkas = document.getElementById('btn-sub-berkas-' + itemId);
            const btnAksi = document.getElementById('btn-sub-aksi-' + itemId);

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

        function filterPendaftar(status) {
            document.querySelectorAll('[data-pendaftar-status]').forEach((card) => {
                const match = status === 'semua' || card.dataset.pendaftarStatus === status;
                card.classList.toggle('hidden', !match);
            });

            document.querySelectorAll('[data-filter-btn]').forEach((btn) => {
                const active = btn.dataset.filterBtn === status;
                btn.className = active
                    ? 'rounded-md bg-slate-800 px-2.5 py-1 text-xs font-medium text-white transition'
                    : 'rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-200';
            });
        }

        function switchAdminTab(tab, persist = true) {
            const tabs = ['pendaftar', 'bidang', 'aktivitas'];
            tabs.forEach((key) => {
                const panel = document.getElementById('admin-panel-' + key);
                const btn = document.getElementById('admin-tab-btn-' + key);
                const active = key === tab;

                panel.classList.toggle('hidden', !active);
                btn.className = active
                    ? 'inline-flex items-center gap-1.5 rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white transition'
                    : 'inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-100';
            });

            if (persist) {
                sessionStorage.setItem(adminTabStorageKey, tab);
            }
        }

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
                const errModal = document.getElementById('validation-error-modal');
                if (errModal) errModal.classList.add('hidden');
            }
        });

        window.addEventListener('beforeunload', function () {
            sessionStorage.setItem(adminScrollStorageKey, String(window.scrollY));
        });

        window.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-flash-toast]').forEach((toast) => {
                setTimeout(() => dismissFlash(toast), 4500);
            });

            const savedTab = sessionStorage.getItem(adminTabStorageKey);
            if (['pendaftar', 'bidang', 'aktivitas'].includes(savedTab)) {
                switchAdminTab(savedTab, false);
            }

            const savedY = sessionStorage.getItem(adminScrollStorageKey);
            if (savedY !== null) {
                const targetY = parseInt(savedY, 10);
                if (!Number.isNaN(targetY) && targetY > 0) {
                    requestAnimationFrame(function () {
                        window.scrollTo({ top: targetY, behavior: 'instant' });
                    });
                }
                sessionStorage.removeItem(adminScrollStorageKey);
            }
        });
    </script>
</body>
</html>