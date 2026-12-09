<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_pesanan',
        'jenis_pembayaran',
        'jumlah_pembayaran',
        'tanggal_pembayaran',
        'nama_pengirim',
        'bukti_pembayaran',
        'status_pembayaran',
        'tanggal_verifikasi',
        'id_pengguna_verifikator',
        'catatan_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_pembayaran' => 'decimal:0',
            'tanggal_pembayaran' => 'date',
            'tanggal_verifikasi' => 'datetime',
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

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna_verifikator',
            'id_pengguna'
        );
    }
}