<?php

use App\Models\Kriteria;
use App\Models\PaketWifi;
use App\Models\Penilaian;
use App\Models\Provider;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function siapkanDataProviderIndonesia(): void
{
    config(['spk.admin_kata_sandi' => 'sandi-uji-admin']);
    (new DatabaseSeeder())->run();
}

test('pengunjung tanpa login dapat menghitung rekomendasi dari 16 paket provider Indonesia', function () {
    siapkanDataProviderIndonesia();

    $res = $this->postJson('/api/rekomendasi', [
        'judul' => 'WiFi warung kopi',
        'bobot' => ['C1' => 30, 'C2' => 25, 'C3' => 25, 'C4' => 10, 'C5' => 10],
    ]);

    $res->assertCreated()
        ->assertJsonPath('tidak_dapat_dibedakan', false)
        ->assertJsonStructure(['id_riwayat', 'judul', 'dibuat_pada', 'hasil', 'rincian', 'paket_dilewati']);

    expect(count($res->json('hasil')))->toBe(16);
    expect($res->json('hasil.0.peringkat'))->toBe(1);
});

test('U01: total bobot 90 persen ditolak dengan 422 tanpa login', function () {
    siapkanDataProviderIndonesia();

    $this->postJson('/api/rekomendasi', [
        'judul' => 'Bobot tidak genap',
        'bobot' => ['C1' => 30, 'C2' => 20, 'C3' => 20, 'C4' => 10, 'C5' => 10],
    ])->assertStatus(422);
});

test('U02: hanya 1 paket lolos syarat awal ditolak dengan pesan jelas', function () {
    siapkanDataProviderIndonesia();

    $res = $this->postJson('/api/rekomendasi', [
        'judul' => 'Syarat terlalu ketat',
        'bobot' => ['C1' => 30, 'C2' => 25, 'C3' => 25, 'C4' => 10, 'C5' => 10],
        'kecepatan_minimum' => 250,
    ]);

    $res->assertStatus(422)
        ->assertJsonFragment(['pesan' => 'Minimal diperlukan 2 paket WiFi yang lengkap dan memenuhi syarat awal untuk dihitung (saat ini hanya 1 paket yang lolos).']);
});

test('U03: paket yang nilainya belum lengkap dilewati dan disebutkan', function () {
    siapkanDataProviderIndonesia();

    $provider = Provider::first();
    PaketWifi::create([
        'provider_id' => $provider->id,
        'kode' => 'BARU1',
        'nama_paket' => 'Paket Belum Lengkap',
        'aktif' => true,
    ]);

    $res = $this->postJson('/api/rekomendasi', [
        'judul' => 'Uji paket belum lengkap',
        'bobot' => ['C1' => 30, 'C2' => 25, 'C3' => 25, 'C4' => 10, 'C5' => 10],
    ]);

    $res->assertCreated();
    expect(array_column($res->json('paket_dilewati'), 'kode'))->toContain('BARU1');
});

test('U04: semua biaya pemasangan 0 tetap terhitung', function () {
    siapkanDataProviderIndonesia();

    $kriteriaC4 = Kriteria::where('kode', 'C4')->first();
    Penilaian::where('kriteria_id', $kriteriaC4->id)->update(['nilai' => 0]);

    $res = $this->postJson('/api/rekomendasi', [
        'judul' => 'Semua gratis pasang',
        'bobot' => ['C1' => 30, 'C2' => 25, 'C3' => 25, 'C4' => 10, 'C5' => 10],
    ]);

    $res->assertCreated();
    expect($res->json('rincian.penyebut.C4'))->toBe(0);
});

test('U05: semua paket identik menghasilkan V = 0 dan pesan tidak dapat dibedakan', function () {
    siapkanDataProviderIndonesia();

    $nilaiSeragam = ['C1' => 300000, 'C2' => 50, 'C3' => 80, 'C4' => 250000, 'C5' => 80];
    foreach ($nilaiSeragam as $kode => $nilai) {
        $kriteria = Kriteria::where('kode', $kode)->first();
        Penilaian::where('kriteria_id', $kriteria->id)->update(['nilai' => $nilai]);
    }

    $res = $this->postJson('/api/rekomendasi', [
        'judul' => 'Semua identik',
        'bobot' => ['C1' => 30, 'C2' => 25, 'C3' => 25, 'C4' => 10, 'C5' => 10],
    ]);

    $res->assertCreated()
        ->assertJsonPath('tidak_dapat_dibedakan', true);

    expect(str_contains(strtolower($res->json('pesan')), 'tidak dapat dibedakan'))->toBeTrue();
    expect($riwayatPertama = $res->json('hasil.0.nilai_preferensi'))->toBe(0);
});
