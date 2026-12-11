<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Peserta' }} — SIAP PKL</title>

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
        <div class="mx-auto flex h-14 max-w-5xl items-center justify-between px-4 sm:h-16 sm:px-6">
            <div class="flex items-center gap-2.5">
                <a href="{{ route('peserta.dashboard') }}" class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-semibold text-white shadow-sm sm:h-9 sm:w-9 sm:rounded-xl">
                        PKL
                    </span>
                    <div class="leading-tight">
                        <span class="block text-sm font-semibold tracking-tight text-slate-900">SIAP PKL</span>
                        <span class="hidden text-[11px] text-slate-500 sm:block">Disperkim Kota Samarinda</span>
                    </div>
                </a>
                <span class="rounded-full border border-blue-200/70 bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700">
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

    {{-- Alert Mengambang di Tengah Atas Layar --}}
    @if (session('success') || session('info') || $errors->any())
        <div class="pointer-events-none fixed top-16 left-1/2 z-50 flex w-[calc(100%-2rem)] max-w-xl -translate-x-1/2 flex-col gap-2 sm:top-20">
            @if (session('success'))
                <div data-flash-toast class="pointer-events-auto flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50/95 px-4 py-3 text-xs font-medium text-emerald-800 shadow-lg backdrop-blur-xs transition-all duration-300 sm:text-sm">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="dismissFlash(this.parentElement)" aria-label="Tutup notifikasi" class="shrink-0 rounded-lg px-1.5 py-0.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100">
                        &times;
                    </button>
                </div>
            @endif

            @if (session('info'))
                <div data-flash-toast class="pointer-events-auto flex items-center justify-between gap-3 rounded-xl border border-blue-200 bg-blue-50/95 px-4 py-3 text-xs font-medium text-blue-800 shadow-lg backdrop-blur-xs transition-all duration-300 sm:text-sm">
                    <span>{{ session('info') }}</span>
                    <button type="button" onclick="dismissFlash(this.parentElement)" aria-label="Tutup notifikasi" class="shrink-0 rounded-lg px-1.5 py-0.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                        &times;
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="pointer-events-auto flex items-start justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50/95 px-4 py-3 text-xs text-rose-800 shadow-lg backdrop-blur-xs transition-all duration-300 sm:text-sm">
                    <div class="space-y-1">
                        <p class="font-semibold">Perubahan ditolak — periksa kembali input:</p>
                        <ul class="list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" onclick="dismissFlash(this.parentElement)" aria-label="Tutup alert" class="shrink-0 rounded-lg px-1.5 py-0.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                        &times;
                    </button>
                </div>
            @endif
        </div>
    @endif

    <main class="mx-auto max-w-5xl space-y-4 px-4 py-5 sm:space-y-6 sm:px-6 sm:py-8">
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h1 class="text-lg font-semibold tracking-tight text-slate-900 sm:text-2xl">{{ $title ?? 'Dashboard Peserta' }}</h1>
                <p class="mt-0.5 text-xs text-slate-600 sm:text-sm">
                    Halo, <span class="font-semibold text-slate-900">{{ $user->name }}</span>.
                </p>
            </div>

            @if ($pendaftaran && $pendaftaran->status === 'ditolak')
                <a href="{{ route('peserta.pendaftaran.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Ajukan Pendaftaran Baru
                </a>
            @endif
        </div>

        @if ($pendaftaran)
            @php
                $badgeStyle = match ($pendaftaran->status) {
                    'diterima' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                    'ditolak' => 'bg-rose-50 text-rose-700 border border-rose-200',
                    default => 'bg-amber-50 text-amber-700 border border-amber-200',
                };
                $isEditable = $pendaftaran->status === 'menunggu';
                $shouldOpenEditPendaftaran = $isEditable && ($errors->has('asal_sekolah_kampus') || $errors->has('jurusan') || $errors->has('no_hp') || $errors->has('bidang_id') || $errors->has('tanggal_mulai') || $errors->has('tanggal_selesai'));
                $bidangList = \App\Models\Bidang::where('is_aktif', true)->orWhere('id', $pendaftaran->bidang_id)->orderBy('nama_bidang')->get();
                $jumlahAnggota = $pendaftaran->anggotaKelompoks->count();
            @endphp

            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize {{ $badgeStyle }}">
                            {{ $pendaftaran->status }}
                        </span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold text-slate-700">
                            {{ $pendaftaran->tanggal_mulai?->format('d M Y') }} &mdash; {{ $pendaftaran->tanggal_selesai?->format('d M Y') }}
                        </span>
                        @if ($pendaftaran->durasi_text)
                            <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                                {{ $pendaftaran->durasi_text }}
                            </span>
                        @endif
                        @if ($isEditable)
                            <button
                                type="button"
                                onclick="toggleSection('edit-pendaftaran-box')"
                                class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                            >
                                Edit Data
                            </button>
                        @endif
                    </div>
                </div>

                <dl class="grid grid-cols-1 gap-3 text-xs sm:grid-cols-3 sm:gap-4 sm:text-sm">
                    <div>
                        <dt class="text-[11px] font-medium uppercase text-slate-400">Bidang Tujuan</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $pendaftaran->bidang->nama_bidang ?? 'Bidang #' . $pendaftaran->bidang_id }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-medium uppercase text-slate-400">Sekolah / Kampus</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $pendaftaran->asal_sekolah_kampus }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-medium uppercase text-slate-400">Jurusan &amp; No. HP</dt>
                        <dd class="mt-0.5 font-semibold text-slate-900">{{ $pendaftaran->jurusan }} &bull; {{ $pendaftaran->no_hp }}</dd>
                    </div>
                </dl>

                @if ($pendaftaran->catatan_admin)
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs sm:text-sm">
                        <span class="font-semibold text-slate-700">Catatan Admin:</span>
                        <span class="text-slate-600">{{ $pendaftaran->catatan_admin }}</span>
                    </div>
                @endif

                @if ($isEditable)
                    <div id="edit-pendaftaran-box" class="{{ $shouldOpenEditPendaftaran ? '' : 'hidden' }} space-y-4 rounded-xl border border-blue-200/80 bg-blue-50/40 p-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-semibold text-slate-900">Edit Data Pendaftaran Awal</h2>
                            <button type="button" onclick="toggleSection('edit-pendaftaran-box')" class="text-xs font-medium text-slate-500 hover:text-slate-800">
                                Tutup
                            </button>
                        </div>

                        <form method="POST" action="{{ route('peserta.pendaftaran.update', $pendaftaran) }}" class="space-y-3.5">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="edit_asal_sekolah_kampus" class="mb-1 block text-[11px] font-medium text-slate-700">Asal Sekolah / Kampus</label>
                                <input type="text" id="edit_asal_sekolah_kampus" name="asal_sekolah_kampus" value="{{ $pendaftaran->asal_sekolah_kampus }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="edit_jurusan" class="mb-1 block text-[11px] font-medium text-slate-700">Jurusan</label>
                                    <input type="text" id="edit_jurusan" name="jurusan" value="{{ $pendaftaran->jurusan }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                                </div>
                                <div>
                                    <label for="edit_no_hp" class="mb-1 block text-[11px] font-medium text-slate-700">Nomor HP / WhatsApp</label>
                                    <input type="text" id="edit_no_hp" name="no_hp" value="{{ $pendaftaran->no_hp }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="edit_bidang_id" class="mb-1 block text-[11px] font-medium text-slate-700">Bidang Tujuan</label>
                                <select id="edit_bidang_id" name="bidang_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                                    @foreach ($bidangList as $b)
                                        <option value="{{ $b->id }}" @selected((int) $pendaftaran->bidang_id === (int) $b->id)>
                                            {{ $b->nama_bidang }} (Kuota: {{ $b->kuota }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="edit_tanggal_mulai" class="mb-1 block text-[11px] font-medium text-slate-700">Tanggal Mulai</label>
                                    <input type="date" id="edit_tanggal_mulai" name="tanggal_mulai" value="{{ $pendaftaran->tanggal_mulai?->format('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                                </div>
                                <div>
                                    <label for="edit_tanggal_selesai" class="mb-1 block text-[11px] font-medium text-slate-700">Tanggal Selesai</label>
                                    <input type="date" id="edit_tanggal_selesai" name="tanggal_selesai" value="{{ $pendaftaran->tanggal_selesai?->format('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                                </div>
                            </div>

                            <div class="flex justify-end gap-2 pt-1">
                                <button type="button" onclick="toggleSection('edit-pendaftaran-box')" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Batal
                                </button>
                                <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-blue-700">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-2 rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm">
                <button
                    type="button"
                    id="tab-btn-anggota"
                    onclick="switchTab('anggota')"
                    class="flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition"
                >
                    <span>Anggota</span>
                    <span class="rounded-full bg-white/20 px-1.5 py-0.5 text-[10px]">{{ $jumlahAnggota }}</span>
                </button>
                <button
                    type="button"
                    id="tab-btn-berkas"
                    onclick="switchTab('berkas')"
                    class="flex items-center justify-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100"
                >
                    <span>Berkas</span>
                    <span class="rounded-full bg-slate-200 px-1.5 py-0.5 text-[10px] text-slate-700">{{ $pendaftaran->berkasPendaftarans->count() }}</span>
                </button>
            </div>

            <section id="panel-anggota" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Anggota Kelompok</h2>
                        <p class="text-[11px] text-slate-500 sm:text-xs">Isi jika mendaftar berkelompok (maks. 5 orang &bull; {{ $jumlahAnggota }}/5).</p>
                    </div>
                    @unless ($isEditable)
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                            Terkunci
                        </span>
                    @endunless
                </div>

                @if ($isEditable)
                    <form method="POST" action="{{ route('peserta.anggota.store') }}" class="grid grid-cols-1 items-end gap-2.5 sm:grid-cols-2 lg:grid-cols-5">
                        @csrf
                        <div>
                            <label for="nama_lengkap" class="mb-1 block text-[11px] font-medium text-slate-700">Nama Lengkap</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" value="" required placeholder="Nama lengkap" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                        </div>
                        <div>
                            <label for="nis_nim" class="mb-1 block text-[11px] font-medium text-slate-700">NIS / NIM</label>
                            <input type="text" id="nis_nim" name="nis_nim" value="" placeholder="Opsional" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                        </div>
                        <div>
                            <label for="jurusan_anggota" class="mb-1 block text-[11px] font-medium text-slate-700">Jurusan</label>
                            <input type="text" id="jurusan_anggota" name="jurusan" value="" placeholder="Opsional" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                        </div>
                        <div>
                            <label for="no_hp_anggota" class="mb-1 block text-[11px] font-medium text-slate-700">No. HP</label>
                            <input type="text" id="no_hp_anggota" name="no_hp" value="" placeholder="Opsional" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                        </div>
                        <div>
                            <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 sm:text-sm">
                                Tambah
                            </button>
                        </div>
                    </form>
                @endif

                @if ($pendaftaran->anggotaKelompoks->isNotEmpty())
                    <div class="divide-y divide-slate-200/80 border-t border-slate-100 pt-1">
                        @foreach ($pendaftaran->anggotaKelompoks as $anggota)
                            @php
                                $detailAnggota = [];
                                if ($anggota->nis_nim) {
                                    $detailAnggota[] = 'NIS/NIM: ' . $anggota->nis_nim;
                                }
                                if ($anggota->jurusan) {
                                    $detailAnggota[] = $anggota->jurusan;
                                }
                                if ($anggota->no_hp) {
                                    $detailAnggota[] = $anggota->no_hp;
                                }
                            @endphp
                            <div class="space-y-2.5 py-2.5 text-xs sm:text-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">{{ $anggota->nama_lengkap }}</p>
                                        <p class="truncate text-[11px] text-slate-500">
                                            {{ count($detailAnggota) ? implode(' • ', $detailAnggota) : 'Tanpa detail tambahan' }}
                                        </p>
                                    </div>

                                    @if ($isEditable)
                                        <div class="flex shrink-0 items-center gap-1.5">
                                            <button
                                                type="button"
                                                onclick="toggleSection('edit-anggota-{{ $anggota->id }}')"
                                                class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                            >
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('peserta.anggota.destroy', $anggota) }}" onsubmit="return confirm('Hapus anggota kelompok ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50/60 px-2.5 py-1 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>

                                @if ($isEditable)
                                    <form id="edit-anggota-{{ $anggota->id }}" method="POST" action="{{ route('peserta.anggota.update', $anggota) }}" class="hidden grid-cols-1 items-end gap-2 rounded-xl border border-slate-200 bg-slate-50/80 p-3 sm:grid-cols-2 lg:grid-cols-5">
                                        @csrf
                                        @method('PATCH')
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-slate-700">Nama Lengkap</label>
                                            <input type="text" name="nama_lengkap" value="{{ $anggota->nama_lengkap }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-slate-700">NIS / NIM</label>
                                            <input type="text" name="nis_nim" value="{{ $anggota->nis_nim }}" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-slate-700">Jurusan</label>
                                            <input type="text" name="jurusan" value="{{ $anggota->jurusan }}" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-slate-700">No. HP</label>
                                            <input type="text" name="no_hp" value="{{ $anggota->no_hp }}" class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900">
                                        </div>
                                        <div class="flex gap-1.5">
                                            <button type="submit" class="flex-1 rounded-xl bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                                Simpan
                                            </button>
                                            <button type="button" onclick="toggleSection('edit-anggota-{{ $anggota->id }}')" class="rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-500">Belum ada anggota kelompok.</p>
                @endif
            </section>

            <section id="panel-berkas" class="hidden space-y-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Berkas Pendaftaran</h2>
                        <p class="text-[11px] text-slate-500 sm:text-xs">PDF, JPG, JPEG, atau PNG (maks. 5 MB).</p>
                    </div>
                    @unless ($isEditable)
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                            Terkunci
                        </span>
                    @endunless
                </div>

                @if ($isEditable)
                    <form method="POST" action="{{ route('peserta.berkas.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 items-end gap-2.5 sm:grid-cols-3">
                        @csrf
                        <div>
                            <label for="nama_berkas" class="mb-1 block text-[11px] font-medium text-slate-700">Nama Berkas</label>
                            <input type="text" id="nama_berkas" name="nama_berkas" value="" required placeholder="Contoh: Surat Pengantar PKL" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none">
                        </div>
                        <div>
                            <label for="berkas" class="mb-1 block text-[11px] font-medium text-slate-700">File Berkas</label>
                            <input type="file" id="berkas" name="berkas" accept=".pdf,.jpg,.jpeg,.png" required class="w-full rounded-xl border border-slate-300 px-2.5 py-1.5 text-xs text-slate-700 file:mr-2 file:rounded-lg file:border-0 file:bg-blue-50 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <div>
                            <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 sm:text-sm">
                                Unggah
                            </button>
                        </div>
                    </form>
                @endif

                @if ($pendaftaran->berkasPendaftarans->isNotEmpty())
                    <div class="divide-y divide-slate-200/80 border-t border-slate-100 pt-1">
                        @foreach ($pendaftaran->berkasPendaftarans as $berkas)
                            @php
                                $berkasBadge = match ($berkas->status_verifikasi) {
                                    'valid' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                    'tidak_valid' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                    default => 'bg-amber-50 text-amber-700 border border-amber-200',
                                };
                                $fileUrl = asset('storage/' . $berkas->file_path);
                                $canModifyBerkas = $isEditable && $berkas->status_verifikasi !== 'valid';
                            @endphp
                            <div class="space-y-2.5 py-2.5 text-xs sm:text-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">{{ $berkas->nama_berkas }}</p>
                                        <button
                                            type="button"
                                            onclick="openBerkasPreview(@js($fileUrl), @js($berkas->nama_berkas))"
                                            class="mt-0.5 inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:underline"
                                        >
                                            <span>Lihat File</span>
                                            <span aria-hidden="true">&rarr;</span>
                                        </button>
                                        @if ($berkas->catatan_berkas)
                                            <p class="mt-0.5 text-[11px] text-slate-600">Catatan: {{ $berkas->catatan_berkas }}</p>
                                        @endif
                                    </div>

                                    <div class="flex shrink-0 items-center gap-1.5">
                                        <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold capitalize {{ $berkasBadge }}">
                                            {{ str_replace('_', ' ', $berkas->status_verifikasi) }}
                                        </span>

                                        @if ($canModifyBerkas)
                                            <button
                                                type="button"
                                                onclick="toggleSection('edit-berkas-{{ $berkas->id }}')"
                                                class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                            >
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('peserta.berkas.destroy', $berkas) }}" onsubmit="return confirm('Hapus berkas ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50/60 px-2.5 py-1 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                @if ($canModifyBerkas)
                                    <form id="edit-berkas-{{ $berkas->id }}" method="POST" action="{{ route('peserta.berkas.update', $berkas) }}" enctype="multipart/form-data" class="hidden grid-cols-1 items-end gap-2 rounded-xl border border-slate-200 bg-slate-50/80 p-3 sm:grid-cols-3">
                                        @csrf
                                        @method('PATCH')
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-slate-700">Nama Berkas</label>
                                            <input type="text" name="nama_berkas" value="{{ $berkas->nama_berkas }}" required class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[11px] font-medium text-slate-700">Ganti File (Opsional)</label>
                                            <input type="file" name="berkas" accept=".pdf,.jpg,.jpeg,.png" class="w-full rounded-xl border border-slate-300 bg-white px-2 py-1 text-xs text-slate-700 file:mr-2 file:rounded-lg file:border-0 file:bg-blue-50 file:px-2 file:py-0.5 file:text-[11px] file:font-semibold file:text-blue-700">
                                        </div>
                                        <div class="flex gap-1.5">
                                            <button type="submit" class="flex-1 rounded-xl bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                                Simpan
                                            </button>
                                            <button type="button" onclick="toggleSection('edit-berkas-{{ $berkas->id }}')" class="rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-500">Belum ada berkas yang diunggah.</p>
                @endif
            </section>
        @else
            <div class="space-y-3 rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center sm:p-8">
                <h2 class="text-base font-semibold text-slate-900 sm:text-lg">Belum Ada Data Pendaftaran PKL</h2>
                <p class="mx-auto max-w-md text-xs text-slate-600 sm:text-sm">
                    Silakan isi form pendaftaran PKL untuk memilih bidang tujuan dan periode pelaksanaan.
                </p>
                <div class="pt-1">
                    <a href="{{ route('peserta.pendaftaran.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700 sm:text-sm">
                        Daftar PKL Sekarang
                    </a>
                </div>
            </div>
        @endif
    </main>

    {{-- Modal Pratinjau Berkas (Gambar & PDF) --}}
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

            <div id="berkas-preview-body" class="flex flex-1 items-center justify-center overflow-auto bg-slate-100 p-3 sm:p-5">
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
        const tabStorageKey = 'siap_pkl_tab_' + window.location.pathname;
        const scrollStorageKey = 'siap_pkl_scroll_' + window.location.pathname;

        function dismissFlash(el) {
            if (!el || el.dataset.dismissed) return;
            el.dataset.dismissed = '1';
            el.classList.add('opacity-0', '-translate-y-1');
            setTimeout(() => el.remove(), 300);
        }

        function toggleSection(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.toggle('hidden');
            if (!el.classList.contains('hidden') && el.tagName === 'FORM') {
                el.classList.add('grid');
            } else if (el.classList.contains('hidden') && el.tagName === 'FORM') {
                el.classList.remove('grid');
            }
        }

        function switchTab(tab, persist = true) {
            const panelAnggota = document.getElementById('panel-anggota');
            const panelBerkas = document.getElementById('panel-berkas');
            if (!panelAnggota || !panelBerkas) return;

            const isAnggota = tab === 'anggota';
            panelAnggota.classList.toggle('hidden', !isAnggota);
            panelBerkas.classList.toggle('hidden', isAnggota);

            const btnAnggota = document.getElementById('tab-btn-anggota');
            const btnBerkas = document.getElementById('tab-btn-berkas');

            if (btnAnggota) {
                btnAnggota.className = isAnggota
                    ? 'flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition'
                    : 'flex items-center justify-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100';
            }

            if (btnBerkas) {
                btnBerkas.className = !isAnggota
                    ? 'flex items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition'
                    : 'flex items-center justify-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-100';
            }

            if (persist) {
                sessionStorage.setItem(tabStorageKey, tab);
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
            }
        });

        window.addEventListener('beforeunload', function () {
            sessionStorage.setItem(scrollStorageKey, String(window.scrollY));
        });

        window.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-flash-toast]').forEach((toast) => {
                setTimeout(() => dismissFlash(toast), 4500);
            });

            const savedTab = sessionStorage.getItem(tabStorageKey);
            if (savedTab === 'anggota' || savedTab === 'berkas') {
                switchTab(savedTab, false);
            }

            const savedY = sessionStorage.getItem(scrollStorageKey);
            if (savedY !== null) {
                const targetY = parseInt(savedY, 10);
                if (!Number.isNaN(targetY) && targetY > 0) {
                    requestAnimationFrame(function () {
                        window.scrollTo({ top: targetY, behavior: 'instant' });
                    });
                }
                sessionStorage.removeItem(scrollStorageKey);
            }
        });
    </script>
</body>
</html>