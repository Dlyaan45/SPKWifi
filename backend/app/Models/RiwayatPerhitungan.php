<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RiwayatPerhitungan extends Model
{
    use HasFactory;

    const CREATED_AT = 'dibuat_pada';

    const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'riwayat_perhitungan';

    protected $fillable = [
        'pengguna_id',
        'judul',
        'data_masukan',
        'rincian_perhitungan',
    ];

    protected function casts(): array
    {
        return [
            'data_masukan' => 'array',
            'rincian_perhitungan' => 'array',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function hasilRekomendasi(): HasMany
    {
        return $this->hasMany(HasilRekomendasi::class, 'riwayat_perhitungan_id')->orderBy('peringkat');
    }
}
