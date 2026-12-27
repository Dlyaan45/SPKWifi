# Rencana Pengujian

Toleransi angka: selisih maksimum 0,0001.

## Acuan 1: slide beasiswa
Bobot 0,35; 0,30; 0,20; 0,15. Jenis: benefit, cost, benefit, benefit.

| Alternatif | C1 | C2 | C3 | C4 | V diharapkan | Peringkat |
|---|---|---|---|---|---|---|
| Andi | 3,75 | 3,0 | 80 | 85 | 0,5712 | 3 |
| Budi | 3,60 | 2,0 | 90 | 80 | 0,8314 | 2 |
| Citra | 3,90 | 5,0 | 75 | 90 | 0,1369 | 4 |
| Dini | 3,50 | 1,5 | 85 | 70 | 0,8596 | 1 |

## Acuan 2: data WiFi
Urutan A3, A4, A2, A1 dengan V = 0,5935; 0,4273; 0,3612; 0,3355.

## Skenario fitur
| No | Skenario | Hasil diharapkan |
|---|---|---|
| U01 | Total bobot 90% | Ditolak (422) |
| U02 | Hanya 1 paket lolos syarat | Ditolak dengan pesan jelas |
| U03 | Paket belum lengkap nilainya | Dilewati dan disebutkan |
| U04 | Semua biaya pemasangan 0 | Tetap terhitung |
| U05 | Semua paket identik | V = 0, pesan "tidak dapat dibedakan" |
| U06 | UMKM membuka halaman admin | Ditolak (403) |
| U07 | Membuka riwayat orang lain | Ditolak (404) |
| U08 | Admin mengubah harga setelah perhitungan | Riwayat lama tetap |
| U09 | Nilai negatif | Ditolak (422) |
