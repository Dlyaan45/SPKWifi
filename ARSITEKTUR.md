# Arsitektur

```mermaid
flowchart LR
    A[Vue 3] -- JSON --> B[API Laravel] --> C[LayananTopsis]
    B --> D[(MySQL)]
```

## Pilihan teknologi
| Bagian | Pilihan |
|---|---|
| Frontend | Vue 3 (Composition API), Vite, Vue Router, Pinia, Axios, Tailwind CSS |
| Backend | Laravel 13, PHP 8.3+, Laravel Sanctum (token) |
| Database | MySQL 8.4 |
| Uji | Pest (Laravel), Vitest (Vue) |

Frontend dan backend dipisah agar tugas masing-masing jelas. Alternatifnya Inertia.js (satu proyek), lebih ringkas tetapi API-nya tidak berdiri sendiri.

Laravel 14 diperkirakan rilis pada awal 2027; periksa versi saat mulai membuat proyek.

## Struktur folder
```
backend/app/
  Http/Controllers/  OtentikasiController, ProviderController, PaketWifiController,
                     KriteriaController, PenilaianController, RekomendasiController, RiwayatController
  Http/Requests/     validasi masukan
  Http/Middleware/   PeriksaPeran
  Models/            Pengguna, Provider, PaketWifi, Kriteria, Penilaian,
                     RiwayatPerhitungan, HasilRekomendasi
  Services/          LayananTopsis

frontend/src/
  halaman/   komponen/   layanan/ (pemanggil API)   penyimpanan/ (Pinia)   rute/
```

## LayananTopsis
Kelas tanpa akses database, sehingga mudah diuji.

| Fungsi | Hasil |
|---|---|
| `normalisasiMatriks` | r |
| `kalikanBobot` | y |
| `tentukanSolusiIdeal` | A+ dan A- |
| `hitungJarak` | D+ dan D- |
| `hitungPreferensi` | V |
| `urutkanPeringkat` | daftar berperingkat |

Perhitungan hanya dilakukan di backend. Frontend hanya menampilkan.

## Alur rekomendasi
1. Vue mengirim bobot dan syarat.
2. Laravel memvalidasi, lalu mengambil paket aktif yang nilainya lengkap.
3. LayananTopsis menghitung.
4. Hasil disimpan dalam satu transaksi database.
5. Vue menampilkan peringkat dan rincian.
