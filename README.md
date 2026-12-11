# SIAP PKL

**Sistem Informasi Administrasi dan Pendaftaran Praktik Kerja Lapangan**  
Dinas Perumahan dan Kawasan Permukiman Kota Samarinda (Disperkim).

SIAP PKL merupakan aplikasi berbasis web untuk membantu proses pendaftaran Praktik Kerja Lapangan (PKL). Peserta dapat melihat bidang yang tersedia, mengisi pengajuan, mengelola anggota kelompok, mengunggah berkas persyaratan, dan memantau status pengajuan. Petugas instansi dapat mengelola pengajuan, verifikasi berkas, bidang, dan kuota sesuai hak akses.

## Peran pengguna

- **Peserta** — masuk menggunakan akun Google, mengisi pendaftaran, mengelola anggota kelompok dan berkas, serta melihat status pengajuan.
- **Admin Instansi** — mengelola dan memeriksa pengajuan, memperbarui status penerimaan, memindahkan peserta antarbidang, serta memverifikasi berkas.
- **Super Admin** — memiliki akses administrasi tambahan untuk mengelola bidang dan akun internal serta melihat dashboard administrasi.

## Fitur aplikasi

- Login Google untuk peserta.
- Login internal menggunakan username dan password untuk Admin Instansi dan Super Admin.
- Pembatasan akses berdasarkan role pengguna.
- Melihat dan memilih bidang PKL.
- Mengisi data pendaftaran dan tanggal PKL.
- Menambahkan anggota kelompok.
- Mengunggah, memperbarui, dan menghapus berkas pendaftaran.
- Melihat dashboard peserta dan riwayat/status pengajuan.
- Pengelolaan status pendaftaran dan pemindahan peserta antarbidang.
- Verifikasi berkas peserta.
- Pengelolaan bidang dan akun internal oleh Super Admin.
- Pencatatan riwayat aktivitas administrasi melalui audit log dan riwayat akun.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL (atau database lain yang didukung dan dikonfigurasi pada Laravel)
- Laravel Socialite untuk autentikasi Google
- Blade
- Tailwind CSS
- Vite
- Node.js dan NPM
- Git dan GitHub

## Persyaratan

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau versi yang sesuai dengan `composer.json`.
- Composer.
- MySQL dan server database lokal, jika menggunakan MySQL.
- Node.js dan NPM.
- Git.

## Instalasi dan menjalankan aplikasi

### 1. Clone repository

```bash
git clone https://github.com/USERNAME/REPOSITORY.git
cd REPOSITORY
```

Ganti `USERNAME/REPOSITORY` dengan alamat repository GitHub project.

### 2. Instal dependensi PHP

```bash
composer install
```

### 3. Siapkan file environment

Salin `.env.example` menjadi `.env`.

Windows Command Prompt:

```cmd
copy .env.example .env
```

macOS/Linux/Git Bash:

```bash
cp .env.example .env
```

### 4. Konfigurasi database

Buat database dengan nama `siap_pkl` melalui MySQL, kemudian sesuaikan konfigurasi database di file `.env`.

Contoh konfigurasi MySQL untuk server lokal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siap_pkl
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi MySQL di komputer masing-masing.

### 5. Buat application key

```bash
php artisan key:generate
```

### 6. Konfigurasi Google OAuth

Login Google peserta menggunakan Laravel Socialite. Buat kredensial OAuth pada Google Cloud Console, lalu isi nilai berikut di file `.env`:

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

Pastikan alamat callback tersebut juga didaftarkan pada konfigurasi OAuth Google. Jangan memasukkan Client ID rahasia, Client Secret, atau kredensial lain ke repository publik.

### 7. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Perintah tersebut membuat tabel database dan menjalankan data awal aplikasi. Tinjau konfigurasi seeder dan akun internal sebelum menggunakan aplikasi di lingkungan selain pengembangan lokal.

### 8. Buat symbolic link untuk berkas unggahan

```bash
php artisan storage:link
```

### 9. Instal dan build aset frontend

```bash
npm install
npm run build
```

### 10. Jalankan aplikasi

```bash
php artisan serve
```

Buka alamat berikut pada browser:

```text
http://127.0.0.1:8000
```

Untuk pengembangan frontend, jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

## Struktur direktori utama

| Direktori / file | Keterangan |
|---|---|
| `app/Models` | Model dan relasi data aplikasi. |
| `app/Http/Controllers` | Logika proses aplikasi. |
| `app/Http/Middleware` | Middleware, termasuk pemeriksaan role. |
| `resources/views` | Tampilan halaman berbasis Blade. |
| `routes/web.php` | Definisi route aplikasi. |
| `database/migrations` | Struktur tabel database. |
| `database/seeders` | Data awal aplikasi. |
| `config` | Konfigurasi aplikasi dan layanan. |
| `public` | Aset publik dan entry point aplikasi. |

## Keamanan konfigurasi

- Jangan mengunggah file `.env` ke GitHub.
- Jangan mengunggah password, API key, OAuth Client Secret, token, atau data pribadi peserta.
- Gunakan `.env.example` sebagai contoh konfigurasi tanpa nilai rahasia.
- Jangan menggunakan kredensial pengembangan pada server publik.
- Pastikan akun internal dan konfigurasi autentikasi sudah ditinjau sebelum aplikasi digunakan di lingkungan produksi.

## Batasan aplikasi

Aplikasi ini berfokus pada proses pendaftaran sampai penerimaan PKL di Disperkim Kota Samarinda. Fitur absensi, jurnal harian, penilaian, pembayaran, dan administrasi internal lain di luar proses pendaftaran tidak termasuk dalam cakupan project.

---

**SIAP PKL — Dinas Perumahan dan Kawasan Permukiman Kota Samarinda**