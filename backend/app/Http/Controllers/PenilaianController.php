<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenilaianRequest;
use App\Models\Kriteria;
use App\Models\PaketWifi;
use App\Models\Penilaian;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index(): JsonResponse
    {
        $kriteria = Kriteria::where('aktif', true)->orderBy('kode')->get();
        $paketWifi = PaketWifi::with('provider')
            ->where('aktif', true)
            ->whereHas('provider', fn ($q) => $q->where('aktif', true))
            ->orderBy('kode')
            ->get();

        $penilaian = Penilaian::whereIn('paket_wifi_id', $paketWifi->pluck('id'))
            ->whereIn('kriteria_id', $kriteria->pluck('id'))
            ->get();

        $matriks = [];
        foreach ($paketWifi as $paket) {
            $nilaiPaket = [];
            foreach ($kriteria as $k) {
                $item = $penilaian->first(
                    fn ($p) => $p->paket_wifi_id === $paket->id && $p->kriteria_id === $k->id
                );
                $nilaiPaket[$k->kode] = $item ? [
                    'nilai' => $item->nilai,
                    'sumber_data' => $item->sumber_data,
                    'tanggal_data' => $item->tanggal_data?->format('Y-m-d'),
                ] : null;
            }

            $matriks[] = [
                'paket_wifi_id' => $paket->id,
                'kode' => $paket->kode,
                'nama_paket' => $paket->nama_paket,
                'nama_provider' => $paket->provider->nama,
                'nilai' => $nilaiPaket,
            ];
        }

        return response()->json([
            'kriteria' => $kriteria,
            'matriks' => $matriks,
        ]);
    }

    public function simpanPaket(PenilaianRequest $request, int $id): JsonResponse
    {
        $paket = PaketWifi::findOrFail($id);
        $data = $request->validated();
        $kriteriaMap = Kriteria::where('aktif', true)->get()->keyBy('kode');

        foreach ($data['nilai'] as $kodeKriteria => $nilai) {
            if ($nilai === null || $nilai === '') {
                continue;
            }

            $kriteria = $kriteriaMap->get($kodeKriteria);
            if (! $kriteria) {
                return response()->json([
                    'pesan' => "Kriteria {$kodeKriteria} tidak ditemukan atau tidak aktif.",
                ], 422);
            }

            $nilaiAngka = (float) $nilai;
            if ($nilaiAngka < (float) $kriteria->nilai_minimum) {
                return response()->json([
                    'pesan' => "Nilai {$kriteria->nama} ({$kodeKriteria}) minimal {$kriteria->nilai_minimum}.",
                ], 422);
            }

            if ($kriteria->nilai_maksimum !== null && $nilaiAngka > (float) $kriteria->nilai_maksimum) {
                return response()->json([
                    'pesan' => "Nilai {$kriteria->nama} ({$kodeKriteria}) maksimal {$kriteria->nilai_maksimum}.",
                ], 422);
            }
        }

        $tanggalData = $data['tanggal_data'] ?? now()->toDateString();
        $sumberData = $data['sumber_data'] ?? null;

        DB::transaction(function () use ($paket, $data, $kriteriaMap, $tanggalData, $sumberData) {
            foreach ($data['nilai'] as $kodeKriteria => $nilai) {
                $kriteria = $kriteriaMap->get($kodeKriteria);
                if (! $kriteria) {
                    continue;
                }

                if ($nilai === null || $nilai === '') {
                    Penilaian::where('paket_wifi_id', $paket->id)
                        ->where('kriteria_id', $kriteria->id)
                        ->delete();
                    continue;
                }

                Penilaian::updateOrCreate(
                    [
                        'paket_wifi_id' => $paket->id,
                        'kriteria_id' => $kriteria->id,
                    ],
                    [
                        'nilai' => (float) $nilai,
                        'sumber_data' => $sumberData,
                        'tanggal_data' => $tanggalData,
                    ]
                );
            }
        });

        return response()->json([
            'pesan' => "Penilaian paket {$paket->kode} berhasil disimpan.",
        ]);
    }
}
