<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaketWifiRequest;
use App\Models\PaketWifi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaketWifiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = PaketWifi::with('provider')->orderBy('kode');

        if ($request->boolean('aktif')) {
            $query->where('aktif', true)->whereHas('provider', fn ($q) => $q->where('aktif', true));
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(PaketWifiRequest $request): JsonResponse
    {
        $paket = PaketWifi::create($request->validated())->load('provider');

        return response()->json([
            'pesan' => 'Paket WiFi berhasil ditambahkan.',
            'data' => $paket,
        ], 201);
    }

    public function update(PaketWifiRequest $request, int $id): JsonResponse
    {
        $paket = PaketWifi::findOrFail($id);
        $paket->update($request->validated());
        $paket->load('provider');

        return response()->json([
            'pesan' => 'Paket WiFi berhasil diperbarui.',
            'data' => $paket,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $paket = PaketWifi::findOrFail($id);

        if ($paket->penilaian()->exists() || $paket->hasilRekomendasi()->exists()) {
            $paket->update(['aktif' => false]);

            return response()->json([
                'pesan' => 'Paket WiFi dinonaktifkan karena sudah digunakan dalam penilaian atau riwayat.',
                'data' => $paket,
            ]);
        }

        $paket->delete();

        return response()->json([
            'pesan' => 'Paket WiFi berhasil dihapus.',
        ]);
    }
}
