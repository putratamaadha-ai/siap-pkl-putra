<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Internal — SIAP PKL Disperkim Kota Samarinda</title>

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
    <div class="relative flex min-h-screen flex-col justify-between overflow-hidden px-4 py-8 sm:px-6 lg:px-8">
        <div class="pointer-events-none absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl">
            <div class="mx-auto aspect-[1155/678] w-[68rem] bg-gradient-to-tr from-sky-200 via-blue-100 to-indigo-200 opacity-60"></div>
        </div>

        {{-- Header Kecil --}}
        <div class="mx-auto flex w-full max-w-md items-center justify-between">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-sm font-semibold text-slate-700 transition hover:text-slate-900">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-xs font-semibold text-white shadow-sm">
                    PKL
                </span>
                <span>SIAP PKL</span>
            </a>

            <a href="{{ url('/') }}" class="text-xs font-medium text-slate-500 transition hover:text-slate-800">
                &larr; Kembali ke Beranda
            </a>
        </div>

        {{-- Kartu Login Internal --}}
        <main class="mx-auto my-8 w-full max-w-md">
            <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-6">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-[11px] font-medium text-slate-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                        Akses Petugas Internal
                    </span>
                    <h1 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">
                        Login Internal SIAP PKL
                    </h1>
                    <p class="mt-1.5 text-xs font-normal leading-relaxed text-slate-500 sm:text-sm">
                        Masuk menggunakan akun <span class="font-medium text-slate-700">username</span> dan <span class="font-medium text-slate-700">password</span> khusus Admin Instansi atau Super Admin Disperkim Kota Samarinda.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700">
                        <p class="font-semibold">Gagal masuk, periksa kembali data berikut:</p>
                        <ul class="mt-1.5 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.internal.submit') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="username" class="block text-xs font-medium text-slate-700">
                            Username
                        </label>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Masukkan username petugas"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-medium text-slate-700">
                            Password
                        </label>
                        <div class="relative mt-1.5 flex items-center">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-16 pl-3.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                            >
                            <button
                                type="button"
                                onclick="toggleLoginPassword(this)"
                                class="absolute right-2.5 rounded-lg px-2 py-1 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                            >
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs text-slate-600">
                            <input
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600/20"
                            >
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="mt-2 inline-flex w-full items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:ring-2 focus:ring-blue-600/30 focus:outline-none"
                    >
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="my-6 flex items-center gap-3">
                    <div class="h-px flex-1 bg-slate-200"></div>
                    <span class="text-[11px] font-medium text-slate-400">ATAU</span>
                    <div class="h-px flex-1 bg-slate-200"></div>
                </div>

                <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-4 text-center">
                    <p class="text-xs font-medium text-slate-700">Peserta PKL (Siswa SMK / Mahasiswa)?</p>
                    <p class="mt-0.5 text-[11px] text-slate-500">Peserta masuk menggunakan akun Google, bukan akun internal.</p>
                    <a
                        href="{{ route('auth.google') }}"
                        class="mt-3 inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                    >
                        Masuk dengan Google
                    </a>
                </div>
            </div>
        </main>

        {{-- Footer Kecil --}}
        <footer class="mx-auto w-full max-w-md text-center text-xs text-slate-400">
            Disperkim Kota Samarinda &bull; SIAP PKL
        </footer>
    </div>

    <script>
        function toggleLoginPassword(btnEl) {
            const input = document.getElementById('password');
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            if (btnEl) {
                btnEl.textContent = isPassword ? 'Sembunyi' : 'Lihat';
            }
        }
    </script>
</body>
</html>