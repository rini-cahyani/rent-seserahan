<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengguna extends Model
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function pembayaranDiverifikasi(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_pengguna_verifikator',
            'id_pengguna'
        );
    }

    public function catatanStatus(): HasMany
    {
        return $this->hasMany(
            CatatanStatusPesanan::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}