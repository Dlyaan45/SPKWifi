# Rancangan Tampilan

## Daftar halaman
| Halaman | Rute | Peran | Isi |
|---|---|---|---|
| Masuk / Daftar | /masuk, /daftar | Publik | Formulir akun |
| Beranda | / | Semua | Ringkasan dan tombol mulai |
| Kelola Provider | /admin/provider | Admin | Tabel dan formulir |
| Kelola Paket | /admin/paket | Admin | Tabel dan formulir |
| Kelola Kriteria | /admin/kriteria | Admin | Jenis dan bobot, indikator total |
| Penilaian | /admin/penilaian | Admin | Matriks paket × kriteria |
| Cari Rekomendasi | /rekomendasi | UMKM | Bobot dan syarat |
| Hasil | /hasil/:id | UMKM | Peringkat dan rincian |
| Riwayat | /riwayat | UMKM | Daftar perhitungan |

## Cari Rekomendasi
```
Judul:            [ WiFi warung kopi      ]
Anggaran maksimum [ Rp 500.000 ]  Kecepatan minimum [ 20 Mbps ]

Seberapa penting?
Harga bulanan      [----o------] 30%
Kecepatan          [---o-------] 25%
Kestabilan         [---o-------] 25%
Biaya pemasangan   [-o---------] 10%
Layanan pelanggan  [-o---------] 10%
                        Total: 100% ✔
                      [ Hitung Rekomendasi ]
```

## Hasil
```
Rekomendasi utama: Provider C (nilai 0,5935)

#  Paket        Nilai
1  Provider C   0,5935  ████████████
2  Provider D   0,4273  █████████
3  Provider B   0,3612  ███████
4  Provider A   0,3355  ███████

[ Lihat rincian ▾ ]  Matriks → Normalisasi → Terbobot → A+/A- → Jarak → Preferensi
Catatan: cek jangkauan di lokasi usaha sebelum berlangganan.
```

## Ketentuan
- Tombol Hitung nonaktif selama total bobot bukan 100%.
- Istilah "Benefit" ditulis "Keuntungan (makin besar makin baik)", "Cost" ditulis "Biaya (makin kecil makin baik)".
- Di ponsel, tabel bisa digeser ke samping.
- Sediakan keadaan memuat, data kosong, dan galat.
