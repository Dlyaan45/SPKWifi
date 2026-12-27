<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilRekomendasi extends Model
{
    use HasFactory;

    const CREATED_AT = 'dibuat_pada';

    const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'hasil_rekomendasi';

    protected $fillable = [
        'riwayat_perhitungan_id',
        'paket_wifi_id',
        'kode_paket',
        'nama_paket',
        'nama_provider',
        'jarak_positif',
        'jarak_negatif',
        'nilai_preferensi',
        'peringkat',
    ];

    protected function casts(): array
    {
        return [
            'jarak_positif' => 'float',
            'jarak_negatif' => 'float',
            'nilai_preferensi' => 'float',
            'peringkat' => 'integer',
        ];
    }

    public function riwayatPerhitungan(): BelongsTo
    {
        return $this->belongsTo(RiwayatPerhitungan::class, 'riwayat_perhitungan_id');
    }

    public function paketWifi(): BelongsTo
    {
        return $this->belongsTo(PaketWifi::class, 'paket_wifi_id');
    }
}
