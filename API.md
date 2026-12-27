# Dokumentasi API

Awalan `/api`. Selain daftar dan masuk, wajib `Authorization: Bearer <token>`.

| Metode | Endpoint | Peran | Fungsi |
|---|---|---|---|
| POST | /daftar | Publik | Daftar akun UMKM |
| POST | /masuk | Publik | Masuk |
| POST | /keluar | Semua | Keluar |
| GET | /profil | Semua | Data pengguna |
| GET | /provider, /paket-wifi, /kriteria | Semua | Daftar data |
| POST, PUT, DELETE | /provider/{id}, /paket-wifi/{id}, /kriteria/{id} | Admin | Kelola data (POST tanpa id) |
| PUT | /kriteria-bobot | Admin | Simpan semua bobot sekaligus |
| GET | /penilaian | Admin | Matriks keputusan |
| PUT | /paket-wifi/{id}/penilaian | Admin | Simpan nilai satu paket |
| POST | /rekomendasi | UMKM | Hitung TOPSIS |
| GET | /riwayat | UMKM | Daftar riwayat milik sendiri |
| GET, DELETE | /riwayat/{id} | UMKM | Detail atau hapus milik sendiri |

## POST /rekomendasi
Permintaan:
```json
{
  "judul": "WiFi warung kopi",
  "bobot": {"C1": 30, "C2": 25, "C3": 25, "C4": 10, "C5": 10},
  "anggaran_maksimum": 500000,
  "kecepatan_minimum": 20
}
```
Bobot dikirim dalam persen, total 100.

Jawaban `201`:
```json
{
  "id_riwayat": 1,
  "hasil": [
    {"peringkat": 1, "kode": "A3", "nama_provider": "Provider C",
     "jarak_positif": 0.1003, "jarak_negatif": 0.1465, "nilai_preferensi": 0.5935}
  ],
  "rincian": {"penyebut": {}, "normalisasi": [], "terbobot": [],
              "ideal_positif": {}, "ideal_negatif": {}},
  "paket_dilewati": []
}
```
Contoh angka dibulatkan.

## Kode galat
| Kode | Arti |
|---|---|
| 401 | Belum masuk |
| 403 | Peran tidak diizinkan |
| 404 | Data tidak ada atau bukan milik pengguna |
| 422 | Masukan tidak sah, mis. bobot bukan 100 atau paket kurang dari 2 |
