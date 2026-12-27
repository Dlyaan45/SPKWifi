<?php

use App\Models\Kriteria;
use App\Models\PaketWifi;
use App\Models\Pengguna;
use App\Models\Provider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function buatAdmin(): Pengguna
{
    return Pengguna::create([
        'nama' => 'Admin Uji',
        'surel' => 'admin@uji.id',
        'kata_sandi' => Hash::make('sandi12345'),
        'peran' => 'admin',
    ]);
}

function buatUmkm(): Pengguna
{
    return Pengguna::create([
        'nama' => 'UMKM Uji',
        'surel' => 'umkm@uji.id',
        'kata_sandi' => Hash::make('sandi12345'),
        'peran' => 'umkm',
    ]);
}

test('admin dapat mengelola provider, paket, kriteria, bobot, dan penilaian', function () {
    $admin = buatAdmin();

    $resProvider = $this->actingAs($admin, 'sanctum')
        ->postJson('/api/provider', [
            'nama' => 'Provider Uji',
            'nomor_kontak' => '08123456789',
        ])->assertCreated();

    $providerId = $resProvider->json('data.id');

    $resPaket = $this->actingAs($admin, 'sanctum')
        ->postJson('/api/paket-wifi', [
            'provider_id' => $providerId,
            'kode' => 'A10',
            'nama_paket' => 'Paket Uji 50',
        ])->assertCreated();

    $paketId = $resPaket->json('data.id');

    $this->actingAs($admin, 'sanctum')
        ->postJson('/api/kriteria', [
            'kode' => 'C1',
            'nama' => 'Harga bulanan',
            'jenis' => 'biaya',
            'bobot_bawaan' => 0.5,
            'satuan' => 'Rupiah',
            'nilai_minimum' => 0,
        ])->assertCreated();

    $this->actingAs($admin, 'sanctum')
        ->postJson('/api/kriteria', [
            'kode' => 'C2',
            'nama' => 'Kecepatan unduh',
            'jenis' => 'keuntungan',
            'bobot_bawaan' => 0.5,
            'satuan' => 'Mbps',
            'nilai_minimum' => 1,
        ])->assertCreated();

    $this->actingAs($admin, 'sanctum')
        ->putJson('/api/kriteria-bobot', [
            'bobot' => ['C1' => 60, 'C2' => 40],
        ])->assertOk();

    expect((float) Kriteria::where('kode', 'C1')->first()->bobot_bawaan)->toBe(0.6);

    $this->actingAs($admin, 'sanctum')
        ->putJson("/api/paket-wifi/{$paketId}/penilaian", [
            'nilai' => ['C1' => 300000, 'C2' => 50],
            'sumber_data' => 'Brosur resmi',
        ])->assertOk();

    $this->actingAs($admin, 'sanctum')
        ->getJson('/api/penilaian')
        ->assertOk()
        ->assertJsonPath('matriks.0.kode', 'A10')
        ->assertJsonPath('matriks.0.nilai.C1.nilai', 300000);

    // Menghapus paket yang sudah punya penilaian hanya menonaktifkannya
    $this->actingAs($admin, 'sanctum')
        ->deleteJson("/api/paket-wifi/{$paketId}")
        ->assertOk();

    expect(PaketWifi::find($paketId)->aktif)->toBeFalse();
    expect(Provider::find($providerId)->aktif)->toBeTrue();
});

test('U09: admin ditolak saat mengisi nilai negatif pada penilaian', function () {
    $admin = buatAdmin();
    $provider = Provider::create(['nama' => 'Provider X', 'aktif' => true]);
    $paket = PaketWifi::create(['provider_id' => $provider->id, 'kode' => 'A1', 'nama_paket' => 'P1', 'aktif' => true]);
    Kriteria::create([
        'kode' => 'C1',
        'nama' => 'Harga bulanan',
        'jenis' => 'biaya',
        'bobot_bawaan' => 1,
        'satuan' => 'Rupiah',
        'nilai_minimum' => 0,
        'aktif' => true,
    ]);

    $this->actingAs($admin, 'sanctum')
        ->putJson("/api/paket-wifi/{$paket->id}/penilaian", [
            'nilai' => ['C1' => -5000],
        ])->assertStatus(422);
});

test('U06: UMKM ditolak mengakses endpoint admin dengan status 403', function () {
    $umkm = buatUmkm();

    $this->actingAs($umkm, 'sanctum')
        ->postJson('/api/provider', ['nama' => 'Provider Gelap'])
        ->assertForbidden();

    $this->actingAs($umkm, 'sanctum')
        ->getJson('/api/penilaian')
        ->assertForbidden();
});
