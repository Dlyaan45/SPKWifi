# Metode TOPSIS

Mengikuti materi SPK Pertemuan 5. Alternatif terbaik adalah yang paling dekat dengan solusi ideal positif (A+) dan paling jauh dari solusi ideal negatif (A-).

## 1. Kriteria (usulan)
| Kode | Kriteria | Jenis | Bobot | Satuan |
|---|---|---|---|---|
| C1 | Harga bulanan | Cost (biaya) | 0,30 | Rupiah |
| C2 | Kecepatan unduh | Benefit (keuntungan) | 0,25 | Mbps |
| C3 | Kestabilan jaringan | Benefit | 0,25 | Skor 1-100 |
| C4 | Biaya pemasangan | Cost | 0,10 | Rupiah |
| C5 | Layanan pelanggan | Benefit | 0,10 | Skor 1-100 |

### Rubrik skor C3 dan C5
Semua paket harus dinilai dengan rubrik yang sama.

| Skor | Kestabilan (gangguan per bulan) | Layanan (waktu tanggapan keluhan) |
|---|---|---|
| 90-100 | 0-1 kali | di bawah 1 jam |
| 80-89 | 2-3 kali | 1-6 jam |
| 70-79 | 4-5 kali | 6-24 jam |
| 1-69 | lebih dari 5 kali | lebih dari 24 jam |

## 2. Langkah dan rumus
1. Tentukan alternatif, kriteria, dan bobot.
2. Bentuk matriks keputusan `x_ij` (baris i = paket, kolom j = kriteria).
3. Normalisasi: `r_ij = x_ij / √(Σ x_ij²)`, dijumlahkan per kolom.
4. Terbobot: `y_ij = w_j × r_ij`
5. Solusi ideal:
   - A+: nilai **maksimum** untuk benefit, **minimum** untuk cost.
   - A-: nilai **minimum** untuk benefit, **maksimum** untuk cost.
6. Jarak: `D+_i = √Σ(y_ij − y+_j)²` dan `D-_i = √Σ(y_ij − y-_j)²`
7. Preferensi: `V_i = D-_i / (D-_i + D+_i)`, bernilai 0 sampai 1.
8. Urutkan V dari terbesar.

## 3. Contoh: pemilihan paket WiFi (data simulasi)

### Matriks keputusan
| Paket | C1 | C2 | C3 | C4 | C5 |
|---|---|---|---|---|---|
| A1 Provider A | 350000 | 50 | 85 | 500000 | 80 |
| A2 Provider B | 275000 | 30 | 80 | 250000 | 75 |
| A3 Provider C | 450000 | 100 | 90 | 500000 | 85 |
| A4 Provider D | 300000 | 40 | 70 | 0 | 70 |

Penyebut per kolom: 700446,2863 ; 122,4745 ; 163,1717 ; 750000 ; 155,4027

### Normalisasi (r)
| Paket | C1 | C2 | C3 | C4 | C5 |
|---|---|---|---|---|---|
| A1 | 0,4997 | 0,4082 | 0,5209 | 0,6667 | 0,5148 |
| A2 | 0,3926 | 0,2449 | 0,4903 | 0,3333 | 0,4826 |
| A3 | 0,6424 | 0,8165 | 0,5516 | 0,6667 | 0,5470 |
| A4 | 0,4283 | 0,3266 | 0,4290 | 0,0000 | 0,4504 |

### Terbobot (y)
| Paket | C1 | C2 | C3 | C4 | C5 |
|---|---|---|---|---|---|
| A1 | 0,1499 | 0,1021 | 0,1302 | 0,0667 | 0,0515 |
| A2 | 0,1178 | 0,0612 | 0,1226 | 0,0333 | 0,0483 |
| A3 | 0,1927 | 0,2041 | 0,1379 | 0,0667 | 0,0547 |
| A4 | 0,1285 | 0,0816 | 0,1072 | 0,0000 | 0,0450 |
| **A+** | 0,1178 | 0,2041 | 0,1379 | 0,0000 | 0,0547 |
| **A-** | 0,1927 | 0,0612 | 0,1072 | 0,0667 | 0,0450 |

### Hasil
| Peringkat | Paket | D+ | D- | V |
|---|---|---|---|---|
| 1 | A3 Provider C | 0,1003 | 0,1465 | **0,5935** |
| 2 | A4 Provider D | 0,1271 | 0,0948 | 0,4273 |
| 3 | A2 Provider B | 0,1477 | 0,0835 | 0,3612 |
| 4 | A1 Provider A | 0,1263 | 0,0638 | 0,3355 |

## 4. Aturan kasus khusus (tambahan rancangan, tidak ada di slide)
| Kasus | Penanganan |
|---|---|
| Satu kolom bernilai 0 semua | r = 0 untuk kolom itu |
| D+ + D- = 0 (semua paket identik) | V = 0, tampilkan "paket tidak dapat dibedakan" |
| Nilai V sama | Peringkat sama, urut tampilan berdasarkan kode |
| Nilai negatif | Ditolak validasi |

## 5. Ketelitian
Hitung tanpa pembulatan di tengah proses. Pembulatan 4 desimal hanya saat ditampilkan. Karena itu hasil bisa berbeda tipis dari hitungan manual; contohnya pada slide, D- Andi tertulis 0,0964 (hitungan dari angka bulat) dan 0,0965 (hitungan penuh).
