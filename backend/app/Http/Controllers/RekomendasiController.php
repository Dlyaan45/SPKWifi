<?php

namespace App\Http\Controllers;

use App\Http\Requests\RekomendasiRequest;
use App\Models\Kriteria;
use App\Models\PaketWifi;
use App\Services\LayananTopsis;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class RekomendasiController extends Controller
{
    public function __construct(private readonly LayananTopsis $layananTopsis)
    {
    }

    public function hitung(RekomendasiRequest $request): JsonResponse
    {
        $data = $request->validated();
        $kriteriaAktif = Kriteria::where('aktif', true)->orderBy('kode')->get();

        if ($kriteriaAktif->count() < 2) {
            return response()->json([
                'pesan' => 'Minimal diperlukan 2 kriteria aktif untuk melakukan perhitungan.',
            ], 422);
        }

        $bobotPersen = [];
        $bobotDesimal = [];
        $jenisKriteria = [];
        $totalPersen = 0.0;

        foreach ($kriteriaAktif as $kriteria) {
            if (! array_key_exists($kriteria->kode, $data['bobot'])) {
                return response()->json([
                    'pesan' => "Bobot untuk kriteria {$kriteria->kode} ({$kriteria->nama}) wajib diisi.",
                ], 422);
            }

            $persen = (float) $data['bobot'][$kriteria->kode];
            $totalPersen += $persen;
            $bobotPersen[$kriteria->kode] = $persen;
            $bobotDesimal[$kriteria->kode] = $persen / 100.0;
            $jenisKriteria[$kriteria->kode] = $kriteria->jenis;
        }

        if (abs($totalPersen - 100.0) > 0.01) {
            return response()->json([
                'pesan' => 'Total bobot kriteria harus tepat 100%.',
            ], 422);
        }

        $paketAktif = PaketWifi::with(['provider', 'penilaian'])
            ->where('aktif', true)
            ->whereHas('provider', fn ($q) => $q->where('aktif', true))
            ->orderBy('kode')
            ->get();

        $anggaranMaksimum = isset($data['anggaran_maksimum']) && $data['anggaran_maksimum'] !== ''
            ? (float) $data['anggaran_maksimum']
            : null;
        $kecepatanMinimum = isset($data['kecepatan_minimum']) && $data['kecepatan_minimum'] !== ''
            ? (float) $data['kecepatan_minimum']
            : null;

        $paketDilewati = [];
        $paketLolos = [];
        $matriksKeputusan = [];

        foreach ($paketAktif as $paket) {
            $penilaianByKriteria = $paket->penilaian->keyBy('kriteria_id');
            $nilaiPaket = [];
            $lengkap = true;

            foreach ($kriteriaAktif as $kriteria) {
                $item = $penilaianByKriteria->get($kriteria->id);
                if (! $item || $item->nilai === null) {
                    $lengkap = false;
                    break;
                }
                $nilaiPaket[$kriteria->kode] = (float) $item->nilai;
            }

            if (! $lengkap) {
                $paketDilewati[] = [
                    'kode' => $paket->kode,
                    'nama_paket' => $paket->nama_paket,
                    'nama_provider' => $paket->provider->nama,
                    'alasan' => 'Penilaian kriteria belum lengkap.',
                ];
                continue;
            }

            if ($anggaranMaksimum !== null && isset($nilaiPaket['C1']) && $nilaiPaket['C1'] > $anggaranMaksimum) {
                $paketDilewati[] = [
                    'kode' => $paket->kode,
                    'nama_paket' => $paket->nama_paket,
                    'nama_provider' => $paket->provider->nama,
                    'alasan' => 'Harga bulanan melebihi anggaran maksimum.',
                ];
                continue;
            }

            if ($kecepatanMinimum !== null && isset($nilaiPaket['C2']) && $nilaiPaket['C2'] < $kecepatanMinimum) {
                $paketDilewati[] = [
                    'kode' => $paket->kode,
                    'nama_paket' => $paket->nama_paket,
                    'nama_provider' => $paket->provider->nama,
                    'alasan' => 'Kecepatan unduh di bawah syarat minimum.',
                ];
                continue;
            }

            $paketLolos[$paket->kode] = $paket;
            $matriksKeputusan[$paket->kode] = $nilaiPaket;
        }

        if (count($paketLolos) < 2) {
            return response()->json([
                'pesan' => 'Minimal diperlukan 2 paket WiFi yang lengkap dan memenuhi syarat awal untuk dihitung (saat ini hanya '.count($paketLolos).' paket yang lolos).',
                'paket_dilewati' => $paketDilewati,
            ], 422);
        }

        $keluaran = $this->layananTopsis->hitung($matriksKeputusan, $bobotDesimal, $jenisKriteria);

        $judul = ! empty($data['judul'])
            ? trim($data['judul'])
            : 'Rekomendasi WiFi '.now()->format('d/m/Y H:i');

        $kriteriaSnapshot = $kriteriaAktif->map(fn ($k) => [
            'kode' => $k->kode,
            'nama' => $k->nama,
            'jenis' => $k->jenis,
            'satuan' => $k->satuan,
            'bobot_persen' => $bobotPersen[$k->kode],
        ])->values()->all();

        $hasilLengkap = array_map(function (array $baris) use ($paketLolos): array {
            $paket = $paketLolos[$baris['kode']];

            return [
                'peringkat' => $baris['peringkat'],
                'kode' => $baris['kode'],
                'nama_paket' => $paket->nama_paket,
                'nama_provider' => $paket->provider->nama,
                'jarak_positif' => $baris['jarak_positif'],
                'jarak_negatif' => $baris['jarak_negatif'],
                'nilai_preferensi' => $baris['nilai_preferensi'],
            ];
        }, $keluaran['hasil']);

        return response()->json([
            'id_riwayat' => (string) Str::uuid(),
            'judul' => $judul,
            'dibuat_pada' => now()->toISOString(),
            'tidak_dapat_dibedakan' => $keluaran['tidak_dapat_dibedakan'],
            'pesan' => $keluaran['tidak_dapat_dibedakan']
                ? 'Semua paket memiliki nilai yang sama sehingga paket tidak dapat dibedakan.'
                : 'Perhitungan rekomendasi berhasil.',
            'data_masukan' => [
                'bobot' => $bobotPersen,
                'anggaran_maksimum' => $anggaranMaksimum,
                'kecepatan_minimum' => $kecepatanMinimum,
            ],
            'hasil' => $hasilLengkap,
            'rincian' => array_merge($keluaran['rincian'], [
                'kriteria' => $kriteriaSnapshot,
                'matriks_keputusan' => $matriksKeputusan,
            ]),
            'paket_dilewati' => $paketDilewati,
        ], 201);
    }
}
