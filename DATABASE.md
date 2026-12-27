# Rancangan Database MySQL

Nama database: `spk_wifi_umkm`. Semua tabel memakai `id` (BIGINT, PK), `dibuat_pada`, dan `diperbarui_pada`.

```mermaid
erDiagram
    provider ||--o{ paket_wifi : memiliki
    paket_wifi ||--o{ penilaian : dinilai
    kriteria ||--o{ penilaian : dipakai
    pengguna ||--o{ riwayat_perhitungan : membuat
    riwayat_perhitungan ||--o{ hasil_rekomendasi : berisi
    paket_wifi |o--o{ hasil_rekomendasi : muncul
```

### pengguna
| Kolom | Tipe | Keterangan |
|---|---|---|
| nama | VARCHAR(100) | |
| surel | VARCHAR(150) | unik |
| kata_sandi | VARCHAR(255) | hash |
| peran | ENUM('admin','umkm') | bawaan 'umkm' |
| nama_usaha | VARCHAR(150) | boleh kosong |

### provider
| Kolom | Tipe | Keterangan |
|---|---|---|
| nama | VARCHAR(100) | unik |
| deskripsi | TEXT | boleh kosong |
| situs_web | VARCHAR(255) | boleh kosong |
| nomor_kontak | VARCHAR(30) | boleh kosong |
| aktif | BOOLEAN | bawaan true |

### paket_wifi (alternatif)
| Kolom | Tipe | Keterangan |
|---|---|---|
| provider_id | BIGINT | FK provider |
| kode | VARCHAR(10) | unik, mis. A1 |
| nama_paket | VARCHAR(100) | |
| keterangan | TEXT | boleh kosong |
| aktif | BOOLEAN | bawaan true |

### kriteria
| Kolom | Tipe | Keterangan |
|---|---|---|
| kode | VARCHAR(5) | unik, mis. C1 |
| nama | VARCHAR(100) | |
| jenis | ENUM('keuntungan','biaya') | benefit / cost |
| bobot_bawaan | DECIMAL(5,4) | total kriteria aktif = 1 |
| satuan | VARCHAR(20) | |
| nilai_minimum | DECIMAL(15,4) | batas validasi |
| nilai_maksimum | DECIMAL(15,4) | boleh kosong |
| aktif | BOOLEAN | bawaan true |

### penilaian (matriks keputusan)
| Kolom | Tipe | Keterangan |
|---|---|---|
| paket_wifi_id | BIGINT | FK paket_wifi |
| kriteria_id | BIGINT | FK kriteria |
| nilai | DECIMAL(15,4) | tidak negatif |
| sumber_data | VARCHAR(255) | boleh kosong |
| tanggal_data | DATE | kapan data diambil |

Unik: (`paket_wifi_id`, `kriteria_id`).

### riwayat_perhitungan
| Kolom | Tipe | Keterangan |
|---|---|---|
| pengguna_id | BIGINT | FK pengguna |
| judul | VARCHAR(150) | |
| data_masukan | JSON | bobot, syarat, salinan matriks |
| rincian_perhitungan | JSON | penyebut, r, y, A+, A- |

### hasil_rekomendasi
| Kolom | Tipe | Keterangan |
|---|---|---|
| riwayat_perhitungan_id | BIGINT | FK, hapus berantai |
| paket_wifi_id | BIGINT | FK, boleh kosong (SET NULL) |
| kode_paket, nama_paket, nama_provider | VARCHAR | salinan saat dihitung |
| jarak_positif | DECIMAL(12,8) | D+ |
| jarak_negatif | DECIMAL(12,8) | D- |
| nilai_preferensi | DECIMAL(12,8) | V |
| peringkat | INT | |

## Aturan hapus
Provider, paket, dan kriteria yang sudah dipakai dinonaktifkan (`aktif = false`), tidak dihapus.

## Data awal (seeder)
1 akun admin (kata sandi dari `.env`), 5 kriteria, 4 provider simulasi, 4 paket, dan 20 penilaian sesuai METODE_TOPSIS.md.
