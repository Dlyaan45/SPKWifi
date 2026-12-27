# SPK Pemilihan Provider WiFi untuk UMKM

Aplikasi web Sistem Pendukung Keputusan (SPK) yang membantu pelaku UMKM memilih paket WiFi menggunakan metode **TOPSIS** (*Technique for Order of Preference by Similarity to Ideal Solution*).

**Teknologi:** Vue 3 (Composition API), Vite, Vue Router, Pinia, Axios, Tailwind CSS, Laravel 13 (PHP 8.3+), Laravel Sanctum, MySQL 8.4, Pest, dan Vitest.

---

## Prasyarat Sistem

- **PHP** 8.3 atau lebih baru (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `bcmath`, `curl`, `zip`)
- **Composer** 2.x
- **Node.js** 20+ dan **npm**
- **MySQL** 8.4 (atau MariaDB 10.11+)

---

## Cara Pemasangan dari Nol

### 1. Siapkan Database MySQL

Buat database bernama `spk_wifi_umkm`:

```sql
CREATE DATABASE spk_wifi_umkm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Pasang Backend (`backend/`)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Buka `backend/.env` dan sesuaikan koneksi database serta kredensial admin awal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_wifi_umkm
DB_USERNAME=root
DB_PASSWORD=

ADMIN_NAMA="Admin SPK"
ADMIN_SUREL=admin@spkwifi.local
ADMIN_KATA_SANDI=isi_kata_sandi_admin_yang_kuat
```

Jalankan migrasi dan seeder (membuat akun admin, 5 kriteria, 4 provider simulasi, 4 paket WiFi, dan 20 penilaian):

```bash
php artisan migrate --seed
php artisan serve
```

Backend berjalan di `http://127.0.0.1:8000`.

### 3. Pasang Frontend (`frontend/`)

Buka terminal baru:

```bash
cd frontend
npm install
cp .env.example .env
```

Pastikan `frontend/.env` mengarah ke API backend:

```env
VITE_API_URL=http://127.0.0.1:8000/api
```

Jalankan server pengembangan:

```bash
npm run dev
```

Frontend berjalan di `http://localhost:5173`.

---

## Menjalankan Pengujian

### Uji Backend (Pest — Acuan 1, Acuan 2, dan Skenario U01–U09)

```bash
cd backend
./vendor/bin/pest
```

### Uji Frontend (Vitest) & Build Produksi

```bash
cd frontend
npm run test
npm run build
```

---

## Ringkasan Alur Penggunaan

1. **Admin**: masuk menggunakan `ADMIN_SUREL` dan `ADMIN_KATA_SANDI` dari `.env` untuk mengelola provider, paket WiFi, kriteria beserta bobot bawaan (total 100%), serta matriks penilaian.
2. **Pelaku UMKM**: daftar di halaman `/daftar`, masuk, lalu buka `/rekomendasi` untuk mengisi syarat awal (opsional) dan mengatur bobot prioritas (total 100%). Hasil peringkat beserta rincian langkah TOPSIS tersimpan di `/riwayat`.

---

## Dokumen Proyek

| Berkas | Isi |
|---|---|
| [PRD.md](PRD.md) | Kebutuhan produk |
| [METODE_TOPSIS.md](METODE_TOPSIS.md) | Rumus, kriteria, contoh hitung |
| [DATABASE.md](DATABASE.md) | Rancangan tabel MySQL |
| [ARSITEKTUR.md](ARSITEKTUR.md) | Susunan aplikasi |
| [API.md](API.md) | Daftar endpoint |
| [TAMPILAN.md](TAMPILAN.md) | Rancangan halaman |
| [DESAIN.md](DESAIN.md) | Panduan gaya visual |
| [ATURAN_PENAMAAN.md](ATURAN_PENAMAAN.md) | Penamaan berbahasa Indonesia |
| [PENGUJIAN.md](PENGUJIAN.md) | Skenario uji |
| [RENCANA_PENGERJAAN.md](RENCANA_PENGERJAAN.md) | Tahapan kerja |
