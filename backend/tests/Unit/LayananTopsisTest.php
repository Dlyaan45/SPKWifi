<?php

use App\Services\LayananTopsis;

test('Acuan 1: data slide beasiswa menghasilkan peringkat dan nilai V sesuai acuan', function () {
    $layanan = new LayananTopsis();

    $matriksKeputusan = [
        'Andi' => ['C1' => 3.75, 'C2' => 3.0, 'C3' => 80, 'C4' => 85],
        'Budi' => ['C1' => 3.60, 'C2' => 2.0, 'C3' => 90, 'C4' => 80],
        'Citra' => ['C1' => 3.90, 'C2' => 5.0, 'C3' => 75, 'C4' => 90],
        'Dini' => ['C1' => 3.50, 'C2' => 1.5, 'C3' => 85, 'C4' => 70],
    ];

    $bobotKriteria = [
        'C1' => 0.35,
        'C2' => 0.30,
        'C3' => 0.20,
        'C4' => 0.15,
    ];

    $jenisKriteria = [
        'C1' => 'keuntungan',
        'C2' => 'biaya',
        'C3' => 'keuntungan',
        'C4' => 'keuntungan',
    ];

    $keluaran = $layanan->hitung($matriksKeputusan, $bobotKriteria, $jenisKriteria);
    $hasil = collect($keluaran['hasil'])->keyBy('kode');

    expect($keluaran['tidak_dapat_dibedakan'])->toBeFalse();

    expect($hasil['Dini']['peringkat'])->toBe(1);
    expect($hasil['Dini']['nilai_preferensi'])->toEqualWithDelta(0.8596, 0.0001);

    expect($hasil['Budi']['peringkat'])->toBe(2);
    expect($hasil['Budi']['nilai_preferensi'])->toEqualWithDelta(0.8314, 0.0001);

    expect($hasil['Andi']['peringkat'])->toBe(3);
    expect($hasil['Andi']['nilai_preferensi'])->toEqualWithDelta(0.5712, 0.0001);

    expect($hasil['Citra']['peringkat'])->toBe(4);
    expect($hasil['Citra']['nilai_preferensi'])->toEqualWithDelta(0.1369, 0.0001);
});

test('Acuan 2: data WiFi simulasi menghasilkan urutan A3, A4, A2, A1 dan nilai V sesuai acuan', function () {
    $layanan = new LayananTopsis();

    $matriksKeputusan = [
        'A1' => ['C1' => 350000, 'C2' => 50, 'C3' => 85, 'C4' => 500000, 'C5' => 80],
        'A2' => ['C1' => 275000, 'C2' => 30, 'C3' => 80, 'C4' => 250000, 'C5' => 75],
        'A3' => ['C1' => 450000, 'C2' => 100, 'C3' => 90, 'C4' => 500000, 'C5' => 85],
        'A4' => ['C1' => 300000, 'C2' => 40, 'C3' => 70, 'C4' => 0, 'C5' => 70],
    ];

    $bobotKriteria = [
        'C1' => 0.30,
        'C2' => 0.25,
        'C3' => 0.25,
        'C4' => 0.10,
        'C5' => 0.10,
    ];

    $jenisKriteria = [
        'C1' => 'biaya',
        'C2' => 'keuntungan',
        'C3' => 'keuntungan',
        'C4' => 'biaya',
        'C5' => 'keuntungan',
    ];

    $keluaran = $layanan->hitung($matriksKeputusan, $bobotKriteria, $jenisKriteria);
    $hasil = $keluaran['hasil'];

    expect(array_column($hasil, 'kode'))->toBe(['A3', 'A4', 'A2', 'A1']);
    expect($hasil[0]['nilai_preferensi'])->toEqualWithDelta(0.5935, 0.0001);
    expect($hasil[1]['nilai_preferensi'])->toEqualWithDelta(0.4273, 0.0001);
    expect($hasil[2]['nilai_preferensi'])->toEqualWithDelta(0.3612, 0.0001);
    expect($hasil[3]['nilai_preferensi'])->toEqualWithDelta(0.3355, 0.0001);
});

test('Kasus U04: satu kolom bernilai 0 semua tetap terhitung tanpa division by zero', function () {
    $layanan = new LayananTopsis();

    $matriksKeputusan = [
        'A1' => ['C1' => 300000, 'C4' => 0],
        'A2' => ['C1' => 400000, 'C4' => 0],
    ];

    $keluaran = $layanan->hitung(
        $matriksKeputusan,
        ['C1' => 0.60, 'C4' => 0.40],
        ['C1' => 'biaya', 'C4' => 'biaya']
    );

    expect($keluaran['rincian']['penyebut']['C4'])->toBe(0.0);
    expect($keluaran['rincian']['normalisasi']['A1']['C4'])->toBe(0.0);
    expect($keluaran['hasil'][0]['kode'])->toBe('A1');
    expect($keluaran['hasil'][0]['nilai_preferensi'])->toBe(1.0);
});

test('Kasus U05: semua paket identik menghasilkan V = 0 dan tanda tidak dapat dibedakan', function () {
    $layanan = new LayananTopsis();

    $matriksKeputusan = [
        'A2' => ['C1' => 300000, 'C2' => 50],
        'A1' => ['C1' => 300000, 'C2' => 50],
    ];

    $keluaran = $layanan->hitung(
        $matriksKeputusan,
        ['C1' => 0.50, 'C2' => 0.50],
        ['C1' => 'biaya', 'C2' => 'keuntungan']
    );

    expect($keluaran['tidak_dapat_dibedakan'])->toBeTrue();
    expect($keluaran['hasil'][0]['kode'])->toBe('A1');
    expect($keluaran['hasil'][0]['peringkat'])->toBe(1);
    expect($keluaran['hasil'][0]['nilai_preferensi'])->toBe(0.0);
    expect($keluaran['hasil'][1]['kode'])->toBe('A2');
    expect($keluaran['hasil'][1]['peringkat'])->toBe(1);
    expect($keluaran['hasil'][1]['nilai_preferensi'])->toBe(0.0);
});

test('Kasus U09: nilai negatif ditolak validasi LayananTopsis', function () {
    $layanan = new LayananTopsis();

    $layanan->hitung(
        [
            'A1' => ['C1' => -100, 'C2' => 50],
            'A2' => ['C1' => 200, 'C2' => 60],
        ],
        ['C1' => 0.50, 'C2' => 0.50],
        ['C1' => 'biaya', 'C2' => 'keuntungan']
    );
})->throws(InvalidArgumentException::class);
