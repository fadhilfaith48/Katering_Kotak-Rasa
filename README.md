<p align="center">
  <img src="public/images/logo-kotakrasa.png" width="96" alt="Logo KotakRasa">
</p>

<h1 align="center">KotakRasa</h1>

<p align="center">
  Aplikasi Pencatatan Pesanan dan Keuangan Usaha Katering
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Blade-Template-F55247?logo=laravel&logoColor=white" alt="Blade">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/PWA-Installable-5A0FC8?logo=pwa&logoColor=white" alt="PWA">
  <img src="https://img.shields.io/badge/license-MIT-green.svg" alt="MIT License">
</p>

**KotakRasa** adalah aplikasi web untuk mencatat pesanan, pembayaran, pengeluaran, jadwal, dan laporan keuangan usaha katering. Dibuat untuk membantu operasional katering Ibu Dika di Banjarsari, Madiun, menggantikan pencatatan manual di kertas.

Aplikasi ini dibangun sebagai tugas PKL jurusan Rekayasa Perangkat Lunak, mulai dari prototipe antarmuka sampai aplikasi Laravel yang berjalan end-to-end.

---

## Latar Belakang

Pengerjaan proyek dibagi menjadi dua bagian:

- **Prototipe antarmuka** — desain dan tampilan awal dibuat di Figma, lalu dibangun sebagai aplikasi React 19 + Vite di folder `Figma Desain/`. Hasil build satu file disalin ke `index.html` dan folder `kotakrasa-html/` untuk pratinjau tanpa server.
- **Aplikasi utama** — versi yang dipakai sehari-hari dibangun ulang dengan **Laravel 12 + Blade + Tailwind CSS v4 + PostgreSQL**. Semua data tersimpan di database, hak akses dijaga di server, dan laporan dihitung dari transaksi asli.

Seluruh warna, tipografi, dan komponen mengikuti token visual KotakRasa di `resources/css/app.css`. Tidak ada warna baru per halaman.

---

## Fitur

### Autentikasi & hak akses

- Login dan logout dengan sesi Laravel; kata sandi selalu di-hash.
- Dua role: **Pemilik** (akses penuh) dan **Pencatat** (operasional tanpa data keuangan).
- Pembatasan role dipaksa di server lewat middleware dan FormRequest, bukan hanya menyembunyikan tombol.
- Login dibatasi 6 percobaan per menit.

### F1 — Pencatatan pesanan

- Pilih pelanggan yang sudah ada atau buat pelanggan baru langsung dari form.
- Jalur pesanan: langsung atau WhatsApp.
- Tanggal pesan, tanggal acara, catatan khusus, dan banyak item menu dalam satu pesanan.
- Item mendukung menu **box** dan **snack**, jumlah, harga satuan, serta subtotal.
- Total pesanan dihitung ulang di server; angka total dari browser tidak dipercaya.
- Nomor pesanan otomatis dengan format `PSN-000123`.
- Daftar pesanan dengan pencarian nama pelanggan/nomor, filter status, dan pagination.
- Pesanan hanya bisa dihapus permanen jika belum memiliki pembayaran.

### F2 — Pembayaran, DP, dan DP hangus

- Pembayaran **DP** dan **pelunasan** dengan validasi agar nominal tidak melebihi sisa tagihan.
- Status bayar otomatis: `belum_bayar`, `dp`, atau `lunas`.
- Pesanan batal tidak bisa menerima pembayaran baru.
- Pembatalan pesanan hanya oleh Pemilik, dengan konfirmasi sebelum diproses.
- Jika dibatalkan pada H-1, seluruh DP berubah menjadi **DP hangus**. DP hangus tetap dihitung sebagai pemasukan di laporan, tetapi tidak mengurangi sisa tagihan dan tidak masuk omzet dashboard.
- Ubah/hapus pembayaran hanya untuk Pemilik; DP hangus yang dibuat sistem tidak bisa diubah manual.

### F3 — Pencatatan pengeluaran

- CRUD pengeluaran: tanggal, kategori, keterangan, dan nominal.
- Enam kategori awal: Bahan, Kemasan, Gas/Listrik, Ongkos antar, Gaji/Bantuan, dan Lainnya.
- Filter per bulan atau semua bulan.
- Pemilik dan Pencatat boleh melihat dan menambah; ubah/hapus hanya Pemilik.
- Total pengeluaran hanya ditampilkan untuk Pemilik.

### F4 — Jadwal pesanan

- Daftar pesanan dikelompokkan berdasarkan tanggal acara.
- Filter hari ini, minggu ini, semua, atau tanggal tertentu.
- Rekap jumlah pesanan, box, dan snack per tanggal.
- Pesanan batal tetap tampil dengan gaya khusus, tetapi tidak dihitung dalam rekap.

### F5 — Laporan keuangan bulanan

- Filter bulan dengan format `YYYY-MM`; bulan tidak valid otomatis kembali ke bulan berjalan.
- Pemasukan dihitung dari pembayaran `dp`, `pelunasan`, dan `dp_hangus` berdasarkan tanggal bayar.
- Pengeluaran dikelompokkan per kategori; total diambil dari rincian agar angkanya konsisten.
- Laba bersih = pemasukan − pengeluaran. Jika negatif, tampil sebagai **Rugi**.
- Daftar tagihan belum lunas dari semua bulan, tidak dibatasi bulan laporan.
- **Ekspor Excel** (`.xlsx`) dengan sheet Ringkasan, Pengeluaran, dan Tagihan.
- **Ekspor PDF** A4 dengan angka yang sama seperti halaman laporan.
- **Ringkasan AI** bulanan memakai Gemini 3.5 Flash-Lite. Hanya angka agregat yang dikirim; nama pelanggan, nomor telepon, nomor pesanan, alamat, dan catatan tidak pernah dikirim. Jika API key kosong atau gagal, laporan tetap berjalan normal.

### Dashboard

- Sapaan sesuai waktu, ringkasan operasional, dan pesanan yang perlu disiapkan hari ini/besok.
- Omzet bulan ini hanya terlihat oleh Pemilik.
- Jumlah box dan snack aktif dihitung terpisah.
- Aksi cepat untuk membuat pesanan dan mencatat pengeluaran.

### PWA & responsif

- Dapat dipasang sebagai aplikasi (installable) di browser pendukung.
- Service worker hanya menyimpan aset statis dan halaman offline; data aplikasi tidak di-cache.
- Tampilan mobile-first: navigasi bawah, tombol besar, input 16px agar tidak auto-zoom di iPhone.
- Di layar besar muncul sidebar, konten melebar, dan tabel tetap nyaman dibaca.
- Mendukung `safe-area-inset` untuk perangkat dengan notch.

---

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Tampilan | Blade, Tailwind CSS v4, Vite 7 |
| Database | PostgreSQL (aplikasi), SQLite in-memory (pengujian) |
| Autentikasi | Sesi Laravel + middleware role |
| Ekspor laporan | `maatwebsite/excel`, `barryvdh/laravel-dompdf` |
| Ringkasan AI | Gemini 3.5 Flash-Lite lewat HTTP client Laravel |
| PWA | Web App Manifest + service worker |
| Pengujian | PHPUnit 11 |
| Prototipe | React 19, TypeScript, Vite, Tailwind CSS v4 |
| Tools | Laragon, Composer, npm |

---

## Struktur Proyek

```text
Katering/
├── app/
│   ├── Exports/                    # export Excel laporan bulanan
│   ├── Http/
│   │   ├── Controllers/            # auth, dashboard, pesanan, pembayaran, pengeluaran, jadwal, laporan
│   │   ├── Middleware/             # RoleMiddleware
│   │   └── Requests/               # validasi form
│   ├── Models/                     # User, Pelanggan, Menu, Pesanan, Pembayaran, Pengeluaran
│   └── Services/                   # PesananService, LaporanService, RingkasanAiService
├── config/                         # konfigurasi Laravel + services.ai
├── database/
│   ├── migrations/                 # struktur tabel
│   ├── seeders/                    # data demo + transaksi contoh
│   └── factories/
├── docs/                           # PRD, desain, ERD, matriks role, panduan
├── public/                         # aset publik, ikon PWA, service worker
├── resources/
│   ├── css/app.css                 # token visual KotakRasa
│   ├── js/app.js                   # PWA + interaksi kecil
│   └── views/                      # Blade: auth, dashboard, pesanan, pengeluaran, jadwal, laporan
├── routes/web.php                  # seluruh route aplikasi
├── tests/Feature/                  # tes fitur dan hak akses
├── tests/Unit/
├── Figma Desain/                   # prototipe React + Vite
├── kotakrasa-html/                 # hasil build prototipe statis
├── index.html                      # pratinjau build prototipe
├── composer.json
├── package.json
├── LICENSE
└── README.md
```

---

## Cara Menjalankan

### Prasyarat

- PHP 8.2+ dan Composer
- Node.js 20+ dan npm
- PostgreSQL
- Laragon (opsional)

### 1. Pasang dependency

```bash
composer install
npm install
```

### 2. Siapkan environment

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=kotakrasa
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

Buat database `kotakrasa` lewat pgAdmin, Laragon, atau:

```bash
createdb kotakrasa
```

### 3. Migrasi dan data awal

```bash
php artisan migrate
php artisan db:seed
```

Seeder utama bersifat idempotent dan mengisi akun, kategori pengeluaran, menu contoh, serta pelanggan contoh.

Opsional, untuk data transaksi demo:

```bash
php artisan db:seed --class=DemoTransaksiSeeder
```

### 4. Build aset dan jalankan

```bash
npm run build
php artisan serve --host=0.0.0.0 --port=8000
```

Buka `http://127.0.0.1:8000`.

Untuk membuka dari HP di Wi-Fi yang sama, gunakan alamat IP komputer, misalnya `http://192.168.1.213:8000`.

### Mode development

```bash
composer dev
```

Perintah ini menjalankan server Laravel, queue listener, log viewer, dan Vite sekaligus.

### Ringkasan AI (opsional)

Isi `AI_API_KEY` di `.env` jika ingin mengaktifkan ringkasan AI:

```env
AI_API_KEY=
AI_MODEL=gemini-3.5-flash-lite
AI_BASE_URL=https://generativelanguage.googleapis.com/v1beta
AI_TIMEOUT=15
```

Jika `AI_API_KEY` kosong, tombol ringkasan AI tetap ada tetapi akan menampilkan pesan bahwa ringkasan belum bisa dibuat. Laporan tetap dapat digunakan.

---

## Akun Demo

Data akun berasal dari `DatabaseSeeder`.

| Role | Email | Password | Akses |
|---|---|---|---|
| Pemilik | `ibudika@kotakrasa.com` | `password123` | Akses penuh, termasuk omzet dan laporan |
| Pencatat | `pencatat@kotakrasa.com` | `password123` | Operasional; tanpa omzet/laporan, tidak bisa ubah/hapus data keuangan |

> Ganti password akun demo sebelum aplikasi dipakai di lingkungan nyata.

---

## Halaman

| Rute | Akses | Keterangan |
|---|---|---|
| `/login` | Publik | Masuk ke aplikasi |
| `/` atau `/dashboard` | Login | Ringkasan operasional dan pesanan terdekat |
| `/pesanan` | Login | Daftar, cari, dan filter pesanan |
| `/pesanan/create` | Login | Form pesanan baru |
| `/pesanan/{id}` | Login | Detail pesanan, pembayaran, dan pembatalan |
| `/pesanan/{id}/edit` | Login | Ubah pesanan |
| `/jadwal` | Login | Jadwal acara dan rekap box/snack |
| `/pengeluaran` | Login | Daftar dan pencatatan pengeluaran |
| `/laporan` | Pemilik | Laporan keuangan bulanan |
| `/laporan/export` | Pemilik | Unduh laporan Excel |
| `/laporan/export/pdf` | Pemilik | Unduh laporan PDF |
| `/offline` | Publik | Halaman cadangan saat perangkat offline |

---

## Verifikasi

```bash
# Backend
php artisan test
php artisan route:list
php artisan view:cache

# Frontend
npm run build
```

Test suite saat ini berisi **97 method pengujian** (Feature + Unit). Pengujian memakai SQLite in-memory dan `RefreshDatabase`, sehingga tidak mengubah data demo.

---

## Dokumentasi

| Dokumen | Keterangan |
|---|---|
| [Dokumen proyek](docs/README.md) | Daftar dokumen pendukung |
| [PRD](docs/PRD_KotakRasa.pdf) | Product Requirements Document |
| [Prototipe](docs/Prototipe_KotakRasa.docx) | Desain prototipe antarmuka |
| [Flowchart & ERD](docs/Flowchart_ERD_KotakRasa.docx) | Alur sistem, ERD, dan kamus data |
| [Matriks Role](docs/Matriks_Role_Hak_Akses.docx) | Hak akses per modul |
| [Panduan di HP](docs/CARA-BUKA-DI-HP.md) | Menjalankan dan membuka aplikasi di HP |
| [Requirement](<02-prd/PRODUCT REQUIREMENTS DOCUMENT .md>) | PRD versi Markdown |
| [Desain prototipe](03-desain/Desain_Prototipe_KotakRasa.md) | Catatan desain antarmuka |
| [Flowchart & ERD (Markdown)](<03-desain/Flowchart dan ERD .md>) | Versi teks dari dokumen ERD |
| [Matriks role (Markdown)](<03-desain/Matriks Role dan Hak Akses.md>) | Versi teks matriks hak akses |

---

## Lisensi

Dirilis di bawah [MIT License](LICENSE).

Copyright (c) 2026 Fadhil Faith Al Abrisam Dewanto.

---

## Kredit

Dibuat oleh [fadhilfaith48](https://github.com/fadhilfaith48) — [github.com/fadhilfaith48/Katering_Kotak-Rasa](https://github.com/fadhilfaith48/Katering_Kotak-Rasa).

Tugas PKL Rekayasa Perangkat Lunak, SMKN 1 Mejayan.
