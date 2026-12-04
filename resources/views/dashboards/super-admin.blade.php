<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Super Admin' }} - SIAP PKL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('super-admin.dashboard') }}" class="font-bold text-lg text-slate-900">SIAP PKL</a>
                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-700">
                    {{ $user->role }}
                </span>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-slate-600 hidden sm:inline">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium px-3.5 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-sm font-medium">
                {{ session('info') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm space-y-1">
                <p class="font-semibold">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h1 class="text-2xl font-bold text-slate-900">{{ $title ?? 'Dashboard Super Admin' }}</h1>
            <p class="text-slate-600 mt-1">
                Halo, <span class="font-semibold text-slate-900">{{ $user->name }}</span>. Kelola master bidang PKL, kuota peserta, dan status ketersediaan bidang di sini.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Total Bidang</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $stats['total_bidang'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Bidang Aktif</p>
                <p class="mt-1.5 text-2xl font-bold text-emerald-600">{{ $stats['bidang_aktif'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Total Pendaftar</p>
                <p class="mt-1.5 text-2xl font-bold text-blue-600">{{ $stats['total_pendaftar'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Akun Pengelola</p>
                <p class="mt-1.5 text-2xl font-bold text-purple-600">{{ $stats['total_admin'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Tambah Bidang PKL Baru</h2>
                <p class="text-sm text-slate-600 mt-0.5">Bidang dengan status aktif akan otomatis muncul di pilihan pendaftaran peserta.</p>
            </div>

            <form method="POST" action="{{ route('super-admin.bidang.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                @csrf

                <div>
                    <label for="nama_bidang" class="block text-xs font-medium text-slate-700 mb-1">Nama Bidang</label>
                    <input
                        type="text"
                        id="nama_bidang"
                        name="nama_bidang"
                        value="{{ old('nama_bidang') }}"
                        required
                        placeholder="Contoh: Jaringan & Infrastruktur"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="deskripsi" class="block text-xs font-medium text-slate-700 mb-1">Deskripsi</label>
                    <input
                        type="text"
                        id="deskripsi"
                        name="deskripsi"
                        value="{{ old('deskripsi') }}"
                        placeholder="Deskripsi singkat (opsional)"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="kuota" class="block text-xs font-medium text-slate-700 mb-1">Kuota</label>
                    <input
                        type="number"
                        id="kuota"
                        name="kuota"
                        min="0"
                        value="{{ old('kuota', 5) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                    >
                </div>

                <div class="flex items-center h-10">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_aktif" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>Bidang Aktif</span>
                    </label>
                </div>

                <div>
                    <button type="submit" class="w-full px-4 py-2 rounded-lg bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 transition">
                        Tambah Bidang
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-lg font-semibold text-slate-900">Daftar Bidang PKL</h2>

            @forelse ($bidangs as $bidang)
                <div class="p-4 rounded-lg border border-slate-200 bg-slate-50/70 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <p class="text-sm font-bold text-slate-900">{{ $bidang->nama_bidang }}</p>
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $bidang->is_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                {{ $bidang->is_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <span class="text-xs text-slate-500">
                                ({{ $bidang->pendaftarans_count }} pendaftar)
                            </span>
                        </div>

                        <form method="POST" action="{{ route('super-admin.bidang.destroy', $bidang) }}" onsubmit="return confirm('Hapus bidang ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-medium px-3 py-1 rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 transition">
                                Hapus
                            </button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('super-admin.bidang.update', $bidang) }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Nama Bidang</label>
                            <input
                                type="text"
                                name="nama_bidang"
                                value="{{ $bidang->nama_bidang }}"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 bg-white"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi</label>
                            <input
                                type="text"
                                name="deskripsi"
                                value="{{ $bidang->deskripsi }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 bg-white"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Kuota</label>
                            <input
                                type="number"
                                name="kuota"
                                min="0"
                                value="{{ $bidang->kuota }}"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 bg-white"
                            >
                        </div>

                        <div class="flex items-center h-8">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_aktif" value="1" @checked($bidang->is_aktif) class="rounded border-slate-300 text-blue-600">
                                <span>Bidang Aktif</span>
                            </label>
                        </div>

                        <div>
                            <button type="submit" class="w-full px-3.5 py-1.5 rounded-lg bg-slate-800 text-xs font-medium text-white hover:bg-slate-900 transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada data bidang PKL.</p>
            @endforelse
        </div>
    </main>
</body>
</html>