<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Form Pendaftaran PKL' }} - SIAP PKL</title>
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

            <div class="flex items-center gap-3">
                <a href="{{ route('peserta.dashboard') }}" class="text-sm font-medium px-3.5 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                    Kembali
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium px-3.5 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $title ?? 'Form Pendaftaran PKL' }}</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Lengkapi data diri, bidang tujuan, dan periode pelaksanaan PKL untuk <span class="font-semibold text-slate-900">{{ $user->name }}</span>.
                </p>
            </div>

            @if ($errors->any())
                <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm space-y-1">
                    <p class="font-semibold">Periksa kembali isian form kamu:</p>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('peserta.pendaftaran.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="asal_sekolah_kampus" class="block text-sm font-medium text-slate-700 mb-1">
                        Asal Sekolah / Kampus
                    </label>
                    <input
                        type="text"
                        id="asal_sekolah_kampus"
                        name="asal_sekolah_kampus"
                        value="{{ old('asal_sekolah_kampus') }}"
                        required
                        placeholder="Contoh: SMK Negeri 7 Samarinda"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="jurusan" class="block text-sm font-medium text-slate-700 mb-1">
                            Jurusan
                        </label>
                        <input
                            type="text"
                            id="jurusan"
                            name="jurusan"
                            value="{{ old('jurusan') }}"
                            required
                            placeholder="Contoh: Pengembangan Perangkat Lunak dan Gim"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1">
                            Nomor HP / WhatsApp
                        </label>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            required
                            placeholder="Contoh: 081234567890"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="bidang_id" class="block text-sm font-medium text-slate-700 mb-1">
                        Bidang Tujuan
                    </label>
                    <select
                        id="bidang_id"
                        name="bidang_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 bg-white focus:border-blue-500 focus:outline-none"
                    >
                        <option value="">-- Pilih Bidang --</option>
                        @foreach ($bidangs as $bidang)
                            <option value="{{ $bidang->id }}" @selected(old('bidang_id') == $bidang->id)>
                                {{ $bidang->nama_bidang }} (Kuota: {{ $bidang->kuota }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-slate-700 mb-1">
                            Tanggal Mulai
                        </label>
                        <input
                            type="date"
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            value="{{ old('tanggal_mulai') }}"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="tanggal_selesai" class="block text-sm font-medium text-slate-700 mb-1">
                            Tanggal Selesai
                        </label>
                        <input
                            type="date"
                            id="tanggal_selesai"
                            name="tanggal_selesai"
                            value="{{ old('tanggal_selesai') }}"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('peserta.dashboard') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 transition">
                        Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>