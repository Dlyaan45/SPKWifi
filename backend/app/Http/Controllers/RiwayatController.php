<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerhitungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $daftar = RiwayatPerhitungan::with(['hasilRekomendasi' => fn ($q) => $q->orderBy('peringkat')])
            ->where('pengguna_id', $request->user()->id)
            ->orderByDesc('dibuat_pada')
            ->get()
            ->map(function (RiwayatPerhitungan $riwayat) {
                $terbaik = $riwayat->hasilRekomendasi->first();

                return [
                    'id' => $riwayat->id,
                    'judul' => $riwayat->judul,
                    'dibuat_pada' => $riwayat->dibuat_pada?->toISOString(),
                    'jumlah_paket' => $riwayat->hasilRekomendasi->count(),
                    'rekomendasi_utama' => $terbaik ? [
                        'kode' => $terbaik->kode_paket,
                        'nama_paket' => $terbaik->nama_paket,
                        'nama_provider' => $terbaik->nama_provider,
                        'nilai_preferensi' => $terbaik->nilai_preferensi,
                    ] : null,
                ];
            });

        return response()->json([
            'data' => $daftar,
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $riwayat = RiwayatPerhitungan::with('hasilRekomendasi')
            ->where('id', $id)
            ->where('pengguna_id', $request->user()->id)
            ->first();

        if (! $riwayat) {
            return response()->json([
                'pesan' => 'Riwayat perhitungan tidak ditemukan.',
            ], 404);
        }

        $hasil = $riwayat->hasilRekomendasi->map(fn ($item) => [
            'peringkat' => $item->peringkat,
            'kode' => $item->kode_paket,
            'nama_paket' => $item->nama_paket,
            'nama_provider' => $item->nama_provider,
            'jarak_positif' => $item->jarak_positif,
            'jarak_negatif' => $item->jarak_negatif,
            'nilai_preferensi' => $item->nilai_preferensi,
        ])->values()->all();

        $masukan = $riwayat->data_masukan ?? [];
        $rincian = $riwayat->rincian_perhitungan ?? [];

        return response()->json([
            'id_riwayat' => $riwayat->id,
            'judul' => $riwayat->judul,
            'dibuat_pada' => $riwayat->dibuat_pada?->toISOString(),
            'tidak_dapat_dibedakan' => (bool) ($rincian['tidak_dapat_dibedakan'] ?? false),
            'data_masukan' => $masukan,
            'hasil' => $hasil,
            'rincian' => array_merge($rincian, [
                'kriteria' => $masukan['kriteria'] ?? [],
                'matriks_keputusan' => $masukan['matriks_keputusan'] ?? [],
            ]),
            'paket_dilewati' => $masukan['paket_dilewati'] ?? [],
        ]);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $riwayat = RiwayatPerhitungan::where('id', $id)
            ->where('pengguna_id', $request->user()->id)
            ->first();

        if (! $riwayat) {
            return response()->json([
                'pesan' => 'Riwayat perhitungan tidak ditemukan.',
            ], 404);
        }

        $riwayat->delete();

        return response()->json([
            'pesan' => 'Riwayat perhitungan berhasil dihapus.',
        ]);
    }
}
