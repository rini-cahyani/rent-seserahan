<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanStatusPesanan extends Model
{
    protected $table = 'catatan_status_pesanan';
    protected $primaryKey = 'id_catatan';

    protected $fillable = [
        'id_pesanan',
        'status_sebelumnya',
        'status_baru',
        'waktu_perubahan',
        'id_pengguna',
        'pelaku',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_perubahan' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}