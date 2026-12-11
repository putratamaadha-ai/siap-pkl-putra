<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAP PKL — Disperkim Kota Samarinda</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body style="font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;" class="min-h-screen bg-slate-50 text-slate-900 antialiased selection:bg-blue-600 selection:text-white">
    <div class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl">
            <div class="mx-auto aspect-[1155/678] w-[72rem] bg-gradient-to-tr from-sky-200 via-blue-100 to-indigo-200 opacity-60"></div>
        </div>

        {{-- Navbar --}}
        <header class="border-b border-slate-200/80 bg-white/85 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-semibold text-white shadow-sm">
                        PKL
                    </div>
                    <div>
                        <p class="text-sm font-semibold tracking-tight text-slate-900">SIAP PKL</p>
                        <p class="text-xs text-slate-500">Disperkim Kota Samarinda</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ url('/login-internal') }}"
                           class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                            Login Internal
                        </a>
                        <a href="{{ url('/auth/google') }}"
                           class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700">
                            Masuk Peserta (Google)
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        {{-- Hero Section --}}
        <main class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                        Dinas Perumahan dan Kawasan Permukiman Kota Samarinda
                    </span>

                    <h1 class="mt-5 text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">
                        Sistem Informasi Administrasi &amp; Pendaftaran Praktik Kerja Lapangan
                    </h1>

                    <p class="mt-4 max-w-2xl text-sm font-normal leading-relaxed text-slate-600 sm:text-base">
                        Portal resmi pendaftaran PKL bagi siswa SMK dan mahasiswa di lingkungan Disperkim Kota Samarinda.
                        Pilih bidang sesuai kuota, lengkapi data &amp; anggota kelompok, unggah berkas persyaratan, dan pantau status penerimaan secara transparan.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ url('/auth/google') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                            <span>Daftar / Masuk dengan Google</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>

                        <a href="{{ url('/login-internal') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Login Admin &amp; Super Admin
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-base font-semibold text-slate-900">Alur Pendaftaran PKL</h2>
                        <p class="mt-1 text-xs text-slate-500">Langkah singkat pengajuan hingga penetapan penerimaan.</p>

                        <ol class="mt-5 space-y-3.5 text-sm">
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700">1</span>
                                <span class="text-slate-700">Login menggunakan akun Google peserta PKL.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700">2</span>
                                <span class="text-slate-700">Pilih bidang di Disperkim sesuai kuota yang tersedia.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700">3</span>
                                <span class="text-slate-700">Isi data diri, anggota kelompok (jika ada), dan tanggal PKL.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700">4</span>
                                <span class="text-slate-700">Unggah berkas persyaratan lalu kirim pengajuan.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-700">5</span>
                                <span class="text-slate-700">Petugas memverifikasi berkas dan menetapkan status penerimaan.</span>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- Info Peran --}}
            <section class="mt-14 grid gap-5 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Peserta PKL</p>
                    <h3 class="mt-2 text-base font-semibold text-slate-900">Siswa SMK &amp; Mahasiswa</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        Melihat daftar bidang &amp; kuota, mengisi formulir pendaftaran, menambah anggota kelompok, mengunggah berkas, dan memantau status pengajuan.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Admin Instansi</p>
                    <h3 class="mt-2 text-base font-semibold text-slate-900">Verifikasi &amp; Kuota</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        Memeriksa data dan berkas peserta, mengatur status penerimaan, memindahkan bidang sesuai kapasitas, serta mengelola kuota bidang.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-violet-600">Super Admin</p>
                    <h3 class="mt-2 text-base font-semibold text-slate-900">Pengawasan &amp; Laporan</h3>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600">
                        Memiliki seluruh akses Admin Instansi ditambah kelola bidang, manajemen akun &amp; hak akses internal, audit log, dan laporan rekapitulasi.
                    </p>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <span>SIAP PKL &bull; Dinas Perumahan dan Kawasan Permukiman Kota Samarinda</span>
                <span>Laravel 13 &bull; WITA (Asia/Makassar)</span>
            </div>
        </footer>
    </div>
</body>
</html>