# InventarisApp — Sistem Manajemen Inventaris Gudang

Aplikasi web manajemen inventaris barang berbasis **PHP 8.5 murni** dengan arsitektur **Modular MVC**, keamanan sesi & RBAC berstandar produksi menggunakan **Tailwind CSS v4**. Dirancang tanpa ketergantungan framework berat maupun runtime Node.js (*zero-dependency overhead*) sehingga ringan.

---

## Fitur Utama

### 1. Keamanan & Kontrol Akses Berbasis Peran (RBAC)
* **Autentikasi Session Ketat:** Proteksi *Session Fixation* (`session_regenerate_id`), cookie `HttpOnly` & `SameSite=Strict`, serta hashing password menggunakan `PASSWORD_BCRYPT` (`cost: 12`).
* **Proteksi CSRF & XSS:** Validasi token CSRF (`hash_equals`) pada setiap mutasi data (`POST`) dan *output escaping* terpusat (`View::escape`).
* **3 Tingkat Hak Akses:**
  * `superadmin`: Akses penuh ke seluruh modul, manajemen pengguna, dan *backup* database SQL.
  * `admin`: Kelola master kategori, data barang, impor CSV, *stock opname*, laporan, dan cetak dokumen.
  * `user` (Staff): Monitoring stok barang, pencatatan transaksi stok masuk/keluar, cetak bukti transaksi, dan pengaturan profil mandiri.

### 2. Operasional Inventaris & Audit Trail
* **Master Kategori & Barang:** Manajemen SKU barang terhubung dengan kategori, lokasi rak, batas stok minimum, harga satuan, filter pencarian, serta *pagination* dinamis.
* **Impor Massal CSV (*Bulk Import*):** Unggah ratusan data barang sekaligus dengan validasi atomik (*all-or-nothing*), deteksi pemisah otomatis (`;` / `,`), dan template CSV siap pakai.
* **Transaksi Stok Atomik:** Pencatatan barang masuk dan keluar menggunakan `PDO::beginTransaction()` dan *Pessimistic Locking* (`SELECT ... FOR UPDATE`) untuk mencegah *race condition* atau stok minus.
* **Stock Opname (*Stock Adjustment*):** Penyelarasan stok sistem dengan hitung fisik gudang yang tercatat otomatis sebagai mutasi penyesuaian (`OPN-...`) di buku besar.

### 3. Analitik, Pelaporan & Utilitas
* **Dashboard Real-Time:** Ringkasan total SKU, unit fisik, estimasi valuasi aset, peringatan stok menipis, serta grafik tren mutasi 6 bulan terakhir (Chart.js).
* **Laporan & Ekspor:** Filter mutasi berdasarkan rentang tanggal, ekspor **CSV** kompatibel Excel (`UTF-8 BOM` + `sep=;`), serta tampilan cetak **PDF / A4 Print-Friendly** untuk laporan mutasi dan bukti serah terima barang.
* **Backup Database SQL Instan:** Generator *dump* `.sql` murni via PHP PDO (*streaming batched inserts*) tanpa bergantung pada CLI `mysqldump`.

---

## Spesifikasi Teknis & Struktur Direktori

* **Backend:** PHP `^8.5` (`declare(strict_types=1)`, PSR-4 Autoloading via Composer)
* **Database:** MySQL 8.0+ / MariaDB 10.6+ (InnoDB, `utf8mb4_unicode_ci`)
* **Frontend:** Tailwind CSS v4 (Standalone CLI) & Chart.js

```text
inventaris-app/
├── app/
│   ├── Config/             # Konfigurasi aplikasi & kredensial database
│   ├── Core/               # Engine inti (Router, Controller, Database, Auth, Csrf, Session, Paginator, ErrorHandler)
│   └── Modules/            # Pemisahan domain bisnis Modular MVC
│       ├── Auth/           # Login & autentikasi sesi
│       ├── Barang/         # CRUD master barang & impor massal CSV
│       ├── Dashboard/      # Ringkasan metrik real-time & grafik tren
│       ├── Kategori/       # CRUD master kategori barang
│       ├── Laporan/        # Laporan mutasi, ekspor CSV & cetak A4
│       ├── Profile/        # Pengaturan profil & ubah password mandiri
│       ├── Transaksi/      # Stok masuk/keluar, stock opname & cetak bukti
│       └── Users/          # Manajemen pengguna & backup database SQL (Superadmin)
├── database/
│   └── schema.sql          # Skema tabel & seeder akun awal
├── public/                 # Document root aplikasi (index.php, .htaccess, assets)
├── resources/
│   ├── css/                # Sumber konfigurasi Tailwind CSS v4 (input.css)
│   └── views/              # Master layout (main, auth, print), partials & halaman error HTTP
└── composer.json
```

## Panduan Instalasi & Menjalankan Proyek

Karena proyek ini mengabaikan file hasil kompilasi (`vendor/` dan `public/assets/css/app.css`) di dalam Git, ikuti langkah berikut setelah melakukan *clone*:

### 1. Clone & Instalasi Dependensi PHP
```bash
git clone <url-repositori-anda> inventaris-app
cd inventaris-app
composer install
```

### 2. Konfigurasi Database
1. Buat database baru di MySQL/MariaDB (misalnya: `inventaris_db`).
2. Impor struktur tabel dan akun awal dari file `database/schema.sql`.
3. Sesuaikan kredensial database pada file konfigurasi di dalam folder `app/Config/`.

### 3. Build Asset CSS (Tailwind v4)
Jalankan perintah berikut menggunakan `npx` untuk menghasilkan file `/public/assets/css/app.css`:

```bash
# Untuk mode pengembangan (Auto-compile saat ada perubahan)
npx @tailwindcss/cli -i ./resources/css/input.css -o ./public/assets/css/app.css --watch

# Untuk sekali build (Produksi / Minified)
npx @tailwindcss/cli -i ./resources/css/input.css -o ./public/assets/css/app.css --minify
```
*(Catatan: Jika Anda menggunakan `npx tailwindcss ...` tanpa `@tailwindcss/cli` dan berjalan lancar, silakan gunakan perintah tersebut sesuai yang terpasang di `package.json` Anda).*

### 4. Jalankan Aplikasi
Arahkan *Document Root* web server (Apache/Nginx/Laragon) ke folder `public/`, lalu akses melalui browser.

---

## Akun Default (Seeder Awal)

Setelah mengimpor `database/schema.sql`, gunakan kredensial bawaan berikut untuk masuk pertama kali:

| Role | Email / Username | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Superadmin** | `superadmin@example.com` | `Password123!` | Akses penuh + Manajemen User & Backup DB |
| **Admin** | `admin@example.com` | `Password123!` | Kelola Barang, Kategori, Opname & Laporan |
| **User (Staff)** | `staff@example.com` | `Password123!` | Monitoring stok & Transaksi masuk/keluar |