<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanDekorasi extends Model
{
    protected $table = 'permintaan_dekorasi';
    protected $primaryKey = 'id_permintaan_dekorasi';

    protected $fillable = [
        'id_detail_pesanan',
        'warna_bunga',
        'warna_kain',
        'catatan_dekorasi',
    ];

    public function detailPesanan(): BelongsTo
    {
        return $this->belongsTo(
            DetailPesanan::class,
            'id_detail_pesanan',
            'id_detail_pesanan'
        );
    }
}