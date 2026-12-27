<?php

namespace App\Http\Controllers;

use App\Http\Requests\KriteriaRequest;
use App\Models\Kriteria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Kriteria::query()->orderBy('kode');

        if ($request->boolean('aktif')) {
            $query->where('aktif', true);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(KriteriaRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['bobot_bawaan'] = $data['bobot_bawaan'] ?? 0;

        $kriteria = Kriteria::create($data);

        return response()->json([
            'pesan' => 'Kriteria berhasil ditambahkan.',
            'data' => $kriteria,
        ], 201);
    }

    public function update(KriteriaRequest $request, int $id): JsonResponse
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->update($request->validated());

        return response()->json([
            'pesan' => 'Kriteria berhasil diperbarui.',
            'data' => $kriteria,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $kriteria = Kriteria::findOrFail($id);

        if ($kriteria->penilaian()->exists()) {
            $kriteria->update(['aktif' => false]);

            return response()->json([
                'pesan' => 'Kriteria dinonaktifkan karena sudah digunakan dalam penilaian.',
                'data' => $kriteria,
            ]);
        }

        $kriteria->delete();

        return response()->json([
            'pesan' => 'Kriteria berhasil dihapus.',
        ]);
    }

    public function simpanBobot(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bobot' => ['required', 'array', 'min:2'],
            'bobot.*' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'bobot.required' => 'Bobot kriteria wajib diisi.',
            'bobot.*.min' => 'Bobot tidak boleh negatif.',
            'bobot.*.max' => 'Bobot per kriteria maksimal 100%.',
        ]);

        $kriteriaAktif = Kriteria::where('aktif', true)->get()->keyBy('kode');

        foreach ($kriteriaAktif as $kode => $kriteria) {
            if (! array_key_exists($kode, $validated['bobot'])) {
                return response()->json([
                    'pesan' => "Bobot untuk kriteria aktif {$kode} wajib diisi.",
                ], 422);
            }
        }

        $totalPersen = 0.0;
        foreach ($kriteriaAktif as $kode => $kriteria) {
            $totalPersen += (float) $validated['bobot'][$kode];
        }

        if (abs($totalPersen - 100.0) > 0.01) {
            return response()->json([
                'pesan' => 'Total bobot seluruh kriteria aktif harus tepat 100%.',
            ], 422);
        }

        DB::transaction(function () use ($kriteriaAktif, $validated) {
            foreach ($kriteriaAktif as $kode => $kriteria) {
                $kriteria->update([
                    'bobot_bawaan' => round(((float) $validated['bobot'][$kode]) / 100.0, 4),
                ]);
            }
        });

        return response()->json([
            'pesan' => 'Bobot bawaan kriteria berhasil disimpan.',
            'data' => Kriteria::where('aktif', true)->orderBy('kode')->get(),
        ]);
    }
}
