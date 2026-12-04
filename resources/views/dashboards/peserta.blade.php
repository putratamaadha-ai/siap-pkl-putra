<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Peserta' }} - SIAP PKL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('peserta.dashboard') }}" class="font-bold text-lg text-slate-900">SIAP PKL</a>
                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700">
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

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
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
            <h1 class="text-2xl font-bold text-slate-900">{{ $title ?? 'Dashboard Peserta' }}</h1>
            <p class="text-slate-600 mt-1">
                Halo, <span class="font-semibold text-slate-900">{{ $user->name }}</span>. Pantau status pendaftaran, jadwal, dan berkas PKL kamu di sini.
            </p>
        </div>

        @if ($pendaftaran)
            @php
                $badgeStyle = match ($pendaftaran->status) {
                    'diterima' => 'bg-emerald-100 text-emerald-800',
                    'ditolak' => 'bg-rose-100 text-rose-800',
                    default => 'bg-amber-100 text-amber-800',
                };
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Status Pendaftaran</p>
                    <div class="mt-2">
                        <span class="inline-block text-sm font-semibold px-3 py-1 rounded-full capitalize {{ $badgeStyle }}">
                            {{ $pendaftaran->status }}
                        </span>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Bidang Tujuan</p>
                    <p class="mt-2 text-base font-semibold text-slate-900">
                        {{ $pendaftaran->bidang->nama_bidang ?? 'Bidang #' . $pendaftaran->bidang_id }}
                    </p>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Periode PKL</p>
                    <p class="mt-2 text-sm font-semibold text-slate-900">
                        {{ $pendaftaran->tanggal_mulai?->format('d M Y') }} - {{ $pendaftaran->tanggal_selesai?->format('d M Y') }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Detail Pendaftaran</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Asal Sekolah / Kampus</dt>
                        <dd class="font-medium text-slate-900 mt-0.5">{{ $pendaftaran->asal_sekolah_kampus }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Jurusan</dt>
                        <dd class="font-medium text-slate-900 mt-0.5">{{ $pendaftaran->jurusan }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">No. HP</dt>
                        <dd class="font-medium text-slate-900 mt-0.5">{{ $pendaftaran->no_hp }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Jumlah Berkas Terunggah</dt>
                        <dd class="font-medium text-slate-900 mt-0.5">{{ $pendaftaran->berkasPendaftarans->count() }} berkas</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Jumlah Anggota Kelompok</dt>
                        <dd class="font-medium text-slate-900 mt-0.5">{{ $pendaftaran->anggotaKelompoks->count() }} anggota</dd>
                    </div>
                </dl>

                @if ($pendaftaran->catatan_admin)
                    <div class="mt-4 p-4 rounded-lg bg-slate-100 border border-slate-200 text-sm">
                        <p class="font-semibold text-slate-800">Catatan Admin:</p>
                        <p class="text-slate-700 mt-1">{{ $pendaftaran->catatan_admin }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-6">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Anggota Kelompok</h2>
                    <p class="text-sm text-slate-600 mt-0.5">Tambahkan rekan satu kelompok PKL jika mendaftar secara berkelompok.</p>
                </div>

                <form method="POST" action="{{ route('peserta.anggota.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    @csrf

                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-slate-700 mb-1">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            value="{{ old('nama_lengkap') }}"
                            required
                            placeholder="Nama lengkap"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="nis_nim" class="block text-sm font-medium text-slate-700 mb-1">
                            NIS / NIM
                        </label>
                        <input
                            type="text"
                            id="nis_nim"
                            name="nis_nim"
                            value="{{ old('nis_nim') }}"
                            placeholder="Opsional"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="jurusan_anggota" class="block text-sm font-medium text-slate-700 mb-1">
                            Jurusan
                        </label>
                        <input
                            type="text"
                            id="jurusan_anggota"
                            name="jurusan"
                            value="{{ old('jurusan') }}"
                            placeholder="Opsional"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="no_hp_anggota" class="block text-sm font-medium text-slate-700 mb-1">
                            No. HP
                        </label>
                        <input
                            type="text"
                            id="no_hp_anggota"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            placeholder="Opsional"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <button type="submit" class="w-full px-4 py-2 rounded-lg bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 transition">
                            Tambah Anggota
                        </button>
                    </div>
                </form>

                @if ($pendaftaran->anggotaKelompoks->isNotEmpty())
                    <div class="divide-y divide-slate-200 border-t border-slate-200 pt-2">
                        @foreach ($pendaftaran->anggotaKelompoks as $anggota)
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $anggota->nama_lengkap }}</p>
                                    <p class="text-xs text-slate-600 mt-0.5">
                                        @if ($anggota->nis_nim)
                                            NIS/NIM: {{ $anggota->nis_nim }}
                                        @endif
                                        @if ($anggota->jurusan)
                                            {{ $anggota->nis_nim ? ' • ' : '' }}{{ $anggota->jurusan }}
                                        @endif
                                        @if ($anggota->no_hp)
                                            {{ ($anggota->nis_nim || $anggota->jurusan) ? ' • ' : '' }}{{ $anggota->no_hp }}
                                        @endif
                                    </p>
                                </div>

                                <form method="POST" action="{{ route('peserta.anggota.destroy', $anggota) }}" onsubmit="return confirm('Hapus anggota kelompok ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium px-3 py-1.5 rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500 border-t border-slate-200 pt-4">
                        Belum ada anggota kelompok yang ditambahkan.
                    </p>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-6">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Berkas Pendaftaran</h2>
                    <p class="text-sm text-slate-600 mt-0.5">Unggah berkas pendukung (PDF, JPG, JPEG, atau PNG, maks. 5 MB).</p>
                </div>

                <form method="POST" action="{{ route('peserta.berkas.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    @csrf

                    <div>
                        <label for="nama_berkas" class="block text-sm font-medium text-slate-700 mb-1">
                            Nama Berkas
                        </label>
                        <input
                            type="text"
                            id="nama_berkas"
                            name="nama_berkas"
                            value="{{ old('nama_berkas') }}"
                            required
                            placeholder="Contoh: Surat Pengantar PKL"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="berkas" class="block text-sm font-medium text-slate-700 mb-1">
                            File Berkas
                        </label>
                        <input
                            type="file"
                            id="berkas"
                            name="berkas"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-700 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        >
                    </div>

                    <div>
                        <button type="submit" class="w-full px-4 py-2 rounded-lg bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 transition">
                            Unggah Berkas
                        </button>
                    </div>
                </form>

                @if ($pendaftaran->berkasPendaftarans->isNotEmpty())
                    <div class="divide-y divide-slate-200 border-t border-slate-200 pt-2">
                        @foreach ($pendaftaran->berkasPendaftarans as $berkas)
                            @php
                                $berkasBadge = match ($berkas->status_verifikasi) {
                                    'valid' => 'bg-emerald-100 text-emerald-800',
                                    'tidak_valid' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-amber-100 text-amber-800',
                                };
                            @endphp
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $berkas->nama_berkas }}</p>
                                    <a href="{{ asset('storage/' . $berkas->file_path) }}" target="_blank" class="text-xs text-blue-600 hover:underline">
                                        Lihat File
                                    </a>
                                    @if ($berkas->catatan_berkas)
                                        <p class="text-xs text-slate-600 mt-0.5">Catatan: {{ $berkas->catatan_berkas }}</p>
                                    @endif
                                </div>
                                <span class="self-start sm:self-center text-xs font-semibold px-2.5 py-1 rounded-full {{ $berkasBadge }}">
                                    {{ str_replace('_', ' ', $berkas->status_verifikasi) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500 border-t border-slate-200 pt-4">
                        Belum ada berkas yang diunggah.
                    </p>
                @endif
            </div>
        @else
            <div class="bg-white rounded-xl border border-dashed border-slate-300 p-8 text-center space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Belum Ada Data Pendaftaran PKL</h2>
                <p class="text-sm text-slate-600 max-w-md mx-auto">
                    Akun kamu sudah aktif sebagai peserta. Silakan isi form pendaftaran PKL untuk memilih bidang tujuan dan periode pelaksanaan.
                </p>
                <div>
                    <a href="{{ route('peserta.pendaftaran.create') }}" class="inline-block px-4 py-2 rounded-lg bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 transition">
                        Daftar PKL Sekarang
                    </a>
                </div>
            </div>
        @endif
    </main>
</body>
</html>