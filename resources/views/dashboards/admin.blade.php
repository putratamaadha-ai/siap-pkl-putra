<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Admin Instansi' }} - SIAP PKL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg text-slate-900">SIAP PKL</a>
                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700">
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
            <h1 class="text-2xl font-bold text-slate-900">{{ $title ?? 'Dashboard Admin Instansi' }}</h1>
            <p class="text-slate-600 mt-1">
                Halo, <span class="font-semibold text-slate-900">{{ $user->name }}</span>. Periksa berkas peserta, kelola catatan, dan tentukan status pendaftaran PKL.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Total Pendaftar</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $pendaftarans->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Menunggu</p>
                <p class="mt-1.5 text-2xl font-bold text-amber-600">{{ $pendaftarans->where('status', 'menunggu')->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Diterima</p>
                <p class="mt-1.5 text-2xl font-bold text-emerald-600">{{ $pendaftarans->where('status', 'diterima')->count() }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Ditolak</p>
                <p class="mt-1.5 text-2xl font-bold text-rose-600">{{ $pendaftarans->where('status', 'ditolak')->count() }}</p>
            </div>
        </div>

        @forelse ($pendaftarans as $item)
            @php
                $statusBadge = match ($item->status) {
                    'diterima' => 'bg-emerald-100 text-emerald-800',
                    'ditolak' => 'bg-rose-100 text-rose-800',
                    default => 'bg-amber-100 text-amber-800',
                };
            @endphp

            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b border-slate-200 pb-4">
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h2 class="text-lg font-bold text-slate-900">{{ $item->user->name ?? 'Peserta #' . $item->user_id }}</h2>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full capitalize {{ $statusBadge }}">
                                {{ $item->status }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 mt-1">
                            {{ $item->asal_sekolah_kampus }} • {{ $item->jurusan }} • No. HP: {{ $item->no_hp }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">
                            Bidang: <span class="font-medium text-slate-700">{{ $item->bidang->nama_bidang ?? 'Bidang #' . $item->bidang_id }}</span>
                            • Periode: <span class="font-medium text-slate-700">{{ $item->tanggal_mulai?->format('d M Y') }} - {{ $item->tanggal_selesai?->format('d M Y') }}</span>
                        </p>
                    </div>
                </div>

                @if ($item->anggotaKelompoks->isNotEmpty())
                    <div class="space-y-2">
                        <h3 class="text-sm font-semibold text-slate-800">Anggota Kelompok ({{ $item->anggotaKelompoks->count() }})</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 text-xs">
                            @foreach ($item->anggotaKelompoks as $anggota)
                                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                                    <p class="font-semibold text-slate-900">{{ $anggota->nama_lengkap }}</p>
                                    <p class="text-slate-600 mt-0.5">
                                        {{ $anggota->nis_nim ?: '-' }} • {{ $anggota->jurusan ?: '-' }} • {{ $anggota->no_hp ?: '-' }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="space-y-3">
                    <h3 class="text-sm font-semibold text-slate-800">Berkas Pendaftaran ({{ $item->berkasPendaftarans->count() }})</h3>
                    @forelse ($item->berkasPendaftarans as $berkas)
                        @php
                            $berkasBadge = match ($berkas->status_verifikasi) {
                                'valid' => 'bg-emerald-100 text-emerald-800',
                                'tidak_valid' => 'bg-rose-100 text-rose-800',
                                default => 'bg-amber-100 text-amber-800',
                            };
                        @endphp
                        <div class="p-4 rounded-lg border border-slate-200 bg-slate-50/70 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $berkas->nama_berkas }}</p>
                                    <a href="{{ asset('storage/' . $berkas->file_path) }}" target="_blank" class="text-xs text-blue-600 hover:underline">
                                        Lihat File
                                    </a>
                                </div>
                                <span class="self-start sm:self-center text-xs font-semibold px-2.5 py-1 rounded-full {{ $berkasBadge }}">
                                    {{ str_replace('_', ' ', $berkas->status_verifikasi) }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('admin.berkas.verifikasi', $berkas) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Status Verifikasi</label>
                                    <select name="status_verifikasi" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white text-slate-900">
                                        <option value="belum_diperiksa" @selected($berkas->status_verifikasi === 'belum_diperiksa')>belum diperiksa</option>
                                        <option value="valid" @selected($berkas->status_verifikasi === 'valid')>valid</option>
                                        <option value="tidak_valid" @selected($berkas->status_verifikasi === 'tidak_valid')>tidak valid</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Catatan Berkas</label>
                                    <input
                                        type="text"
                                        name="catatan_berkas"
                                        value="{{ old('catatan_berkas', $berkas->catatan_berkas) }}"
                                        placeholder="Catatan (opsional)"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 bg-white"
                                    >
                                </div>

                                <div>
                                    <button type="submit" class="w-full px-3.5 py-1.5 rounded-lg bg-slate-800 text-xs font-medium text-white hover:bg-slate-900 transition">
                                        Simpan Verifikasi Berkas
                                    </button>
                                </div>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada berkas yang diunggah peserta.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('admin.pendaftaran.status', $item) }}" class="pt-4 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Status Pendaftaran</label>
                        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white text-slate-900">
                            <option value="menunggu" @selected($item->status === 'menunggu')>menunggu</option>
                            <option value="diterima" @selected($item->status === 'diterima')>diterima</option>
                            <option value="ditolak" @selected($item->status === 'ditolak')>ditolak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Catatan Admin</label>
                        <input
                            type="text"
                            name="catatan_admin"
                            value="{{ old('catatan_admin', $item->catatan_admin) }}"
                            placeholder="Catatan untuk peserta (opsional)"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 bg-white"
                        >
                    </div>

                    <div>
                        <button type="submit" class="w-full px-4 py-2 rounded-lg bg-blue-600 text-xs font-medium text-white hover:bg-blue-700 transition">
                            Update Status Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-600">
                Belum ada data pendaftaran PKL yang masuk.
            </div>
        @endforelse

        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Riwayat Aktivitas Terbaru</h2>
                <p class="text-sm text-slate-600 mt-0.5">Catatan otomatis verifikasi berkas dan perubahan status pendaftaran.</p>
            </div>

            @if ($auditLogs->isNotEmpty())
                <div class="divide-y divide-slate-200 border-t border-slate-200">
                    @foreach ($auditLogs as $log)
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                            <div class="space-y-0.5">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-semibold text-slate-900">{{ $log->aktivitas }}</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                                        {{ $log->user->name ?? 'Sistem' }} ({{ $log->peran ?? '-' }})
                                    </span>
                                </div>
                                <p class="text-slate-600">{{ $log->keterangan }}</p>
                            </div>
                            <span class="text-slate-400 shrink-0">
                                {{ $log->created_at?->format('d M Y H:i') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 border-t border-slate-200 pt-4">
                    Belum ada riwayat aktivitas yang tercatat.
                </p>
            @endif
        </div>
    </main>
</body>
</html>