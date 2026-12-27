<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\PaketWifi;
use App\Models\Pengguna;
use App\Models\Penilaian;
use App\Models\Provider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kataSandiAdmin = config('spk.admin_kata_sandi');
        if (empty($kataSandiAdmin)) {
            throw new \RuntimeException('ADMIN_KATA_SANDI belum diatur di berkas .env.');
        }

        Pengguna::updateOrCreate(
            ['surel' => config('spk.admin_surel')],
            [
                'nama' => config('spk.admin_nama'),
                'kata_sandi' => Hash::make($kataSandiAdmin),
                'peran' => 'admin',
                'nama_usaha' => null,
            ]
        );

        $daftarKriteria = [
            [
                'kode' => 'C1',
                'nama' => 'Harga bulanan',
                'jenis' => 'biaya',
                'bobot_bawaan' => 0.3000,
                'satuan' => 'Rupiah',
                'nilai_minimum' => 0,
                'nilai_maksimum' => null,
                'aktif' => true,
            ],
            [
                'kode' => 'C2',
                'nama' => 'Kecepatan unduh',
                'jenis' => 'keuntungan',
                'bobot_bawaan' => 0.2500,
                'satuan' => 'Mbps',
                'nilai_minimum' => 1,
                'nilai_maksimum' => null,
                'aktif' => true,
            ],
            [
                'kode' => 'C3',
                'nama' => 'Kestabilan jaringan',
                'jenis' => 'keuntungan',
                'bobot_bawaan' => 0.2500,
                'satuan' => 'Skor 1-100',
                'nilai_minimum' => 1,
                'nilai_maksimum' => 100,
                'aktif' => true,
            ],
            [
                'kode' => 'C4',
                'nama' => 'Biaya pemasangan',
                'jenis' => 'biaya',
                'bobot_bawaan' => 0.1000,
                'satuan' => 'Rupiah',
                'nilai_minimum' => 0,
                'nilai_maksimum' => null,
                'aktif' => true,
            ],
            [
                'kode' => 'C5',
                'nama' => 'Layanan pelanggan',
                'jenis' => 'keuntungan',
                'bobot_bawaan' => 0.1000,
                'satuan' => 'Skor 1-100',
                'nilai_minimum' => 1,
                'nilai_maksimum' => 100,
                'aktif' => true,
            ],
        ];

        $kriteriaMap = [];
        foreach ($daftarKriteria as $data) {
            $kriteria = Kriteria::updateOrCreate(['kode' => $data['kode']], $data);
            $kriteriaMap[$data['kode']] = $kriteria;
        }

        $dataProviderIndonesia = [
            [
                'provider' => [
                    'nama' => 'IndiHome (Telkomsel)',
                    'deskripsi' => 'Layanan internet fiber optic nasional di bawah Telkomsel dengan jangkauan luas.',
                    'situs_web' => 'https://www.telkomsel.com/indihome',
                    'nomor_kontak' => '188',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'IH50', 'nama_paket' => 'IndiHome 50 Mbps', 'keterangan' => 'Paket 50 Mbps untuk toko dan usaha kecil.', 'nilai' => ['C1' => 245000, 'C2' => 50, 'C3' => 85, 'C4' => 150000, 'C5' => 80]],
                    ['kode' => 'IH100', 'nama_paket' => 'IndiHome 100 Mbps', 'keterangan' => 'Paket 100 Mbps untuk kafe atau ruko aktif.', 'nilai' => ['C1' => 285000, 'C2' => 100, 'C3' => 87, 'C4' => 150000, 'C5' => 80]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'Indibiz (Telkom B2B)',
                    'deskripsi' => 'Lini internet bisnis Telkom Indonesia khusus segmen UMKM dan perkantoran.',
                    'situs_web' => 'https://indibiz.co.id',
                    'nomor_kontak' => '1500250',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'IB50', 'nama_paket' => 'Indibiz Bisnis 50 Mbps', 'keterangan' => 'Internet bisnis UMKM dengan rasio upload lebih tinggi.', 'nilai' => ['C1' => 360000, 'C2' => 50, 'C3' => 90, 'C4' => 150000, 'C5' => 88]],
                    ['kode' => 'IB100', 'nama_paket' => 'Indibiz Bisnis 100 Mbps', 'keterangan' => 'Internet bisnis untuk operasional kasir cloud dan CCTV.', 'nilai' => ['C1' => 495000, 'C2' => 100, 'C3' => 92, 'C4' => 150000, 'C5' => 90]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'Biznet Home',
                    'deskripsi' => 'Jaringan fiber to the home dengan kecepatan simetris tinggi.',
                    'situs_web' => 'https://www.biznethome.net',
                    'nomor_kontak' => '1500933',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'BH0D', 'nama_paket' => 'Biznet Home Internet 0D', 'keterangan' => 'Hingga 100 Mbps untuk kebutuhan usaha mikro.', 'nilai' => ['C1' => 250000, 'C2' => 100, 'C3' => 88, 'C4' => 250000, 'C5' => 84]],
                    ['kode' => 'BH1D', 'nama_paket' => 'Biznet Home Internet 1D', 'keterangan' => 'Hingga 300 Mbps untuk banyak perangkat sekaligus.', 'nilai' => ['C1' => 375000, 'C2' => 300, 'C3' => 90, 'C4' => 250000, 'C5' => 85]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'Biznet Metronet',
                    'deskripsi' => 'Broadband fiber optik khusus UKM dan bisnis skala menengah.',
                    'situs_web' => 'https://www.biznetnetworks.com',
                    'nomor_kontak' => '1500988',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'BM50', 'nama_paket' => 'Biznet Metronet 50 Mbps', 'keterangan' => 'Koneksi bisnis tanpa FUP dengan prioritas jaringan.', 'nilai' => ['C1' => 1000000, 'C2' => 50, 'C3' => 95, 'C4' => 500000, 'C5' => 92]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'MyRepublic',
                    'deskripsi' => 'Internet fiber optic unlimited tanpa batasan kuota (No FUP).',
                    'situs_web' => 'https://www.myrepublic.co.id',
                    'nomor_kontak' => '1500818',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'MR75', 'nama_paket' => 'MyRepublic Sahabat 75 Mbps', 'keterangan' => 'Unlimited No FUP, promo gratis instalasi.', 'nilai' => ['C1' => 205000, 'C2' => 75, 'C3' => 86, 'C4' => 0, 'C5' => 82]],
                    ['kode' => 'MR150', 'nama_paket' => 'MyRepublic Velo 150 Mbps', 'keterangan' => 'Kecepatan 150 Mbps simetris tanpa FUP.', 'nilai' => ['C1' => 277500, 'C2' => 150, 'C3' => 88, 'C4' => 0, 'C5' => 84]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'MyRepublic Business',
                    'deskripsi' => 'Layanan internet SME dengan prioritas layanan pelanggan dan IP publik.',
                    'situs_web' => 'https://www.myrepublic.co.id/business',
                    'nomor_kontak' => '1500818',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'MRB50', 'nama_paket' => 'MyRepublic Business 50 Mbps', 'keterangan' => 'Rasio simetris untuk operasional kantor dan toko.', 'nilai' => ['C1' => 550000, 'C2' => 50, 'C3' => 93, 'C4' => 0, 'C5' => 90]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'First Media',
                    'deskripsi' => 'Penyedia internet kabel dan fiber optic (Link Net) di kota-kota besar.',
                    'situs_web' => 'https://www.firstmedia.com',
                    'nomor_kontak' => '1500595',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'FM50', 'nama_paket' => 'First Media Smart 50 Mbps', 'keterangan' => 'Paket 50 Mbps untuk ruko dan usaha harian.', 'nilai' => ['C1' => 320000, 'C2' => 50, 'C3' => 80, 'C4' => 200000, 'C5' => 78]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'ICONNET (PLN)',
                    'deskripsi' => 'Layanan internet fiber optic milik PLN Icon Plus dengan tarif kompetitif.',
                    'situs_web' => 'https://iconnet.id',
                    'nomor_kontak' => '1500071',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'IC35', 'nama_paket' => 'ICONNET 35 Mbps', 'keterangan' => 'Paket ekonomis untuk kasir digital dan QRIS.', 'nilai' => ['C1' => 239000, 'C2' => 35, 'C3' => 80, 'C4' => 0, 'C5' => 77]],
                    ['kode' => 'IC50', 'nama_paket' => 'ICONNET 50 Mbps', 'keterangan' => 'Paket 50 Mbps promo gratis biaya pasang.', 'nilai' => ['C1' => 299000, 'C2' => 50, 'C3' => 82, 'C4' => 0, 'C5' => 78]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'Oxygen.id',
                    'deskripsi' => 'Layanan 100% fiber optic unlimited murni dari Moratelindo.',
                    'situs_web' => 'https://oxygen.id',
                    'nomor_kontak' => '1500882',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'OX100', 'nama_paket' => 'Oxygen.id Stream 100 Mbps', 'keterangan' => 'Unlimited tanpa FUP, promo gratis instalasi.', 'nilai' => ['C1' => 295000, 'C2' => 100, 'C3' => 86, 'C4' => 0, 'C5' => 83]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'CBN Fiber',
                    'deskripsi' => 'Provider fiber optic berkecepatan tinggi dengan latensi rendah.',
                    'situs_web' => 'https://www.cbn.id',
                    'nomor_kontak' => '1500780',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'CB50', 'nama_paket' => 'CBN Fiber Regular 50 Mbps', 'keterangan' => 'Koneksi fiber stabil untuk penjualan daring.', 'nilai' => ['C1' => 229000, 'C2' => 50, 'C3' => 87, 'C4' => 250000, 'C5' => 84]],
                ],
            ],
            [
                'provider' => [
                    'nama' => 'XL SATU Fiber',
                    'deskripsi' => 'Layanan konvergensi internet fiber rumah dan kuota seluler XL.',
                    'situs_web' => 'https://satu.xl.co.id',
                    'nomor_kontak' => '820',
                    'aktif' => true,
                ],
                'paket' => [
                    ['kode' => 'XL30', 'nama_paket' => 'XL SATU Fiber 30 Mbps', 'keterangan' => 'Gratis instalasi dan bonus kuota seluler usaha.', 'nilai' => ['C1' => 229000, 'C2' => 30, 'C3' => 82, 'C4' => 0, 'C5' => 81]],
                ],
            ],
        ];

        $tanggalData = now()->toDateString();

        foreach ($dataProviderIndonesia as $item) {
            $provider = Provider::updateOrCreate(
                ['nama' => $item['provider']['nama']],
                $item['provider']
            );

            foreach ($item['paket'] as $dataPaket) {
                $paket = PaketWifi::updateOrCreate(
                    ['kode' => $dataPaket['kode']],
                    [
                        'provider_id' => $provider->id,
                        'nama_paket' => $dataPaket['nama_paket'],
                        'keterangan' => $dataPaket['keterangan'],
                        'aktif' => true,
                    ]
                );

                foreach ($dataPaket['nilai'] as $kodeKriteria => $nilai) {
                    Penilaian::updateOrCreate(
                        [
                            'paket_wifi_id' => $paket->id,
                            'kriteria_id' => $kriteriaMap[$kodeKriteria]->id,
                        ],
                        [
                            'nilai' => $nilai,
                            'sumber_data' => 'Referensi paket provider Indonesia 2025-2026 (C3/C5 estimasi)',
                            'tanggal_data' => $tanggalData,
                        ]
                    );
                }
            }
        }
    }
}
