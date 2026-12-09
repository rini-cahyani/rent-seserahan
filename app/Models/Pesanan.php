<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'kode_booking',
        'nama_pelanggan',
        'nomor_whatsapp',
        'tanggal_acara',
        'periode_stok',
        'tanggal_booking',
        'batas_pembayaran',
        'total_biaya',
        'nominal_dp',
        'sisa_pembayaran',
        'persen_dp',
        'alamat',
        'metode_pengambilan',
        'catatan_pelanggan',
        'catatan_admin',
        'status_pesanan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'periode_stok' => 'date',
            'tanggal_booking' => 'datetime',
            'batas_pembayaran' => 'datetime',
            'total_biaya' => 'decimal:0',
            'nominal_dp' => 'decimal:0',
            'sisa_pembayaran' => 'decimal:0',
        ];
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(
            Pengembalian::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function catatanStatus(): HasMany
    {
        return $this->hasMany(
            CatatanStatusPesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }
}