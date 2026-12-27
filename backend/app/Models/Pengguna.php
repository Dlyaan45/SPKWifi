<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Pengguna extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const CREATED_AT = 'dibuat_pada';

    const UPDATED_AT = 'diperbarui_pada';

    protected $table = 'pengguna';

    protected $authPasswordName = 'kata_sandi';

    protected $fillable = [
        'nama',
        'surel',
        'kata_sandi',
        'peran',
        'nama_usaha',
    ];

    protected $hidden = [
        'kata_sandi',
    ];

    protected function casts(): array
    {
        return [
            'kata_sandi' => 'hashed',
        ];
    }

    public function riwayatPerhitungan(): HasMany
    {
        return $this->hasMany(RiwayatPerhitungan::class, 'pengguna_id');
    }
}
