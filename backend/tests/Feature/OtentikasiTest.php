<?php

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

test('admin dapat masuk, melihat profil, dan keluar', function () {
    Pengguna::create([
        'nama' => 'Admin SPK',
        'surel' => 'admin@spkwifi.local',
        'kata_sandi' => Hash::make('sandi12345'),
        'peran' => 'admin',
    ]);

    $masuk = $this->postJson('/api/masuk', [
        'surel' => 'admin@spkwifi.local',
        'kata_sandi' => 'sandi12345',
    ])->assertOk()
        ->assertJsonPath('pengguna.peran', 'admin')
        ->assertJsonStructure(['token', 'pengguna']);

    $token = $masuk->json('token');

    $this->withToken($token)
        ->getJson('/api/profil')
        ->assertOk()
        ->assertJsonPath('pengguna.surel', 'admin@spkwifi.local');

    $this->withToken($token)
        ->postJson('/api/keluar')
        ->assertOk();

    $this->postJson('/api/masuk', [
        'surel' => 'admin@spkwifi.local',
        'kata_sandi' => 'salah',
    ])->assertStatus(422);
});

test('permintaan profil tanpa token ditolak dengan 401', function () {
    $this->getJson('/api/profil')->assertUnauthorized();
});

test('U06: pengguna non-admin yang mengakses rute admin ditolak dengan 403', function () {
    Route::middleware(['auth:sanctum', 'peran:admin'])->get('/api/_uji-admin', fn () => ['ok' => true]);

    $umkm = Pengguna::create([
        'nama' => 'UMKM Uji',
        'surel' => 'umkm@uji.id',
        'kata_sandi' => Hash::make('sandi12345'),
        'peran' => 'umkm',
    ]);

    $this->actingAs($umkm, 'sanctum')
        ->getJson('/api/_uji-admin')
        ->assertForbidden();
});
