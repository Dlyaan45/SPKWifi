<?php

namespace App\Http\Controllers;

use App\Http\Requests\DaftarRequest;
use App\Http\Requests\MasukRequest;
use App\Models\Pengguna;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OtentikasiController extends Controller
{
    public function daftar(DaftarRequest $request): JsonResponse
    {
        $data = $request->validated();

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'surel' => $data['surel'],
            'kata_sandi' => Hash::make($data['kata_sandi']),
            'peran' => 'umkm',
            'nama_usaha' => $data['nama_usaha'] ?? null,
        ]);

        $token = $pengguna->createToken('token-akses')->plainTextToken;

        return response()->json([
            'pesan' => 'Pendaftaran berhasil.',
            'pengguna' => $this->formatPengguna($pengguna),
            'token' => $token,
        ], 201);
    }

    public function masuk(MasukRequest $request): JsonResponse
    {
        $data = $request->validated();

        $pengguna = Pengguna::where('surel', $data['surel'])->first();

        if (! $pengguna || ! Hash::check($data['kata_sandi'], $pengguna->kata_sandi)) {
            return response()->json([
                'pesan' => 'Surel atau kata sandi salah.',
                'errors' => [
                    'surel' => ['Surel atau kata sandi salah.'],
                ],
            ], 422);
        }

        $token = $pengguna->createToken('token-akses')->plainTextToken;

        return response()->json([
            'pesan' => 'Berhasil masuk.',
            'pengguna' => $this->formatPengguna($pengguna),
            'token' => $token,
        ]);
    }

    public function keluar(Request $request): JsonResponse
    {
        $tokenSaatIni = $request->user()->currentAccessToken();
        if ($tokenSaatIni) {
            $tokenSaatIni->delete();
        }

        return response()->json([
            'pesan' => 'Berhasil keluar.',
        ]);
    }

    public function profil(Request $request): JsonResponse
    {
        return response()->json([
            'pengguna' => $this->formatPengguna($request->user()),
        ]);
    }

    private function formatPengguna(Pengguna $pengguna): array
    {
        return [
            'id' => $pengguna->id,
            'nama' => $pengguna->nama,
            'surel' => $pengguna->surel,
            'peran' => $pengguna->peran,
            'nama_usaha' => $pengguna->nama_usaha,
        ];
    }
}
