<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';

    protected $fillable = [
        'id_pesanan',
        'tanggal_pengembalian_rencana',
        'tanggal_pengembalian_aktual',
        'status_pengembalian',
        'kondisi_barang',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengembalian_rencana' => 'date',
            'tanggal_pengembalian_aktual' => 'date',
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
}