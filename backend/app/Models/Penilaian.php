<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    use HasFactory;

    const CREATED_AT = 'dibuat_pada';

    const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'penilaian';

    protected $fillable = [
        'paket_wifi_id',
        'kriteria_id',
        'nilai',
        'sumber_data',
        'tanggal_data',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'float',
            'tanggal_data' => 'date:Y-m-d',
        ];
    }

    public function paketWifi(): BelongsTo
    {
        return $this->belongsTo(PaketWifi::class, 'paket_wifi_id');
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id');
    }
}
