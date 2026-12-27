<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProviderRequest;
use App\Models\Provider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Provider::query()->orderBy('nama');

        if ($request->boolean('aktif')) {
            $query->where('aktif', true);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(ProviderRequest $request): JsonResponse
    {
        $provider = Provider::create($request->validated());

        return response()->json([
            'pesan' => 'Provider berhasil ditambahkan.',
            'data' => $provider,
        ], 201);
    }

    public function update(ProviderRequest $request, int $id): JsonResponse
    {
        $provider = Provider::findOrFail($id);
        $provider->update($request->validated());

        return response()->json([
            'pesan' => 'Provider berhasil diperbarui.',
            'data' => $provider,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $provider = Provider::findOrFail($id);

        if ($provider->paketWifi()->exists()) {
            $provider->update(['aktif' => false]);

            return response()->json([
                'pesan' => 'Provider dinonaktifkan karena sudah memiliki paket WiFi.',
                'data' => $provider,
            ]);
        }

        $provider->delete();

        return response()->json([
            'pesan' => 'Provider berhasil dihapus.',
        ]);
    }
}
