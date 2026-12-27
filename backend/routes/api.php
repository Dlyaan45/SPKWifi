<?php

use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\OtentikasiController;
use App\Http\Controllers\PaketWifiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

// Publik (tanpa login): lihat data & hitung rekomendasi TOPSIS
Route::get('/provider', [ProviderController::class, 'index']);
Route::get('/paket-wifi', [PaketWifiController::class, 'index']);
Route::get('/kriteria', [KriteriaController::class, 'index']);
Route::post('/rekomendasi', [RekomendasiController::class, 'hitung']);

// Otentikasi khusus Admin
Route::post('/masuk', [OtentikasiController::class, 'masuk']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/keluar', [OtentikasiController::class, 'keluar']);
    Route::get('/profil', [OtentikasiController::class, 'profil']);

    Route::middleware('peran:admin')->group(function () {
        Route::post('/provider', [ProviderController::class, 'store']);
        Route::put('/provider/{id}', [ProviderController::class, 'update']);
        Route::delete('/provider/{id}', [ProviderController::class, 'destroy']);

        Route::post('/paket-wifi', [PaketWifiController::class, 'store']);
        Route::put('/paket-wifi/{id}', [PaketWifiController::class, 'update']);
        Route::delete('/paket-wifi/{id}', [PaketWifiController::class, 'destroy']);

        Route::post('/kriteria', [KriteriaController::class, 'store']);
        Route::put('/kriteria/{id}', [KriteriaController::class, 'update']);
        Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy']);
        Route::put('/kriteria-bobot', [KriteriaController::class, 'simpanBobot']);

        Route::get('/penilaian', [PenilaianController::class, 'index']);
        Route::put('/paket-wifi/{id}/penilaian', [PenilaianController::class, 'simpanPaket']);
    });
});
