<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kriteria extends Model
{
    use HasFactory;

    const CREATED_AT = 'dibuat_pada';

    const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'kriteria';

    protected $fillable = [
        'kode',
        'nama',
        'jenis',
        'bobot_bawaan',
        'satuan',
        'nilai_minimum',
        'nilai_maksimum',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'bobot_bawaan' => 'float',
            'nilai_minimum' => 'float',
            'nilai_maksimum' => 'float',
            'aktif' => 'boolean',
        ];
    }

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'kriteria_id');
    }
}
