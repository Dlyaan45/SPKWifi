<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    use HasFactory;

    const CREATED_AT = 'dibuat_pada';

    const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'provider';

    protected $fillable = [
        'nama',
        'deskripsi',
        'situs_web',
        'nomor_kontak',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function paketWifi(): HasMany
    {
        return $this->hasMany(PaketWifi::class, 'provider_id');
    }
}
