# PRD: SPK Pemilihan Provider WiFi untuk UMKM

## 1. Latar belakang
Pelaku UMKM memakai internet untuk kasir digital, pembayaran QRIS, dan penjualan daring. Membandingkan paket WiFi sulit karena harga, kecepatan, kestabilan, biaya pasang, dan layanan harus ditimbang sekaligus.

## 2. Tujuan
1. Memberi peringkat paket WiFi secara terukur dengan TOPSIS.
2. Membiarkan pelaku UMKM mengatur bobot sesuai kebutuhan usahanya.
3. Menampilkan setiap langkah perhitungan agar bisa diperiksa.

## 3. Pengguna
| Peran | Kebutuhan |
|---|---|
| Admin | Mengelola provider, paket, kriteria, bobot bawaan, dan nilai |
| Pelaku UMKM | Mengatur bobot, mendapat rekomendasi, melihat riwayat |

**Alternatif** dalam sistem ini adalah *paket WiFi* (satu provider bisa punya beberapa paket).

## 4. Kebutuhan fungsional
| Kode | Fitur | Peran | Prioritas |
|---|---|---|---|
| F01 | Daftar, masuk, keluar | Semua | Wajib |
| F02 | Kelola provider | Admin | Wajib |
| F03 | Kelola paket WiFi | Admin | Wajib |
| F04 | Kelola kriteria dan bobot bawaan (total 100%) | Admin | Wajib |
| F05 | Kelola penilaian paket per kriteria | Admin | Wajib |
| F06 | Atur bobot sendiri (total 100%) | UMKM | Wajib |
| F07 | Syarat awal: anggaran bulanan maksimum dan kecepatan minimum | UMKM | Sebaiknya |
| F08 | Hitung TOPSIS dan tampilkan peringkat | UMKM | Wajib |
| F09 | Rincian langkah perhitungan | Semua | Wajib |
| F10 | Riwayat perhitungan | UMKM | Wajib |
| F11 | Cetak atau simpan hasil sebagai PDF | UMKM | Opsional |

## 5. Aturan bisnis
- Total bobot harus 100% (disimpan sebagai 1,0).
- Bobot ditentukan sebelum perhitungan.
- Semua alternatif dinilai dengan kriteria yang sama. Paket yang nilainya belum lengkap tidak ikut dihitung dan diberi tahu ke pengguna.
- Perlu minimal 2 paket dan 2 kriteria.
- Syarat awal (F07) menyaring paket sebelum dihitung. Mengubah daftar alternatif dapat mengubah peringkat.
- Riwayat menyimpan salinan data saat dihitung, sehingga tidak berubah ketika admin mengubah data.
- Hasil adalah rekomendasi, bukan keputusan final. Pengguna tetap perlu memeriksa jangkauan di lokasinya.

## 6. Kebutuhan nonfungsional
- Kata sandi di-hash; akses dibatasi sesuai peran; semua masukan divalidasi di server.
- Tampilan nyaman di ponsel, berbahasa Indonesia.
- Hasil untuk 100 paket tampil di bawah 2 detik.

## 7. Di luar cakupan
Pembelian atau pemasangan paket, pengambilan data otomatis dari situs provider, uji kecepatan langsung, peta jangkauan, dan metode selain TOPSIS.

## 8. Kriteria keberhasilan
- Perhitungan data beasiswa di slide menghasilkan angka yang sama.
- Pelaku UMKM bisa mendapat rekomendasi dalam paling banyak 3 langkah setelah masuk.

## 9. Asumsi (mohon dikonfirmasi)
- Lima kriteria dan bobot di METODE_TOPSIS.md adalah usulan.
- Data contoh bersifat simulasi, bukan harga provider sebenarnya.
- Belum ada pembedaan wilayah; semua paket dianggap tersedia di lokasi pengguna.
