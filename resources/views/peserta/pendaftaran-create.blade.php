<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Form Pendaftaran PKL' }} — SIAP PKL</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        .flatpickr-calendar {
            font-size: 12px;
        }
        .flatpickr-day {
            height: 30px;
            line-height: 30px;
            max-width: 30px;
        }
    </style>
</head>
<body style="font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;" class="min-h-screen bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    <nav class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('peserta.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-xs font-semibold text-white shadow-sm">
                        PKL
                    </span>
                    <div>
                        <span class="block text-sm font-semibold tracking-tight text-slate-900">SIAP PKL</span>
                        <span class="block text-[11px] text-slate-500">Disperkim Kota Samarinda</span>
                    </div>
                </a>
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 border border-blue-200/70">
                    {{ $user->role }}
                </span>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('peserta.dashboard') }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    &larr; Kembali
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    @if ($errors->any())
        <div class="pointer-events-none fixed top-20 left-1/2 z-50 w-[calc(100%-2rem)] max-w-xl -translate-x-1/2">
            <div role="alert" id="create-error-toast" class="pointer-events-auto flex items-start justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50/95 px-4 py-3 text-xs text-rose-800 shadow-lg backdrop-blur-xs transition-all duration-300 sm:text-sm">
                <div class="space-y-1">
                    <p class="font-semibold">Periksa kembali isian form kamu:</p>
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" onclick="dismissCreateAlert()" aria-label="Tutup alert" class="shrink-0 rounded-lg px-1.5 py-0.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                    &times;
                </button>
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 space-y-6">
            <div class="border-b border-slate-100 pb-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-[11px] font-medium text-blue-700">
                    Formulir Pengajuan Peserta
                </span>
                <h1 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ $title ?? 'Form Pendaftaran PKL' }}</h1>
                <p class="mt-1 text-sm font-normal text-slate-600">
                    Lengkapi data diri, bidang tujuan, dan periode pelaksanaan PKL untuk <span class="font-semibold text-slate-900">{{ $user->name }}</span>.
                </p>
            </div>

            <form method="POST" action="{{ route('peserta.pendaftaran.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="asal_sekolah_kampus" class="mb-1.5 block text-xs font-medium text-slate-700">
                        Asal Sekolah / Kampus
                    </label>
                    <input
                        type="text"
                        id="asal_sekolah_kampus"
                        name="asal_sekolah_kampus"
                        value="{{ old('asal_sekolah_kampus') }}"
                        required
                        placeholder="Contoh: SMK Negeri 7 Samarinda"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                    >
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="jurusan" class="mb-1.5 block text-xs font-medium text-slate-700">
                            Jurusan
                        </label>
                        <input
                            type="text"
                            id="jurusan"
                            name="jurusan"
                            value="{{ old('jurusan') }}"
                            required
                            placeholder="Contoh: Pengembangan Perangkat Lunak dan Gim"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="no_hp" class="mb-1.5 block text-xs font-medium text-slate-700">
                            Nomor HP / WhatsApp
                        </label>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                            required
                            placeholder="Contoh: 081234567890"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="bidang_id" class="mb-1.5 block text-xs font-medium text-slate-700">
                        Bidang Tujuan di Disperkim
                    </label>
                    <select
                        id="bidang_id"
                        name="bidang_id"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                    >
                        <option value="">-- Pilih Bidang --</option>
                        @foreach ($bidangs as $bidang)
                            <option value="{{ $bidang->id }}" @selected(old('bidang_id') == $bidang->id) @disabled($bidang->sisa_kuota < 1)>
                                {{ $bidang->nama_bidang }} (Sisa Kuota: {{ $bidang->sisa_kuota }}/{{ $bidang->kuota }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="tanggal_mulai" class="mb-1.5 block text-xs font-medium text-slate-700">
                            Tanggal Mulai (Minimal Hari Ini)
                        </label>
                        <input
                            type="text"
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            value="{{ old('tanggal_mulai') }}"
                            required
                            placeholder="Pilih tanggal mulai"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="tanggal_selesai" class="mb-1.5 block text-xs font-medium text-slate-700">
                            Tanggal Selesai (Maks. 6 Bulan)
                        </label>
                        <input
                            type="text"
                            id="tanggal_selesai"
                            name="tanggal_selesai"
                            value="{{ old('tanggal_selesai') }}"
                            required
                            placeholder="Pilih tanggal selesai"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-600">
                    <span>Estimasi durasi periode PKL:</span>
                    <span id="durasi-preview" class="font-semibold text-slate-900">Pilih tanggal mulai &amp; selesai</span>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('peserta.dashboard') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:ring-2 focus:ring-blue-600/30 focus:outline-none">
                        Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function dismissCreateAlert() {
            const el = document.getElementById('create-error-toast');
            if (!el) return;
            el.classList.add('opacity-0', '-translate-y-1');
            setTimeout(() => el.remove(), 300);
        }

        function updateDurasiPreview() {
            const startInput = document.getElementById('tanggal_mulai');
            const endInput = document.getElementById('tanggal_selesai');
            const previewEl = document.getElementById('durasi-preview');
            if (!startInput || !endInput || !previewEl) return;

            if (!startInput.value || !endInput.value) {
                previewEl.textContent = 'Pilih tanggal mulai & selesai';
                return;
            }

            const [sy, sm, sd] = startInput.value.split('-').map(Number);
            const [ey, em, ed] = endInput.value.split('-').map(Number);
            const startUtc = Date.UTC(sy, sm - 1, sd);
            const endUtc = Date.UTC(ey, em - 1, ed);

            if (endUtc < startUtc) {
                previewEl.textContent = 'Tanggal selesai sebelum tanggal mulai';
                return;
            }

            const totalDays = Math.floor((endUtc - startUtc) / 86400000) + 1;

            let months = (ey - sy) * 12 + (em - sm);
            let anchor = new Date(Date.UTC(sy, sm - 1 + months, sd));
            const endDate = new Date(Date.UTC(ey, em - 1, ed));

            if (anchor > endDate) {
                months -= 1;
                anchor = new Date(Date.UTC(sy, sm - 1 + months, sd));
            }

            const extraDays = Math.floor((endDate - anchor) / 86400000);

            const parts = [];
            if (months > 0) parts.push(months + ' bulan');
            if (extraDays > 0) parts.push(extraDays + ' hari');

            const breakdown = parts.length > 0 ? parts.join(' ') : '1 hari';
            previewEl.textContent = `${breakdown} (${totalDays} hari)`;
        }

        window.addEventListener('DOMContentLoaded', function () {
            const startEl = document.getElementById('tanggal_mulai');
            const endEl = document.getElementById('tanggal_selesai');
            if (!startEl || !endEl || typeof flatpickr === 'undefined') return;

            function addMonthsDateString(dateStr, months) {
                const parts = dateStr.split('-').map(Number);
                if (parts.length !== 3) return null;
                const d = new Date(parts[0], parts[1] - 1 + months, parts[2]);
                const yyyy = d.getFullYear();
                const mm = String(d.getMonth() + 1).padStart(2, '0');
                const dd = String(d.getDate()).padStart(2, '0');
                return `${yyyy}-${mm}-${dd}`;
            }

            const endPicker = flatpickr(endEl, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd M Y',
                minDate: startEl.value || 'today',
                maxDate: startEl.value ? addMonthsDateString(startEl.value, 6) : null,
                onChange: function () {
                    updateDurasiPreview();
                }
            });

            flatpickr(startEl, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd M Y',
                minDate: 'today',
                onChange: function (selectedDates, dateStr) {
                    if (dateStr) {
                        const maxEndStr = addMonthsDateString(dateStr, 6);
                        endPicker.set('minDate', dateStr);
                        endPicker.set('maxDate', maxEndStr);

                        if (endPicker.selectedDates[0]) {
                            const currentEndStr = endPicker.formatDate(endPicker.selectedDates[0], 'Y-m-d');
                            if (currentEndStr < dateStr) {
                                endPicker.setDate(dateStr, true);
                            } else if (maxEndStr && currentEndStr > maxEndStr) {
                                endPicker.setDate(maxEndStr, true);
                            }
                        }
                    } else {
                        endPicker.set('minDate', 'today');
                        endPicker.set('maxDate', null);
                    }
                    updateDurasiPreview();
                }
            });

            updateDurasiPreview();
        });
    </script>
</body>
</html>