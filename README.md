# SIAP PKL

Aplikasi web **SIAP PKL** untuk mendukung proses pengajuan Praktik Kerja Lapangan (PKL) di **Dinas Perumahan dan Kawasan Permukiman (Disperkim) Kota Samarinda**. Aplikasi ini menyediakan alur pendaftaran peserta, pengelolaan bidang dan kuota, pemeriksaan berkas, serta pemantauan status pengajuan berdasarkan hak akses pengguna.

## Fitur Utama

### Peserta
- Masuk menggunakan akun Google.
- Melihat dashboard dan status pengajuan PKL.
- Mengisi dan memperbarui data pengajuan, termasuk asal sekolah/kampus, jurusan, nomor HP, bidang tujuan, serta periode PKL.
- Menambahkan, memperbarui, dan menghapus anggota kelompok.
- Mengunggah, memperbarui, dan menghapus berkas persyaratan selama pengajuan masih dapat diubah.
- Melihat hasil pemeriksaan berkas dan status pengajuan.

### Admin Instansi
- Melihat daftar pengajuan peserta dan ringkasan status pengajuan.
- Memeriksa berkas peserta dan memberikan status verifikasi.
- Mengubah status pengajuan menjadi menunggu, diterima, atau ditolak.
- Memindahkan pengajuan ke bidang lain sesuai ketersediaan kuota.
- Melihat informasi bidang dan penggunaan kuota.

### Super Admin
- Melihat ringkasan data bidang dan pendaftaran.
- Mengelola akun internal dan peran pengguna.
- Menambah, mengubah, dan menghapus bidang PKL.
- Mengatur kuota serta status aktif bidang.
- Melihat riwayat aktivitas/audit log yang tersedia pada dashboard.

## Hak Akses Pengguna

| Peran | Hak akses utama |
|---|---|
| `peserta` | Mengelola pengajuan PKL miliknya, anggota kelompok, dan berkas persyaratan. |
| `admin_instansi` | Memeriksa pengajuan, memverifikasi berkas, mengubah status, dan mengelola penempatan bidang melalui dashboard admin. |
| `super_admin` | Mengelola akun internal, bidang PKL, kuota, serta melakukan fungsi administrasi pengajuan yang diberikan aplikasi. |

Akses halaman dibatasi menggunakan middleware `role` dan status akun aktif (`is_active`).

## Teknologi

- **PHP** ^8.3
- **Laravel** ^13.17
- **Laravel Socialite** ^5.33 untuk autentikasi Google
- **SQLite** sebagai konfigurasi database bawaan pada `.env.example` (dapat disesuaikan)
- **Vite** untuk proses aset frontend
- **Tailwind CSS** ^4
- **Node.js dan npm** untuk dependensi frontend

## Persyaratan

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau versi yang sesuai dengan persyaratan project.
- Composer.
- Node.js dan npm.
- Ekstensi PHP yang dibutuhkan Laravel dan driver database yang dipilih.

## Instalasi dan Menjalankan Project

### 1. Clone repository

```bash
git clone <URL-REPOSITORY>
cd siap-pkl
```

Jika project diperoleh dalam bentuk ZIP, ekstrak ZIP lalu buka terminal pada folder project.

### 2. Instal dependensi PHP

```bash
composer install
```

### 3. Siapkan file environment

Salin `.env.example` menjadi `.env`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

### 4. Atur database

Konfigurasi bawaan `.env.example` menggunakan SQLite (`DB_CONNECTION=sqlite`). Buat file database jika belum tersedia:

Windows PowerShell:

```powershell
New-Item -ItemType File -Force database/database.sqlite
```

Linux/macOS:

```bash
touch database/database.sqlite
```

Jika menggunakan MySQL atau database lain, ubah konfigurasi `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env` sesuai pengaturan database lokal.

### 5. Buat application key

```bash
php artisan key:generate
```

### 6. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Seeder bawaan membuat dua akun internal awal berikut. **Ganti password setelah login pertama dan jangan gunakan kredensial contoh ini pada server publik.**

| Peran | Username | Password awal |
|---|---|---|
| Super Admin | `superadmin` | `password123` |
| Admin Instansi | `admin` | `password123` |

### 7. Buat symbolic link untuk berkas unggahan

```bash
php artisan storage:link
```

Berkas pendaftaran disimpan pada disk `public` di direktori `storage/app/public/berkas-pendaftaran`.

### 8. Instal dependensi frontend dan build aset

```bash
npm install
npm run build
```

### 9. Jalankan aplikasi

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

## Konfigurasi Login Google

Fitur login peserta menggunakan Google OAuth melalui Laravel Socialite. Untuk mengaktifkannya:

1. Siapkan OAuth Client ID dan Client Secret dari Google Cloud Console.
2. Tambahkan konfigurasi berikut ke file `.env`:

```env
GOOGLE_CLIENT_ID=isi_client_id
GOOGLE_CLIENT_SECRET=isi_client_secret
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

3. Pastikan alamat callback yang didaftarkan di Google Cloud Console sama dengan `GOOGLE_REDIRECT_URI`.
4. Bersihkan cache konfigurasi setelah mengubah `.env`:

```bash
php artisan config:clear
```

Akun Google yang belum terdaftar akan dibuat sebagai pengguna dengan peran `peserta` oleh alur callback aplikasi. Pastikan konfigurasi OAuth dan kebijakan akun disesuaikan sebelum aplikasi dipublikasikan.

## Struktur Direktori Penting

```text
siap-pkl/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Logika autentikasi, peserta, admin, dan super admin
│   │   └── Middleware/        # Pemeriksaan hak akses berdasarkan peran
│   └── Models/                # Model User, Pendaftaran, Bidang, Berkas, dan lainnya
├── bootstrap/                 # Bootstrap aplikasi dan pendaftaran middleware
├── config/                    # Konfigurasi aplikasi dan layanan pihak ketiga
├── database/
│   ├── migrations/            # Struktur tabel database
│   └── seeders/               # Data awal aplikasi
├── public/                    # Entry point dan aset publik
├── resources/
│   ├── css/                   # Sumber stylesheet
│   ├── js/                    # Sumber JavaScript
│   └── views/                 # Tampilan Blade
├── routes/
│   └── web.php                # Definisi route aplikasi
├── storage/                   # Penyimpanan file dan log aplikasi
├── .env.example               # Contoh konfigurasi environment
├── artisan
├── composer.json
└── package.json
```

## Tabel Database Utama

| Tabel | Keterangan |
|---|---|
| `users` | Data akun, username/email, peran, dan status aktif. |
| `bidangs` | Data bidang PKL, deskripsi, kuota, dan status aktif. |
| `pendaftarans` | Data pengajuan PKL peserta dan status pengajuan. |
| `anggota_kelompoks` | Data anggota kelompok pada pengajuan peserta. |
| `berkas_pendaftarans` | Data file persyaratan dan status verifikasinya. |
| `admin_histories` | Riwayat tindakan administrasi akun. |
| `audit_logs` | Catatan aktivitas pengguna pada aplikasi. |

## Perintah Artisan yang Berguna

```bash
# Melihat daftar route
php artisan route:list

# Menjalankan migration
php artisan migrate

# Menjalankan seeder
php artisan db:seed

# Menghapus cache konfigurasi
php artisan config:clear

# Menghapus cache aplikasi
php artisan cache:clear
```

> **Perhatian:** `php artisan migrate:fresh --seed` akan menghapus seluruh tabel beserta data yang ada, lalu membuat ulang database. Gunakan hanya pada lingkungan pengembangan jika memang ingin mengulang database dari awal.

## Catatan Keamanan

- Jangan mengunggah file `.env` ke repository publik.
- Jangan membagikan `APP_KEY`, kredensial database, Google Client Secret, atau password akun.
- Pastikan `.env` tercantum dalam `.gitignore`.
- Ganti password akun bawaan secepatnya dan gunakan akun dengan hak akses seperlunya.
- Atur `APP_DEBUG=false` pada lingkungan produksi.
- Pastikan direktori penyimpanan berkas dan izin akses server dikonfigurasi dengan benar.

## Status Pengembangan

README ini disusun berdasarkan struktur kode, route, model, migration, seeder, dan konfigurasi yang terdapat pada arsip project yang diperiksa. Fitur yang dijelaskan adalah fitur yang tampak dari implementasi saat pemeriksaan; README ini bukan pernyataan bahwa seluruh skenario aplikasi telah melalui pengujian otomatis atau uji keamanan.