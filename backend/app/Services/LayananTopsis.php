<?php

namespace App\Services;

use InvalidArgumentException;

class LayananTopsis
{
    public const TOTAL_BOBOT = 1.0;

    /**
     * Jalankan seluruh tahapan TOPSIS tanpa pembulatan di tengah proses.
     *
     * @param  array<string, array<string, float|int>>  $matriksKeputusan  [kodePaket => [kodeKriteria => nilai]]
     * @param  array<string, float|int>  $bobotKriteria  [kodeKriteria => bobot desimal (total 1.0)]
     * @param  array<string, string>  $jenisKriteria  [kodeKriteria => 'keuntungan'|'biaya']
     */
    public function hitung(array $matriksKeputusan, array $bobotKriteria, array $jenisKriteria): array
    {
        $this->validasiMasukan($matriksKeputusan, $bobotKriteria, $jenisKriteria);

        $penyebut = $this->hitungPenyebut($matriksKeputusan, array_keys($bobotKriteria));
        $matriksNormalisasi = $this->normalisasiMatriks($matriksKeputusan, $penyebut);
        $matriksTerbobot = $this->kalikanBobot($matriksNormalisasi, $bobotKriteria);
        $solusiIdeal = $this->tentukanSolusiIdeal($matriksTerbobot, $jenisKriteria);
        $jarak = $this->hitungJarak($matriksTerbobot, $solusiIdeal['idealPositif'], $solusiIdeal['idealNegatif']);
        $preferensi = $this->hitungPreferensi($jarak['jarakPositif'], $jarak['jarakNegatif']);
        $peringkat = $this->urutkanPeringkat(
            $preferensi['nilaiPreferensi'],
            $jarak['jarakPositif'],
            $jarak['jarakNegatif']
        );

        return [
            'hasil' => $peringkat,
            'tidak_dapat_dibedakan' => $preferensi['tidakDapatDibedakan'],
            'rincian' => [
                'penyebut' => $penyebut,
                'normalisasi' => $matriksNormalisasi,
                'terbobot' => $matriksTerbobot,
                'ideal_positif' => $solusiIdeal['idealPositif'],
                'ideal_negatif' => $solusiIdeal['idealNegatif'],
            ],
        ];
    }

    /**
     * Hitung penyebut normalisasi vektor per kolom kriteria: √(Σ x_ij²).
     *
     * @param  array<string, array<string, float|int>>  $matriksKeputusan
     * @param  array<int, string>  $daftarKodeKriteria
     * @return array<string, float>
     */
    public function hitungPenyebut(array $matriksKeputusan, array $daftarKodeKriteria): array
    {
        $penyebut = [];

        foreach ($daftarKodeKriteria as $kodeKriteria) {
            $jumlahKuadrat = 0.0;
            foreach ($matriksKeputusan as $baris) {
                $nilai = (float) ($baris[$kodeKriteria] ?? 0.0);
                $jumlahKuadrat += $nilai * $nilai;
            }
            $penyebut[$kodeKriteria] = sqrt($jumlahKuadrat);
        }

        return $penyebut;
    }

    /**
     * Langkah 3: Normalisasi matriks r_ij = x_ij / √(Σ x_ij²).
     * Jika penyebut kolom = 0 (semua nilai 0), maka r_ij = 0.
     *
     * @param  array<string, array<string, float|int>>  $matriksKeputusan
     * @param  array<string, float>|null  $penyebut
     * @return array<string, array<string, float>>
     */
    public function normalisasiMatriks(array $matriksKeputusan, ?array $penyebut = null): array
    {
        if ($penyebut === null) {
            $barisPertama = reset($matriksKeputusan);
            $daftarKodeKriteria = $barisPertama ? array_keys($barisPertama) : [];
            $penyebut = $this->hitungPenyebut($matriksKeputusan, $daftarKodeKriteria);
        }

        $matriksNormalisasi = [];
        foreach ($matriksKeputusan as $kodePaket => $baris) {
            $matriksNormalisasi[$kodePaket] = [];
            foreach ($penyebut as $kodeKriteria => $akarJumlahKuadrat) {
                $nilai = (float) ($baris[$kodeKriteria] ?? 0.0);
                $matriksNormalisasi[$kodePaket][$kodeKriteria] = $akarJumlahKuadrat == 0.0
                    ? 0.0
                    : $nilai / $akarJumlahKuadrat;
            }
        }

        return $matriksNormalisasi;
    }

    /**
     * Langkah 4: Matriks terbobot y_ij = w_j * r_ij.
     *
     * @param  array<string, array<string, float>>  $matriksNormalisasi
     * @param  array<string, float|int>  $bobotKriteria
     * @return array<string, array<string, float>>
     */
    public function kalikanBobot(array $matriksNormalisasi, array $bobotKriteria): array
    {
        $matriksTerbobot = [];

        foreach ($matriksNormalisasi as $kodePaket => $baris) {
            $matriksTerbobot[$kodePaket] = [];
            foreach ($bobotKriteria as $kodeKriteria => $bobot) {
                $matriksTerbobot[$kodePaket][$kodeKriteria] = (float) $bobot * (float) ($baris[$kodeKriteria] ?? 0.0);
            }
        }

        return $matriksTerbobot;
    }

    /**
     * Langkah 5: Tentukan solusi ideal positif (A+) dan negatif (A-).
     *
     * @param  array<string, array<string, float>>  $matriksTerbobot
     * @param  array<string, string>  $jenisKriteria
     * @return array{idealPositif: array<string, float>, idealNegatif: array<string, float>}
     */
    public function tentukanSolusiIdeal(array $matriksTerbobot, array $jenisKriteria): array
    {
        $idealPositif = [];
        $idealNegatif = [];

        foreach ($jenisKriteria as $kodeKriteria => $jenis) {
            $kolom = [];
            foreach ($matriksTerbobot as $baris) {
                $kolom[] = (float) $baris[$kodeKriteria];
            }

            $nilaiMaks = max($kolom);
            $nilaiMin = min($kolom);

            if ($jenis === 'keuntungan') {
                $idealPositif[$kodeKriteria] = $nilaiMaks;
                $idealNegatif[$kodeKriteria] = $nilaiMin;
            } else {
                $idealPositif[$kodeKriteria] = $nilaiMin;
                $idealNegatif[$kodeKriteria] = $nilaiMaks;
            }
        }

        return [
            'idealPositif' => $idealPositif,
            'idealNegatif' => $idealNegatif,
        ];
    }

    /**
     * Langkah 6: Hitung jarak ke solusi ideal positif (D+) dan negatif (D-).
     *
     * @param  array<string, array<string, float>>  $matriksTerbobot
     * @param  array<string, float>  $idealPositif
     * @param  array<string, float>  $idealNegatif
     * @return array{jarakPositif: array<string, float>, jarakNegatif: array<string, float>}
     */
    public function hitungJarak(array $matriksTerbobot, array $idealPositif, array $idealNegatif): array
    {
        $jarakPositif = [];
        $jarakNegatif = [];

        foreach ($matriksTerbobot as $kodePaket => $baris) {
            $jumlahKuadratPositif = 0.0;
            $jumlahKuadratNegatif = 0.0;

            foreach ($baris as $kodeKriteria => $nilaiTerbobot) {
                $selisihPositif = $nilaiTerbobot - $idealPositif[$kodeKriteria];
                $selisihNegatif = $nilaiTerbobot - $idealNegatif[$kodeKriteria];

                $jumlahKuadratPositif += $selisihPositif * $selisihPositif;
                $jumlahKuadratNegatif += $selisihNegatif * $selisihNegatif;
            }

            $jarakPositif[$kodePaket] = sqrt($jumlahKuadratPositif);
            $jarakNegatif[$kodePaket] = sqrt($jumlahKuadratNegatif);
        }

        return [
            'jarakPositif' => $jarakPositif,
            'jarakNegatif' => $jarakNegatif,
        ];
    }

    /**
     * Langkah 7: Hitung nilai preferensi V_i = D-_i / (D-_i + D+_i).
     * Jika D-_i + D+_i = 0, maka V_i = 0 dan ditandai tidak dapat dibedakan.
     *
     * @param  array<string, float>  $jarakPositif
     * @param  array<string, float>  $jarakNegatif
     * @return array{nilaiPreferensi: array<string, float>, tidakDapatDibedakan: bool}
     */
    public function hitungPreferensi(array $jarakPositif, array $jarakNegatif): array
    {
        $nilaiPreferensi = [];
        $semuaNol = true;

        foreach ($jarakPositif as $kodePaket => $dPos) {
            $dNeg = $jarakNegatif[$kodePaket];
            $penyebut = $dNeg + $dPos;

            if ($penyebut == 0.0) {
                $nilaiPreferensi[$kodePaket] = 0.0;
            } else {
                $semuaNol = false;
                $nilaiPreferensi[$kodePaket] = $dNeg / $penyebut;
            }
        }

        return [
            'nilaiPreferensi' => $nilaiPreferensi,
            'tidakDapatDibedakan' => $semuaNol,
        ];
    }

    /**
     * Langkah 8: Urutkan peringkat dari V terbesar.
     * Jika V sama, peringkat sama dan urutan tampilan mengikuti kode naik.
     *
     * @param  array<string, float>  $nilaiPreferensi
     * @param  array<string, float>  $jarakPositif
     * @param  array<string, float>  $jarakNegatif
     * @return array<int, array{kode: string, jarak_positif: float, jarak_negatif: float, nilai_preferensi: float, peringkat: int}>
     */
    public function urutkanPeringkat(array $nilaiPreferensi, array $jarakPositif, array $jarakNegatif): array
    {
        $daftar = [];
        foreach ($nilaiPreferensi as $kodePaket => $nilaiV) {
            $daftar[] = [
                'kode' => (string) $kodePaket,
                'jarak_positif' => $jarakPositif[$kodePaket],
                'jarak_negatif' => $jarakNegatif[$kodePaket],
                'nilai_preferensi' => $nilaiV,
            ];
        }

        usort($daftar, function (array $a, array $b): int {
            $selisih = $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
            if (abs($b['nilai_preferensi'] - $a['nilai_preferensi']) < 1e-12) {
                return strcmp($a['kode'], $b['kode']);
            }

            return $selisih;
        });

        $peringkatSebelumnya = 1;
        $nilaiSebelumnya = null;

        foreach ($daftar as $indeks => &$item) {
            if ($nilaiSebelumnya !== null && abs($item['nilai_preferensi'] - $nilaiSebelumnya) < 1e-12) {
                $item['peringkat'] = $peringkatSebelumnya;
            } else {
                $item['peringkat'] = $indeks + 1;
                $peringkatSebelumnya = $item['peringkat'];
            }
            $nilaiSebelumnya = $item['nilai_preferensi'];
        }
        unset($item);

        return $daftar;
    }

    private function validasiMasukan(array $matriksKeputusan, array $bobotKriteria, array $jenisKriteria): void
    {
        if (count($matriksKeputusan) < 2) {
            throw new InvalidArgumentException('Minimal diperlukan 2 paket WiFi untuk perhitungan TOPSIS.');
        }

        if (count($bobotKriteria) < 2 || count($jenisKriteria) !== count($bobotKriteria)) {
            throw new InvalidArgumentException('Minimal diperlukan 2 kriteria yang lengkap untuk perhitungan TOPSIS.');
        }

        $totalBobot = 0.0;
        foreach ($bobotKriteria as $kodeKriteria => $bobot) {
            if (! isset($jenisKriteria[$kodeKriteria])) {
                throw new InvalidArgumentException("Jenis kriteria {$kodeKriteria} tidak ditemukan.");
            }
            if (! in_array($jenisKriteria[$kodeKriteria], ['keuntungan', 'biaya'], true)) {
                throw new InvalidArgumentException("Jenis kriteria {$kodeKriteria} harus keuntungan atau biaya.");
            }
            if ((float) $bobot < 0) {
                throw new InvalidArgumentException("Bobot kriteria {$kodeKriteria} tidak boleh negatif.");
            }
            $totalBobot += (float) $bobot;
        }

        if (abs($totalBobot - self::TOTAL_BOBOT) > 1e-6) {
            throw new InvalidArgumentException('Total bobot kriteria harus tepat 1,0 (100%).');
        }

        foreach ($matriksKeputusan as $kodePaket => $baris) {
            foreach (array_keys($bobotKriteria) as $kodeKriteria) {
                if (! array_key_exists($kodeKriteria, $baris) || $baris[$kodeKriteria] === null) {
                    throw new InvalidArgumentException("Nilai paket {$kodePaket} pada kriteria {$kodeKriteria} belum lengkap.");
                }
                if ((float) $baris[$kodeKriteria] < 0) {
                    throw new InvalidArgumentException("Nilai paket {$kodePaket} pada kriteria {$kodeKriteria} tidak boleh negatif.");
                }
            }
        }
    }
}
