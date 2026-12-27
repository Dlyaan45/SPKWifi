# Aturan Penamaan

Nama buatan sendiri memakai bahasa Indonesia. Kata kunci bahasa pemrograman dan nama bawaan Laravel/Vue tetap aslinya.

| Jenis | Gaya | Contoh |
|---|---|---|
| Tabel dan kolom | snake_case | `paket_wifi`, `nilai_preferensi` |
| Variabel dan fungsi | camelCase | `matriksKeputusan`, `hitungJarak()` |
| Kelas dan komponen Vue | PascalCase | `LayananTopsis`, `TabelPeringkat.vue` |
| URL | kebab-case | `/paket-wifi` |
| Konstanta | HURUF_BESAR | `TOTAL_BOBOT` |

## Kamus variabel TOPSIS
| Simbol | Nama |
|---|---|
| x | `matriksKeputusan` |
| r | `matriksNormalisasi` |
| w | `bobotKriteria` |
| y | `matriksTerbobot` |
| A+ / A- | `idealPositif` / `idealNegatif` |
| D+ / D- | `jarakPositif` / `jarakNegatif` |
| V | `nilaiPreferensi` |

## Penyesuaian Laravel
- Model `Pengguna`: `$table = 'pengguna'`, `$authPasswordName = 'kata_sandi'`.
- Semua model: `const CREATED_AT = 'dibuat_pada'`, `const UPDATED_AT = 'diperbarui_pada'`.
- Model menetapkan `$table` agar Laravel tidak menebak bentuk jamak Inggris.
- Login memakai `surel` sebagai pengganti `email`.
- Tabel bawaan (mis. `personal_access_tokens`, `migrations`) tidak diganti namanya.
